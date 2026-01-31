<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SePayWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $rawBody = $request->getContent();
        $payload = $request->all();

        Log::info('SePay webhook received.', [
            'headers' => $request->headers->all(),
            'payload' => $payload,
            'raw_body' => $rawBody,
        ]);

        if (!$this->verifySignature($request, $rawBody)) {
            Log::warning('SePay webhook signature verification failed.', [
                'headers' => $request->headers->all(),
                'payload' => $payload,
            ]);

            return response()->json(['ok' => false, 'message' => 'invalid_signature'], 401);
        }

        $orderId = $this->extractOrderId($payload, $rawBody);
        Log::info('SePay webhook: extracted order ID.', ['order_id' => $orderId]);
        
        if (!$orderId) {
            Log::warning('SePay webhook: order id not found.', [
                'payload' => $payload,
                'raw_body' => $rawBody,
            ]);

            return response()->json(['ok' => false, 'message' => 'order_id_not_found']);
        }

        $order = Order::find($orderId);
        if (!$order) {
            Log::warning('SePay webhook: order not found.', [
                'order_id' => $orderId,
                'payload' => $payload,
            ]);

            return response()->json(['ok' => false, 'message' => 'order_not_found']);
        }

        if ($order->payment_method !== 'transfer') {
            return response()->json(['ok' => false, 'message' => 'payment_method_mismatch']);
        }

        if (in_array($order->status, [Order::STATUS_PAID, Order::STATUS_COMPLETED], true)) {
            return response()->json(['ok' => true, 'message' => 'already_paid']);
        }

        $amount = $this->extractAmount($payload);
        if ($amount !== null) {
            $expected = (int) round($order->total_amount);
            if ($amount < $expected) {
                Log::warning('SePay webhook: amount mismatch.', [
                    'order_id' => $order->id,
                    'expected' => $expected,
                    'received' => $amount,
                    'payload' => $payload,
                ]);

                return response()->json(['ok' => false, 'message' => 'amount_mismatch']);
            }
        }

        $order->status = Order::STATUS_PAID;
        $order->save();

        Log::info('SePay webhook: order updated to paid.', [
            'order_id' => $order->id,
            'amount_received' => $amount,
        ]);

        return response()->json(['ok' => true]);
    }

    private function verifySignature(Request $request, string $rawBody): bool
    {
        $secret = config('sepay.webhook_secret');
        if (!$secret) {
            return true;
        }

        // Check API Key authentication (Authorization header)
        $authHeader = $request->header('Authorization');
        if ($authHeader) {
            // Format: "Apikey YOUR_API_KEY" or "Bearer YOUR_API_KEY"
            if (preg_match('/^(?:Apikey|Bearer)\s+(.+)$/i', $authHeader, $matches)) {
                return hash_equals($secret, trim($matches[1]));
            }
        }

        // Check HMAC signature authentication
        $signature = $request->header('X-SePay-Signature')
            ?? $request->header('X-Signature')
            ?? $request->header('X-Webhook-Signature');

        if ($signature) {
            $computed = hash_hmac('sha256', $rawBody, $secret);
            return hash_equals($computed, $signature);
        }

        return false;
    }

    private function extractOrderId(array $payload, string $rawBody): ?string
    {
        $candidates = [];
        foreach ([
            'order_id',
            'orderId',
            'order',
            'reference',
            'ref',
            'content',
            'description',
            'transaction_content',
            'note',
            'memo',
            'message',
        ] as $key) {
            if (isset($payload[$key])) {
                $candidates[] = (string) $payload[$key];
            }
        }

        $text = trim(implode(' ', $candidates) . ' ' . $rawBody);

        if (preg_match('/(?:order\s*id|m\p{L}+\s*đơn\s*hàng|ma\s*don\s*hang)\s*[:#-]?\s*([a-f0-9]{24}|\d+)/iu', $text, $matches)) {
            return $matches[1];
        }

        if (preg_match('/\b[a-f0-9]{24}\b/i', $text, $matches)) {
            return $matches[0];
        }

        if (preg_match('/\b\d+\b/', $text, $matches)) {
            return $matches[0];
        }

        return null;
    }

    private function extractAmount(array $payload): ?int
    {
        foreach ([
            'amount',
            'transfer_amount',
            'paid_amount',
            'value',
            'money',
            'total',
        ] as $key) {
            if (!isset($payload[$key])) {
                continue;
            }

            $raw = (string) $payload[$key];
            $normalized = preg_replace('/[^0-9]/', '', $raw);
            if ($normalized === '') {
                continue;
            }

            return (int) $normalized;
        }

        return null;
    }
}
