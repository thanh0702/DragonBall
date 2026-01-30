<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Wishlist - Shop Thời Trang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .wishlist-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 50px 0;
            margin-bottom: 40px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
        }

        .wishlist-header h1 {
            font-size: 36px;
            font-weight: 700;
            margin: 0;
        }

        .wishlist-header p {
            margin: 10px 0 0 0;
            opacity: 0.95;
            font-size: 16px;
        }

        .wishlist-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 28px;
        }

        .wishlist-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            position: relative;
            height: 100%;
        }

        .wishlist-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 16px 32px rgba(102, 126, 234, 0.2);
            border-color: #667eea;
        }

        .product-image-wrapper {
            position: relative;
            width: 100%;
            height: 260px;
            background: #f7fafc;
            overflow: hidden;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .wishlist-card:hover .product-image {
            transform: scale(1.08);
        }

        .wishlist-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(255, 255, 255, 0.95);
            border: none;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .wishlist-btn:hover {
            background: white;
            transform: scale(1.1);
        }

        .wishlist-btn i {
            font-size: 1.3rem;
            color: #e53e3e;
        }

        .wishlist-btn:disabled {
            opacity: 0.7;
        }

        .product-details {
            padding: 24px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-size: 16px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 10px;
            line-height: 1.4;
            min-height: 42px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-price {
            font-size: 22px;
            font-weight: 800;
            color: #667eea;
            margin-bottom: 16px;
            letter-spacing: 0.3px;
        }

        .price-currency {
            font-size: 14px;
            opacity: 0.8;
        }

        .view-detail-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .view-detail-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }

        .view-detail-btn:active {
            transform: translateY(-1px);
        }

        .empty-state {
            text-align: center;
            padding: 80px 40px;
        }

        .empty-icon {
            font-size: 80px;
            color: #cbd5e0;
            margin-bottom: 20px;
        }

        .empty-title {
            font-size: 28px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .empty-text {
            font-size: 16px;
            color: #718096;
            margin-bottom: 30px;
        }

        .continue-shopping-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 14px 40px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .continue-shopping-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }

        .wishlist-count-text {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
            margin-top: 8px;
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: scale(1);
            }
            to {
                opacity: 0;
                transform: scale(0.95);
            }
        }

        .col {
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .no-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e0 100%);
            color: #718096;
            font-weight: 600;
            font-size: 14px;
        }
    </style>
</head>
<body>
    @include('partials.header')

    <div class="wishlist-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <h1><i class="bi bi-heart-fill"></i> Your Wishlist</h1>
                    <p class="wishlist-count-text">
                        @if($wishlists->count() > 0)
                            <span class="wishlist-count">{{ $wishlists->count() }}</span> item(s) saved
                        @else
                            No items yet
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="container" style="margin-bottom: 60px;">
        @if($wishlists->count() > 0)
            <div class="wishlist-container">
                <div class="product-grid">
                    @foreach($wishlists as $wishlist)
                    <div class="col">
                        <div class="wishlist-card">
                            <button class="wishlist-btn" data-product-id="{{ $wishlist->product_id }}" title="Remove from wishlist">
                                <i class="bi bi-heart-fill"></i>
                            </button>
                            
                            <div class="product-image-wrapper">
                                @if ($wishlist->product->images && is_array($wishlist->product->images) && count($wishlist->product->images) > 0)
                                    <img src="{{ $wishlist->product->images[0] }}" class="product-image" alt="{{ $wishlist->product->name }}" />
                                @elseif ($wishlist->product->image_url)
                                    <img src="{{ $wishlist->product->image_url }}" class="product-image" alt="{{ $wishlist->product->name }}" />
                                @else
                                    <div class="no-image-placeholder">
                                        <i class="bi bi-image" style="font-size: 40px; opacity: 0.5;"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="product-details">
                                <h5 class="product-name">{{ $wishlist->product->name }}</h5>
                                <div class="product-price">
                                    {{ number_format($wishlist->product->price, 0, ',', '.') }}
                                    <span class="price-currency">VND</span>
                                </div>
                                <a href="{{ route('product.show', $wishlist->product->slug) }}" class="view-detail-btn">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="wishlist-container">
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-heart"></i>
                    </div>
                    <h2 class="empty-title">Your Wishlist is Empty</h2>
                    <p class="empty-text">Start adding items to save them for later</p>
                    <a href="{{ route('home') }}" class="continue-shopping-btn">
                        <i class="bi bi-shop"></i> Continue Shopping
                    </a>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateWishlistBadge(delta) {
            const countSpan = document.querySelector('.wishlist-count');
            if (countSpan) {
                const currentCount = parseInt(countSpan.textContent);
                const newCount = currentCount + delta;
                if (newCount > 0) {
                    countSpan.textContent = newCount;
                } else {
                    const badge = countSpan.closest('.badge');
                    if (badge) badge.remove();
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.wishlist-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const productId = this.getAttribute('data-product-id');
                    const card = this.closest('.col');
                    const btn = this;
                    
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    
                    if (!csrfToken) {
                        console.error('CSRF token not found');
                        alert('Security error. Please refresh the page.');
                        return;
                    }
                    
                    const originalIcon = btn.innerHTML;
                    btn.innerHTML = '<i class="bi bi-hourglass-split" style="color: #667eea;"></i>';
                    btn.disabled = true;
                    
                    fetch('/wishlist/toggle', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ product_id: productId })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success && !data.added) {
                            card.style.animation = 'fadeOut 0.4s ease-out';
                            setTimeout(() => {
                                card.remove();
                                updateWishlistBadge(-1);
                                
                                if (document.querySelectorAll('.col').length === 0) {
                                    setTimeout(() => location.reload(), 300);
                                }
                            }, 400);
                        } else {
                            btn.innerHTML = originalIcon;
                            btn.disabled = false;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred. Please try again.');
                        btn.innerHTML = originalIcon;
                        btn.disabled = false;
                    });
                });
            });
        });
    </script>
    @include('partials.footer')
</body>
</html>
