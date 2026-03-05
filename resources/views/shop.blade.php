<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Shop - Shop Thời Trang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <style>
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .product-image-container {
            position: relative;
            overflow: hidden;
        }
        .product-image {
            transition: opacity 0.3s ease;
        }
        .product-image.second {
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
        }
        .product-card:hover .product-image.first {
            opacity: 0;
        }
        .product-card:hover .product-image.second {
            opacity: 1;
        }

        /* Product Card Button Styles */
        .product-detail-btn {
            background-color: transparent;
            border: 0.5px solid #000;
            color: #000;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            display: block;
            text-align: center;
            width: 100%;
            transition: all 0.3s ease;
        }
        .product-detail-btn:hover {
            background-color: #000;
            color: white;
            text-decoration: none;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
        }
        .card-title {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        @media (max-width: 767.98px) {
            .shop-title {
                font-size: 1.35rem;
                margin-bottom: 1rem !important;
            }
            .shop-filter-toggle {
                width: 100%;
                margin-bottom: 0.75rem;
            }
            .shop-filters .card {
                margin-bottom: 0.75rem !important;
            }
            .shop-filters .card h5 {
                font-size: 1rem;
                margin-bottom: 0.6rem;
            }
            .shop-filters .form-check-label,
            .shop-filters .form-check-input {
                font-size: 0.9rem;
            }
            .shop-products-grid {
                --bs-gutter-x: 0.6rem;
                --bs-gutter-y: 0.6rem;
            }
            .shop-products-grid .card-body {
                padding: 0.65rem;
            }
            .shop-products-grid .card-title {
                font-size: 0.9rem;
                margin-bottom: 0.35rem;
            }
            .shop-products-grid .card-text {
                font-size: 0.8rem;
                margin-bottom: 0.35rem;
            }
            .shop-products-grid .product-image-container .card-img-top {
                height: 150px;
                object-fit: cover;
            }
            .shop-products-grid .product-detail-btn {
                font-size: 0.78rem;
                padding: 4px 8px;
            }
            .pagination .page-link {
                padding: 0.35rem 0.6rem;
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    @include('partials.header')

    <div class="container my-5">
        <h2 class="text-center mb-4 shop-title">Shop</h2>
        <button class="btn btn-outline-dark d-md-none shop-filter-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#shopFilters" aria-expanded="false" aria-controls="shopFilters">
            <i class="bi bi-sliders"></i> Sắp xếp & Danh mục
        </button>
        <div class="row">
            <div class="col-md-3 collapse d-md-block shop-filters" id="shopFilters">
                <div class="card p-3 mb-4">
                    <h5>Sắp xếp</h5>
                    <form method="GET" action="{{ route('shop') }}">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sort" id="sort_default" value="default" {{ (!isset($sort) || $sort == 'default') ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="form-check-label" for="sort_default">
                                Mặc định
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sort" id="sort_name_asc" value="name_asc" {{ (isset($sort) && $sort == 'name_asc') ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="form-check-label" for="sort_name_asc">
                                Tên A-Z
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sort" id="sort_name_desc" value="name_desc" {{ (isset($sort) && $sort == 'name_desc') ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="form-check-label" for="sort_name_desc">
                                Tên Z-A
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sort" id="sort_price_asc" value="price_asc" {{ (isset($sort) && $sort == 'price_asc') ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="form-check-label" for="sort_price_asc">
                                Giá thấp đến cao
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sort" id="sort_price_desc" value="price_desc" {{ (isset($sort) && $sort == 'price_desc') ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="form-check-label" for="sort_price_desc">
                                Giá cao xuống thấp
                            </label>
                        </div>
                    </form>
                </div>
                <div class="card p-3">
                    <h5>Danh mục</h5>
                    <form method="GET" action="{{ route('shop') }}">
                        <input type="hidden" name="sort" value="{{ $sort ?? 'default' }}">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="category" id="category_all" value="" {{ (!isset($categoryId) || $categoryId == '') ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="form-check-label" for="category_all">
                                Tất cả danh mục
                            </label>
                        </div>
                        @foreach ($categories as $cat)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="category" id="category_{{ $cat->id }}" value="{{ $cat->id }}" {{ (isset($categoryId) && $categoryId == $cat->id) ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="form-check-label" for="category_{{ $cat->id }}">
                                {{ $cat->name }}
                            </label>
                        </div>
                        @endforeach
                    </form>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row row-cols-2 row-cols-md-4 g-4 shop-products-grid">
                    @foreach ($products as $product)
                    <div class="col">
                        <div class="card h-100 position-relative product-card">
                            <div class="card-header d-flex justify-content-between align-items-center p-2">
                                <span class="badge bg-dark">{{ $product->category->name }}</span>
                                @if(Auth::check())
                                <button class="btn p-0 wishlist-btn" data-product-id="{{ $product->id }}" style="background: none; border: none; z-index: 10;">
                                    <i class="bi bi-heart{{ in_array($product->id, $wishlists ?? []) ? '-fill text-danger' : '' }}" style="font-size: 1.5rem;"></i>
                                </button>
                                @endif
                            </div>
                            <div class="product-image-container">
                                @if ($product->images && is_array($product->images) && count($product->images) > 1)
                                <img src="{{ $product->images[0] }}" class="card-img-top product-image first" alt="{{ $product->name }}" />
                                <img src="{{ $product->images[1] }}" class="card-img-top product-image second" alt="{{ $product->name }}" />
                                @elseif ($product->images && is_array($product->images) && count($product->images) > 0)
                                <img src="{{ $product->images[0] }}" class="card-img-top product-image first" alt="{{ $product->name }}" />
                                @elseif ($product->image_url)
                                <img src="{{ $product->image_url }}" class="card-img-top product-image first" alt="{{ $product->name }}" />
                                @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    No Image
                                </div>
                                @endif
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-dark">{{ $product->name }}</h5>
                                <p class="card-text text-muted">Size: {{ $product->size }}</p>
                                <p class="card-text text-danger fw-bold">{{ number_format($product->price, 0, ',', '.') }} VND</p>
                                <div class="text-center">
                                    <a href="{{ route('product.show', $product->slug) }}" class="product-detail-btn">Chi tiết</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <nav aria-label="Page navigation" class="mt-5">
                    <ul class="pagination justify-content-center">
                        {{-- Previous Page Link --}}
                        @if ($products->onFirstPage())
                            <li class="page-item disabled"><span class="page-link">← Trước</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}&sort={{ $sort }}&category={{ $categoryId ?? '' }}">← Trước</a></li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                            @if ($page == $products->currentPage())
                                <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $url }}&sort={{ $sort }}&category={{ $categoryId ?? '' }}">{{ $page }}</a></li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($products->hasMorePages())
                            <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}&sort={{ $sort }}&category={{ $categoryId ?? '' }}">Tiếp →</a></li>
                        @else
                            <li class="page-item disabled"><span class="page-link">Tiếp →</span></li>
                        @endif
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.wishlist-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const productId = this.getAttribute('data-product-id');
                    const icon = this.querySelector('i');
                    fetch('/wishlist/toggle', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ product_id: productId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            if (data.added) {
                                icon.className = 'bi bi-heart-fill text-danger';
                            } else {
                                icon.className = 'bi bi-heart';
                            }
                        }
                    })
                    .catch(error => console.error('Error:', error));
                });
            });
        });
    </script>
     @include('partials.footer')
</body>
</html>
