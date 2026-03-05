<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Product;
use App\Models\ChatMessage;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'session_id' => 'nullable|string',
        ]);

        try {
            /* =========================
             * 1. THÔNG TIN NGƯỜI DÙNG
             * ========================= */
            $user = auth()->user();
            $userName = $user ? $user->name : 'Khách';

            /* =========================
             * 2. LẤY SẢN PHẨM (KHÔNG get([...]) ❗)
             * ========================= */
            $products = Product::with(['category', 'warehouseStocks'])
                ->limit(30)
                ->get()
                ->each(function ($product) {
                    // Tính tổng stock từ warehouse
                    $product->total_stock = $product->warehouseStocks->sum('quantity');
                });

            /* =========================
             * 3. TÌM SẢN PHẨM NẾU KHÁCH NHẬP TÊN CỤ THỂ
             * ========================= */
             $userMessage = trim($request->message);
            $foundProduct = null;
            
            // Nếu khách gửi URL /product/{slug}, ưu tiên tìm theo slug
            if (preg_match('/\/product\/([a-z0-9\-]+)/i', $userMessage, $matches)) {
                $slug = strtolower($matches[1]);

                $foundProduct = Product::with(['category', 'warehouseStocks'])
                    ->where('slug', $slug)
                    ->first();

                if ($foundProduct) {
                    $foundProduct->total_stock = $foundProduct->warehouseStocks->sum('quantity');
                }
            }

            if (!$foundProduct) {
                foreach ($products as $product) {
                    // Tìm sản phẩm có tên trùng hoặc gần trùng
                    if (stripos($product->name, $userMessage) !== false || 
                        stripos($userMessage, trim($product->name)) !== false) {
                        $foundProduct = $product;
                        break;
                    }
                }
            }

            /* =========================
             * 4. TẠO CONTEXT GỬI AI
             * ========================= */
            $productContext = $products->map(function ($product) {
                $stock = (int) $product->total_stock;

                return "{$product->name} | Giá: {$product->price} VND | Còn hàng: {$stock} | Size: {$product->size}";
            })->join("\n");

            // Nếu tìm được sản phẩm cụ thể, thêm thông tin chi tiết
            $productDetailContext = '';
            if ($foundProduct) {
                $stock = (int) $foundProduct->total_stock;
                $productDetailContext = "\n\n🎯 THÔNG TIN SẢN PHẨM KHÁCH HỎI:\n";
                $productDetailContext .= "Tên: {$foundProduct->name}\n";
                $productDetailContext .= "Giá: {$foundProduct->price} VND\n";
                $productDetailContext .= "Còn hàng: {$stock}\n";
                $productDetailContext .= "Size: {$foundProduct->size}\n";
                $productDetailContext .= "Danh mục: {$foundProduct->category?->name}\n";
                $productDetailContext .= "Mô tả: {$foundProduct->description}";
            }

            /* =========================
             * 5. PRE-PROMPT ÉP AI TRẢ LỜI ĐÚNG
             * ========================= */
            $prePrompt = <<<PROMPT
Bạn là chatbot tư vấn bán hàng của Shop Thời Trang.
Trả lời bằng tiếng Việt, thân thiện, dễ hiểu.

Khách hàng: {$userName}

DANH SÁCH SẢN PHẨM:
{$productContext}{$productDetailContext}

QUY TẮC BẮT BUỘC:
- Chỉ nói "hết hàng" nếu Còn hàng = 0
- Nếu Còn hàng > 0 thì PHẢI tư vấn, không được nói hết hàng
- Nếu tôi cung cấp THÔNG TIN SẢN PHẨM KHÁCH HỎI, hãy dùng đó làm cơ sở
- Không được nói sản phẩm không tồn tại nếu có trong danh sách
- Luôn trả lời đầy đủ câu, rõ ràng, không cắt ngang
- Nếu khách hỏi chung chung, gợi ý 2–3 sản phẩm phù hợp

Khách hàng hỏi:
{$userMessage}
PROMPT;

            /* =========================
             * 6. GỌI GEMINI API
             * ========================= */
            $apiKey = config('services.gemini.api_key');

            if (!$apiKey) {
                throw new \Exception('Chưa cấu hình Gemini API Key');
            }

            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}";

            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prePrompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.6,
                    'topP' => 0.9,
                    'maxOutputTokens' => 800,
                ]
            ];

            $response = Http::timeout(30)->post($url, $payload);

            if (!$response->successful()) {
                throw new \Exception($response->body());
            }

            $result = $response->json();
            $aiResponse = $result['candidates'][0]['content']['parts'][0]['text']
                ?? 'Xin lỗi, tôi chưa hiểu câu hỏi của bạn.';

            /* =========================
             * 7. LƯU LỊCH SỬ CHAT
             * ========================= */
            $sessionId = $request->session_id ?: session()->getId();

            ChatMessage::create([
                'user_id' => auth()->id(),
                'message' => $request->message,
                'is_user' => true,
                'session_id' => $sessionId,
            ]);

            ChatMessage::create([
                'user_id' => auth()->id(),
                'message' => $aiResponse,
                'is_user' => false,
                'session_id' => $sessionId,
            ]);

            return response()->json([
                'success' => true,
                'response' => $aiResponse,
            ]);

        } catch (\Throwable $e) {
            \Log::error('Chat AI Error', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'response' => 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau.',
            ], 500);
        }
    }
}
