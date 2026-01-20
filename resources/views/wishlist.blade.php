<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Wishlist - Shop Thời Trang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
</head>
<body>
    @include('partials.header')

    <div class="container my-5">
        <h1 class="text-center mb-4">Wishlist của bạn</h1>
        @if($wishlists->count() > 0)
        <div class="row row-cols-1 row-cols-md-4 g-4">
            @foreach($wishlists as $wishlist)
            <div class="col">
                <div class="card h-100 position-relative">
                    <button class="btn position-absolute top-0 end-0 m-2 p-0 wishlist-btn" data-product-id="{{ $wishlist->product_id }}" style="background: none; border: none; z-index: 10;">
                        <i class="bi bi-heart-fill text-danger" style="font-size: 1.5rem;"></i>
                    </button>
                    @if ($wishlist->product->images && is_array($wishlist->product->images) && count($wishlist->product->images) > 0)
                        <img src="{{ $wishlist->product->images[0] }}" class="card-img-top" alt="{{ $wishlist->product->name }}" style="height: 200px; object-fit: cover;" />
                    @elseif ($wishlist->product->image_url)
                        <img src="{{ $wishlist->product->image_url }}" class="card-img-top" alt="{{ $wishlist->product->name }}" />
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            No Image
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title text-dark">{{ $wishlist->product->name }}</h5>
                        <p class="card-text text-danger fw-bold">{{ number_format($wishlist->product->price, 0, ',', '.') }} VND</p>
                        <a href="{{ route('product.show', $wishlist->product->slug) }}" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-eye"></i> Xem chi tiết
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center">
            <p>Wishlist của bạn đang trống.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Tiếp tục mua sắm</a>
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
                    const productName = this.closest('.col').querySelector('.card-title').textContent.trim();
                    const card = this.closest('.col');
                    const btn = this;
                    
                    // Get CSRF token
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    
                    if (!csrfToken) {
                        console.error('CSRF token not found');
                        alert('Lỗi bảo mật. Vui lòng làm mới trang.');
                        return;
                    }
                    
                    // Add loading state
                    const originalIcon = btn.innerHTML;
                    btn.innerHTML = '<i class="bi bi-hourglass-split text-danger" style="font-size: 1.5rem;"></i>';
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
                            // Remove from wishlist
                            card.style.animation = 'fadeOut 0.3s ease-out';
                            setTimeout(() => {
                                card.remove();
                                updateWishlistBadge(-1);
                                
                                // Reload if empty
                                if (document.querySelectorAll('.col').length === 0) {
                                    setTimeout(() => location.reload(), 300);
                                }
                            }, 300);
                        } else {
                            // Restore button if not removed
                            btn.innerHTML = originalIcon;
                            btn.disabled = false;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Có lỗi xảy ra. Vui lòng thử lại.');
                        btn.innerHTML = originalIcon;
                        btn.disabled = false;
                    });
                });
            });
        });
    </script>
    <style>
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
    </style>
     @include('partials.footer')
</body>
</html>
