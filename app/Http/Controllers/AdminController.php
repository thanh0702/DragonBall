<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\QrCode;
use App\Models\ChatMessage;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Configuration\Configuration;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function indexCategories(Request $request)
    {
        $query = Category::query();
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
        }
        
        $categories = $query->get();
        return view('admin.categories.index', compact('categories'));
    }

    // Order management methods
    public function indexOrders(\Illuminate\Http\Request $request)
    {
        $query = \App\Models\Order::with('user')->orderBy('created_at', 'desc');
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('_id', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  });
        }
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        $orders = $query->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder(\App\Models\Order $order)
    {
        $order->load('user', 'orderItems.product', 'receiptQrs');
        return view('admin.orders.show', compact('order'));
    }

    public function updateOrder(\Illuminate\Http\Request $request, \App\Models\Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:pending,active,shipping,completed,cancelled,refunded',
        ]);

        $newStatus = $request->input('status');
        $oldStatus = $order->status;

        $order->load('orderItems.product');

        // If status is being changed to active, reduce product stock
        if ($newStatus === \App\Models\Order::STATUS_ACTIVE && $oldStatus !== \App\Models\Order::STATUS_ACTIVE) {
            foreach ($order->orderItems as $item) {
                $product = $item->product;
                if ($product) {
                    $product->stock_quantity = max(0, $product->stock_quantity - $item->quantity);
                    $product->save();
                }
            }
        }

        // If status changes to cancelled or refunded and was not cancelled or refunded before, increase stock quantity
        if (
            in_array($newStatus, [\App\Models\Order::STATUS_CANCELLED, \App\Models\Order::STATUS_REFUNDED]) &&
            !in_array($oldStatus, [\App\Models\Order::STATUS_CANCELLED, \App\Models\Order::STATUS_REFUNDED])
        ) {
            foreach ($order->orderItems as $item) {
                $product = $item->product;
                if ($product) {
                    $product->stock_quantity += $item->quantity;
                    $product->save();
                }
            }
        }

        $order->status = $newStatus;
        $order->save();

        return redirect()->route('admin.orders.show', $order)->with('success', 'Order status updated successfully.');
    }

    public function createCategory()
    {
        return view('admin.categories.create');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'sizes' => 'nullable|string',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            try {
                Configuration::instance()->cloud->cloudName = config('services.cloudinary.cloud_name');
                Configuration::instance()->cloud->apiKey = config('services.cloudinary.api_key');
                Configuration::instance()->cloud->apiSecret = config('services.cloudinary.api_secret');

                $uploadApi = new UploadApi();
                $uploadResult = $uploadApi->upload($request->file('image')->getRealPath(), [
                    'folder' => 'categories'
                ]);
                $imageUrl = $uploadResult['secure_url'];
            } catch (\Exception $e) {
                // Log the error and continue without image
                \Log::error('Image upload failed: ' . $e->getMessage());
                return redirect()->back()->withErrors(['image' => 'The image failed to upload. Please try again.']);
            }
        }

        $sizes = null;
        if ($request->has('has_sizes') && $request->sizes) {
            $sizes = array_map('trim', preg_split('/[\r\n,]+/', $request->sizes));
            $sizes = array_filter($sizes);
        }

        Category::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'imageurl' => $imageUrl,
            'sizes' => $sizes,
        ]);

        return redirect()->route('admin.categories.create')->with('success', 'Đã thêm danh mục thành công! Hãy tiếp tục thêm danh mục khác.');
    }

    // New methods for product management
    public function indexProducts(Request $request)
    {
        $query = Product::with('category');
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
        }
        
        $products = $query->get();
        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'size' => 'nullable|string|max:255',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $imageUrls = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                if ($image) {
                    try {
                        Configuration::instance()->cloud->cloudName = config('services.cloudinary.cloud_name');
                        Configuration::instance()->cloud->apiKey = config('services.cloudinary.api_key');
                        Configuration::instance()->cloud->apiSecret = config('services.cloudinary.api_secret');

                        $uploadApi = new UploadApi();
                        $uploadResult = $uploadApi->upload($image->getRealPath(), [
                            'folder' => 'products'
                        ]);
                        $imageUrls[] = $uploadResult['secure_url'];
                    } catch (\Exception $e) {
                        \Log::error('Image upload failed: ' . $e->getMessage());
                        return redirect()->back()->withErrors(['images' => 'One or more images failed to upload. Please try again.']);
                    }
                }
            }
        }

        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'size' => $request->size,
            'images' => $imageUrls,
        ]);

        return redirect()->route('admin.products.create')->with('success', 'Sản phẩm đã được thêm thành công! Hãy tiếp tục thêm sản phẩm khác.');
    }

    public function editProduct(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'size' => 'nullable|string|max:255',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $imageUrls = $product->images ?? [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                if ($image) {
                    try {
                        Configuration::instance()->cloud->cloudName = config('services.cloudinary.cloud_name');
                        Configuration::instance()->cloud->apiKey = config('services.cloudinary.api_key');
                        Configuration::instance()->cloud->apiSecret = config('services.cloudinary.api_secret');

                        $uploadApi = new UploadApi();
                        $uploadResult = $uploadApi->upload($image->getRealPath(), [
                            'folder' => 'products'
                        ]);
                        $imageUrls[$index] = $uploadResult['secure_url'];
                    } catch (\Exception $e) {
                        \Log::error('Image upload failed: ' . $e->getMessage());
                        return redirect()->back()->withErrors(['images' => 'One or more images failed to upload. Please try again.']);
                    }
                }
            }
        }
        // Remove null values and reindex array
        $imageUrls = array_values(array_filter($imageUrls));

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'size' => $request->size,
            'images' => $imageUrls,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }

    public function productReport(Request $request)
    {
        // Lấy tham số ngày từ request
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : Carbon::now()->startOfDay();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : Carbon::now()->endOfDay();
        
        // Load tất cả sản phẩm cùng category
        $allProducts = Product::with('category')->get();
        
        $totalProducts = $allProducts->count();
        $lowStockProducts = $allProducts->where('stock_quantity', '>', 0)->where('stock_quantity', '<=', 10)->count();
        
        // Tính giá trị hàng tồn kho
        $totalValue = $allProducts->sum(function($product) {
            return $product->price * $product->stock_quantity;
        });
        $inventoryValue = (object)['total_value' => $totalValue];
        
        // Sản phẩm theo danh mục
        $productsByCategory = $allProducts
            ->groupBy('category_id')
            ->map(function($items) {
                return [
                    'category' => $items->first()->category->name ?? 'N/A',
                    'count' => $items->count()
                ];
            })->values();
        
        // Sản phẩm sắp hết hàng (≤10 cái)
        $almostOutOfStock = $allProducts
            ->filter(function($product) {
                return $product->stock_quantity > 0 && $product->stock_quantity <= 10;
            })
            ->sortBy('stock_quantity')
            ->take(10)
            ->values();
        
        // Sản phẩm được bán chạy (Top 10 - số lượng bán trong khoảng thời gian)
        $completedOrders = Order::whereIn('status', [Order::STATUS_COMPLETED, Order::STATUS_PAID])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('orderItems.product')
            ->get();
        
        $bestSellingMap = [];
        foreach ($completedOrders as $order) {
            foreach ($order->orderItems as $item) {
                if (!isset($bestSellingMap[$item->product_id])) {
                    $bestSellingMap[$item->product_id] = [
                        'product' => $item->product,
                        'quantity' => 0,
                        'revenue' => 0
                    ];
                }
                $bestSellingMap[$item->product_id]['quantity'] += $item->quantity;
                $bestSellingMap[$item->product_id]['revenue'] += $item->price * $item->quantity;
            }
        }
        
        $bestSellingProducts = collect($bestSellingMap)
            ->sortByDesc('quantity')
            ->take(10)
            ->values();
        
        // Sản phẩm được tạo trong khoảng thời gian
        $productsCreatedInRange = $allProducts->filter(function($product) use ($startDate, $endDate) {
            return $product->created_at >= $startDate && $product->created_at <= $endDate;
        })->count();
        
        // Tổng số đơn hàng thành công trong khoảng thời gian
        $successfulOrders = $completedOrders->count();
        
        // Tổng doanh thu trong khoảng thời gian
        $totalRevenue = $completedOrders->sum('total_amount');
        
        // Sản phẩm đã bán theo ngày
        $soldByDay = Order::whereIn('status', [Order::STATUS_COMPLETED, Order::STATUS_PAID])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('orderItems.product')
            ->get()
            ->groupBy(function($order) {
                return $order->created_at->format('d/m/Y');
            })
            ->map(function($ordersByDay) {
                $totalQty = 0;
                $totalAmount = 0;
                foreach ($ordersByDay as $order) {
                    foreach ($order->orderItems as $item) {
                        $totalQty += $item->quantity;
                        $totalAmount += $item->price * $item->quantity;
                    }
                }
                return [
                    'quantity' => $totalQty,
                    'amount' => $totalAmount,
                    'orders' => $ordersByDay->count()
                ];
            });
        
        return view('admin.products.report', compact(
            'totalProducts',
            'lowStockProducts',
            'inventoryValue',
            'productsByCategory',
            'almostOutOfStock',
            'bestSellingProducts',
            'productsCreatedInRange',
            'successfulOrders',
            'totalRevenue',
            'soldByDay',
            'startDate',
            'endDate'
        ));
    }

    public function editCategory(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'sizes' => 'nullable|string',
        ]);

        $imageUrl = $category->imageurl;
        if ($request->hasFile('image')) {
            try {
                Configuration::instance()->cloud->cloudName = config('services.cloudinary.cloud_name');
                Configuration::instance()->cloud->apiKey = config('services.cloudinary.api_key');
                Configuration::instance()->cloud->apiSecret = config('services.cloudinary.api_secret');

                $uploadApi = new UploadApi();
                $uploadResult = $uploadApi->upload($request->file('image')->getRealPath(), [
                    'folder' => 'categories'
                ]);
                $imageUrl = $uploadResult['secure_url'];
            } catch (\Exception $e) {
                // Log the error and continue without image
                \Log::error('Image upload failed: ' . $e->getMessage());
                return redirect()->back()->withErrors(['image' => 'The image failed to upload. Please try again.']);
            }
        }

        $sizes = $category->sizes;
        if ($request->has('has_sizes') && $request->sizes) {
            $sizes = array_map('trim', preg_split('/[\r\n,]+/', $request->sizes));
            $sizes = array_filter($sizes);
        } elseif (!$request->has('has_sizes')) {
            $sizes = null;
        }

        $category->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'imageurl' => $imageUrl,
            'sizes' => $sizes,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully!');
    }

    public function deleteCategory(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully!');
    }

    public function createBanner()
    {
        return view('admin.banners.create');
    }

    public function storeBanner(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'link' => 'nullable|url',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            try {
                Configuration::instance()->cloud->cloudName = config('services.cloudinary.cloud_name');
                Configuration::instance()->cloud->apiKey = config('services.cloudinary.api_key');
                Configuration::instance()->cloud->apiSecret = config('services.cloudinary.api_secret');

                $uploadApi = new UploadApi();
                $uploadResult = $uploadApi->upload($request->file('image')->getRealPath(), [
                    'folder' => 'banners'
                ]);
                $imageUrl = $uploadResult['secure_url'];
            } catch (\Exception $e) {
                \Log::error('Image upload failed: ' . $e->getMessage());
                return redirect()->back()->withErrors(['image' => 'The image failed to upload. Please try again.']);
            }
        }

        Banner::create([
            'image' => $imageUrl,
            'link' => $request->link,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Banner created successfully!');
    }

    public function indexBanners()
    {
        $banners = Banner::all();
        return view('admin.banners.index', compact('banners'));
    }

    public function editBanner(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function updateBanner(Request $request, Banner $banner)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'link' => 'nullable|url',
        ]);

        $imageUrl = $banner->image;
        if ($request->hasFile('image')) {
            try {
                Configuration::instance()->cloud->cloudName = config('services.cloudinary.cloud_name');
                Configuration::instance()->cloud->apiKey = config('services.cloudinary.api_key');
                Configuration::instance()->cloud->apiSecret = config('services.cloudinary.api_secret');

                $uploadApi = new UploadApi();
                $uploadResult = $uploadApi->upload($request->file('image')->getRealPath(), [
                    'folder' => 'banners'
                ]);
                $imageUrl = $uploadResult['secure_url'];
            } catch (\Exception $e) {
                \Log::error('Image upload failed: ' . $e->getMessage());
                return redirect()->back()->withErrors(['image' => 'The image failed to upload. Please try again.']);
            }
        }

        $banner->update([
            'image' => $imageUrl,
            'link' => $request->link,
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Banner updated successfully!');
    }

    public function deleteBanner(Banner $banner)
    {
        $banner->delete();
        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted successfully!');
    }

    // QR Code management methods
    public function indexQrCodes()
    {
        $qrCodes = QrCode::all();
        return view('admin.qr_codes.index', compact('qrCodes'));
    }

    public function createQrCode()
    {
        return view('admin.qr_codes.create');
    }

    public function storeQrCode(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            try {
                Configuration::instance()->cloud->cloudName = config('services.cloudinary.cloud_name');
                Configuration::instance()->cloud->apiKey = config('services.cloudinary.api_key');
                Configuration::instance()->cloud->apiSecret = config('services.cloudinary.api_secret');

                $uploadApi = new UploadApi();
                $uploadResult = $uploadApi->upload($request->file('image')->getRealPath(), [
                    'folder' => 'qr_codes'
                ]);
                $imageUrl = $uploadResult['secure_url'];
            } catch (\Exception $e) {
                \Log::error('Image upload failed: ' . $e->getMessage());
                return redirect()->back()->withErrors(['image' => 'The image failed to upload. Please try again.']);
            }
        }

        QrCode::create([
            'content' => $request->content,
            'title' => $request->title,
            'image' => $imageUrl,
        ]);

        return redirect()->route('admin.qr_codes.index')->with('success', 'QR Code created successfully!');
    }

    public function editQrCode(QrCode $qrCode)
    {
        return view('admin.qr_codes.edit', compact('qrCode'));
    }

    public function updateQrCode(Request $request, QrCode $qrCode)
    {
        $request->validate([
            'content' => 'required|string',
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $imageUrl = $qrCode->image;
        if ($request->hasFile('image')) {
            try {
                Configuration::instance()->cloud->cloudName = config('services.cloudinary.cloud_name');
                Configuration::instance()->cloud->apiKey = config('services.cloudinary.api_key');
                Configuration::instance()->cloud->apiSecret = config('services.cloudinary.api_secret');

                $uploadApi = new UploadApi();
                $uploadResult = $uploadApi->upload($request->file('image')->getRealPath(), [
                    'folder' => 'qr_codes'
                ]);
                $imageUrl = $uploadResult['secure_url'];
            } catch (\Exception $e) {
                \Log::error('Image upload failed: ' . $e->getMessage());
                return redirect()->back()->withErrors(['image' => 'The image failed to upload. Please try again.']);
            }
        }

        $qrCode->update([
            'content' => $request->content,
            'title' => $request->title,
            'image' => $imageUrl,
        ]);

        return redirect()->route('admin.qr_codes.index')->with('success', 'QR Code updated successfully!');
    }

    public function deleteQrCode(QrCode $qrCode)
    {
        $qrCode->delete();
        return redirect()->route('admin.qr_codes.index')->with('success', 'QR Code deleted successfully!');
    }

    // Chat Message management methods
    public function indexChatMessages()
    {
        $chatMessages = ChatMessage::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.chat_messages.index', compact('chatMessages'));
    }



    public function editChatMessage(ChatMessage $chatMessage)
    {
        return view('admin.chat_messages.edit', compact('chatMessage'));
    }

    public function dashboard()
    {
        // Total orders
        $totalOrders = \App\Models\Order::count();

        // Total revenue from completed orders
        $totalRevenue = \App\Models\Order::where('status', 'completed')->sum('total_amount');

        // Total pending orders
        $totalPending = \App\Models\Order::where('status', 'pending')->count();

        // Total shipping orders
        $totalShipping = \App\Models\Order::where('status', 'shipping')->count();

        // Monthly revenue for the last 12 months
        $monthlyRevenue = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $month = $date->format('M Y');
            $revenue = \App\Models\Order::where('status', 'completed')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('total_amount');
            $monthlyRevenue[$month] = $revenue;
        }

        return view('admin.dashboard', compact('totalOrders', 'totalRevenue', 'totalPending', 'totalShipping', 'monthlyRevenue'));
    }

    // Sales methods for employees
    public function salesPage(Request $request)
    {
        $categories = Category::all();

        $query = Product::query();

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', '%' . $search . '%');
        }

        $products = $query->paginate(20);

        // Get current cart count for the employee user
        $cartCount = $this->getEmployeeCart()->items()->sum('quantity');

        return view('admin.sales', compact('categories', 'products', 'cartCount'))
            ->with('search', $request->search)
            ->with('selectedCategory', $request->category);
    }

    // Helper to get or create employee cart
    protected function getEmployeeCart()
    {
        $user = Auth::user();
        $cart = Cart::firstOrCreate(
            ['user_id' => $user->id],
            ['session_id' => null]
        );
        return $cart;
    }

    // Show employee cart page
    public function cartPage()
    {
        $cart = $this->getEmployeeCart();
        $cart->load('items.product');
        return view('admin.cart', compact('cart'));
    }

    // Add product to employee cart via ajax
    public function addToCart(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,_id',
                'quantity' => 'sometimes|integer|min:1',
                'size' => 'sometimes|string|nullable',
            ]);

            $cart = $this->getEmployeeCart();

            $quantity = $request->input('quantity', 1);
            $productId = $request->product_id;
            $size = $request->input('size', null);

            // Check if item exists in cart already with same product and size
            $cartItem = CartItem::where('cart_id', $cart->_id)
                ->where('product_id', $productId)
                ->where('size', $size)
                ->first();

            if ($cartItem) {
                $cartItem->quantity += $quantity;
                $cartItem->save();
            } else {
                $cartItem = new CartItem([
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'size' => $size,
                ]);
                $cart->items()->save($cartItem);
            }

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart',
                'cartCount' => $this->getEmployeeCart()->items()->sum('quantity')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Exception: '.$e->getMessage(),
            ], 500);
        }
    }

    // Get cart item count for ajax badge update
    public function getCartCount()
    {
        $cart = $this->getEmployeeCart();
        $count = $cart->items()->sum('quantity');
        return response()->json(['count' => $count]);
    }

    // Update cart item quantity
    public function updateCartItem(Request $request)
    {
        $request->validate([
            'cart_item_id' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            $cart = $this->getEmployeeCart();
            $cartItem = CartItem::where('cart_id', $cart->_id)
                ->where('_id', $request->cart_item_id)
                ->first();

            if (!$cartItem) {
                return response()->json(['success' => false, 'message' => 'Cart item not found'], 404);
            }

            $cartItem->quantity = $request->quantity;
            $cartItem->save();

            return response()->json([
                'success' => true,
                'message' => 'Cart item updated',
                'cartCount' => $this->getEmployeeCart()->items()->sum('quantity'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage(),
            ], 500);
        }
    }

    // Delete cart item
    public function deleteCartItem(Request $request)
    {
        $request->validate([
            'cart_item_id' => 'required|string',
        ]);

        try {
            $cart = $this->getEmployeeCart();
            $cartItem = CartItem::where('cart_id', $cart->_id)
                ->where('_id', $request->cart_item_id)
                ->first();

            if (!$cartItem) {
                return response()->json(['success' => false, 'message' => 'Cart item not found'], 404);
            }

            $cartItem->delete();

            return response()->json([
                'success' => true,
                'message' => 'Cart item deleted',
                'cartCount' => $this->getEmployeeCart()->items()->sum('quantity'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage(),
            ], 500);
        }
    }

    // Process employee payment
    public function processEmployeePayment(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,transfer',
        ]);

        $user = Auth::user();
        $cart = $this->getEmployeeCart();
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()->route('admin.sales.cart')->with('error', 'Giỏ hàng đang trống.');
        }

        // Calculate total
        $total = $cart->items->reduce(function ($carry, $item) {
            return $carry + (($item->product->price ?? 0) * $item->quantity);
        }, 0);

        // Create order
        $order = Order::create([
            'user_id' => $user->id,
            'total_amount' => $total,
            'status' => 'pending',
            'shipping_address' => 'Mua tại cửa hàng - Nhân viên: ' . $user->name,
            'payment_method' => $request->payment_method,
        ]);

        // Create order items
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->_id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price ?? 0,
                'size' => $item->size ?? null,
            ]);
        }

        // Clear cart
        $cart->items()->delete();

        return redirect()->route('admin.sales.order.details', $order->_id)->with('success', 'Đơn hàng đã được tạo thành công.');
    }

    // Show employee order details
    public function orderDetails($orderId)
    {
        $order = Order::with('orderItems.product')->findOrFail($orderId);

        // Ensure the order belongs to the authenticated employee
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to order.');
        }

        return view('admin.order_details', compact('order'));
    }

    // Complete order and deduct product quantities
    public function completeOrder($orderId)
    {
        $order = Order::with('orderItems.product')->findOrFail($orderId);

        // Ensure the order belongs to the authenticated employee
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to order.');
        }

        // Only allow completion if order is pending
        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'Chỉ có thể hoàn thành đơn hàng đang chờ xử lý.');
        }

        // Deduct product quantities
        foreach ($order->orderItems as $item) {
            $product = $item->product;
            if ($product) {
                // Check if enough stock
                if ($product->stock_quantity < $item->quantity) {
                    return redirect()->back()->with('error', 'Không đủ số lượng sản phẩm "' . $product->name . '" trong kho.');
                }

                // Deduct stock
                $product->stock_quantity -= $item->quantity;
                $product->save();
            }
        }

        // Update order status
        $order->status = 'completed';
        $order->save();

        return redirect()->route('admin.sales.order.invoice', $order->_id)->with('success', 'Đơn hàng đã được hoàn thành và số lượng sản phẩm đã được cập nhật.');
    }

    // Cancel order
    public function cancelOrder($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Ensure the order belongs to the authenticated employee
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to order.');
        }

        // Only allow cancellation if order is pending
        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'Chỉ có thể hủy đơn hàng đang chờ xử lý.');
        }

        // Update order status
        $order->status = 'cancelled';
        $order->save();

        return redirect()->back()->with('success', 'Đơn hàng đã được hủy.');
    }

    // Show invoice for completed order
    public function showInvoice($orderId)
    {
        $order = Order::with('orderItems.product')->findOrFail($orderId);

        // Ensure the order belongs to the authenticated employee
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to order.');
        }

        // Only allow invoice for completed orders
        if ($order->status !== 'completed') {
            return redirect()->route('admin.sales.order.details', $order->_id)->with('error', 'Chỉ có thể xuất hóa đơn cho đơn hàng đã hoàn thành.');
        }

        return view('admin.invoice', compact('order'));
    }

    // Show employee orders list
    public function ordersList()
    {
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)
            ->with('orderItems.product')
            ->latest()
            ->get();

        return view('admin.orders_list', compact('orders'));
    }

    // Show all orders for employee management
    public function allOrders()
    {
        $orders = Order::orderBy('created_at', 'desc')->get();
        return view('admin.all_orders', compact('orders'));
    }

    // Show order details for any order (employee management)
    public function showSalesOrder($orderId)
    {
        $order = Order::with('orderItems.product', 'receiptQrs')->findOrFail($orderId);
        return view('admin.order_show', compact('order'));
    }

    // Update order status for employee management
    public function updateOrderStatus(Request $request, $orderId)
    {
        $request->validate([
            'status' => 'required|string|in:pending,active,shipping,completed,cancelled,refunded',
        ]);

        $order = Order::findOrFail($orderId);
        $newStatus = $request->input('status');
        $oldStatus = $order->status;

        $order->load('orderItems.product');

        // If status is being changed to active, reduce product stock
        if ($newStatus === 'active' && $oldStatus !== 'active') {
            foreach ($order->orderItems as $item) {
                $product = $item->product;
                if ($product) {
                    $product->stock_quantity = max(0, $product->stock_quantity - $item->quantity);
                    $product->save();
                }
            }
        }

        // If status changes to cancelled or refunded and was not cancelled or refunded before, increase stock quantity
        if (
            in_array($newStatus, ['cancelled', 'refunded']) &&
            !in_array($oldStatus, ['cancelled', 'refunded'])
        ) {
            foreach ($order->orderItems as $item) {
                $product = $item->product;
                if ($product) {
                    $product->stock_quantity += $item->quantity;
                    $product->save();
                }
            }
        }

        $order->status = $newStatus;
        $order->save();

        return redirect()->route('admin.sales.orders.show', $order)->with('success', 'Trạng thái đơn hàng đã được cập nhật thành công.');
    }
}
