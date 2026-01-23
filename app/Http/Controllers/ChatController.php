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
        \Log::info('ChatController@chat called', ['request' => $request->all()]);

        $request->validate([
            'message' => 'required|string|max:1000',
            'session_id' => 'nullable|string',
        ]);

        try {
            // Get user info
            $user = auth()->user();
            $userName = $user ? $user->name : 'Khách';

            // Get products for context
            $products = Product::with('category', 'warehouseStocks')->limit(50)->get(['category_id', 'name', 'price', 'description', 'stock_quantity', 'size', 'slug', 'images']);
            $productContext = $products->map(function($product) {
                $sizeInfo = $product->size ? " - Kích thước: {$product->size}" : "";
                $categoryInfo = $product->category ? " (Danh mục: {$product->category->name})" : "";
                $imageInfo = $product->images ? " - Số ảnh: " . count($product->images) : "";
                $slugInfo = $product->slug ? " - Slug: {$product->slug}" : "";
                $categoryDesc = $product->category && $product->category->description ? " - Mô tả danh mục: {$product->category->description}" : "";
                $categorySizes = $product->category && $product->category->sizes ? " - Kích thước có sẵn: " . implode(', ', $product->category->sizes) : "";
                return "- {$product->name}{$categoryInfo}: {$product->price} VND - Số lượng còn: {$product->total_stock}{$sizeInfo}{$imageInfo}{$slugInfo}{$categoryDesc}{$categorySizes} - {$product->description}";
            })->join("\n");

            // Create pre-prompt
            $prePrompt = "Bạn là chatbot AI hỗ trợ của Shop Thời Trang. Hãy trả lời một cách thân thiện, hữu ích và bằng tiếng Việt.\n\n";
            $prePrompt .= "Thông tin khách hàng: Tên: {$userName}\n\n";
            $prePrompt .= "Danh sách sản phẩm hiện có:\n{$productContext}\n\n";
            $prePrompt .= "Hãy tư vấn sản phẩm dựa trên sở thích và nhu cầu của khách hàng. Nếu khách hàng hỏi về sản phẩm cụ thể, hãy đề xuất những sản phẩm liên quan.";

            // Prepare Gemini API request
            $apiKey = config('services.gemini.api_key');
            if (!$apiKey) {
                throw new \Exception('Gemini API key not configured');
            }

            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}";

            $data = [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => $prePrompt . "\n\nKhách hàng: " . $request->message
                            ]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'topK' => 40,
                    'topP' => 0.95,
                    'maxOutputTokens' => 1024,
                ]
            ];

            \Log::info('Sending request to Gemini API', ['url' => $url, 'data' => $data]);

            $response = Http::timeout(30)->post($url, $data);

            \Log::info('Gemini API response', ['status' => $response->status(), 'body' => $response->body()]);

            if ($response->successful()) {
                $result = $response->json();

                if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                    $aiResponse = $result['candidates'][0]['content']['parts'][0]['text'];

                    // Save both user message and AI response
                    ChatMessage::create([
                        'user_id' => auth()->id(),
                        'message' => $request->message,
                        'is_user' => true,
                        'session_id' => $request->session_id ?: session()->getId(),
                    ]);

                    ChatMessage::create([
                        'user_id' => auth()->id(),
                        'message' => $aiResponse,
                        'is_user' => false,
                        'session_id' => $request->session_id ?: session()->getId(),
                    ]);

                    return response()->json([
                        'success' => true,
                        'response' => $aiResponse
                    ]);
                } else {
                    throw new \Exception('Invalid API response format');
                }
            } else {
                \Log::error('Gemini API error', ['status' => $response->status(), 'body' => $response->body()]);
                throw new \Exception('API request failed: ' . $response->body());
            }

        } catch (\Exception $e) {
            \Log::error('Chat error', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'response' => 'Xin lỗi, có lỗi xảy ra khi xử lý tin nhắn của bạn. Vui lòng thử lại sau.'
            ], 500);
        }
    }
}
