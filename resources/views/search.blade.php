<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Search - Shop Thời Trang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <style>
        .search-card {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .search-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }
        .search-card .card-title {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        @media (max-width: 767.98px) {
            .search-title {
                font-size: 1.3rem;
                margin-bottom: 0.85rem !important;
            }
            .search-result-text {
                font-size: 0.9rem;
                margin-bottom: 0.85rem !important;
            }
            .search-filter-toggle {
                width: 100%;
                margin-bottom: 0.75rem;
            }
            .search-filters .card {
                margin-bottom: 0.75rem !important;
            }
            .search-filters .card h5 {
                font-size: 1rem;
                margin-bottom: 0.6rem;
            }
            .search-filters .form-check-label,
            .search-filters .form-check-input {
                font-size: 0.9rem;
            }
            .search-products-grid {
                --bs-gutter-x: 0.6rem;
                --bs-gutter-y: 0.6rem;
            }
            .search-products-grid .card-img-top {
                height: 150px;
                object-fit: cover;
            }
            .search-products-grid .card-body {
                padding: 0.6rem;
            }
            .search-products-grid .card-title {
                font-size: 0.9rem;
                margin-bottom: 0.35rem;
            }
            .search-products-grid .card-text {
                font-size: 0.85rem;
                margin-bottom: 0;
            }
        }
    </style>
</head>
<body>
    @include('partials.header')

    <div class="container my-5">
        <h2 class="text-center mb-4 search-title">Tìm kiếm sản phẩm</h2>

        <!-- Search Form -->
        <!-- Removed search form as per user request -->
        <div class="row justify-content-center mb-4">
            <div class="col-md-8">
            </div>
        </div>

        @if($query)
            <p class="text-center search-result-text">Kết quả tìm kiếm cho: <strong>"{{ $query }}"</strong></p>
        @endif

        <button class="btn btn-outline-dark d-md-none search-filter-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#searchFilters" aria-expanded="false" aria-controls="searchFilters">
            <i class="bi bi-sliders"></i> Sắp xếp
        </button>

        <div class="row">
            <div class="col-md-3 collapse d-md-block search-filters" id="searchFilters">
                <div class="card p-3 mb-4">
                    <h5>Sắp xếp</h5>
                    <form method="GET" action="{{ route('search') }}">
                        <input type="hidden" name="q" value="{{ $query }}">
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
            </div>
            <div class="col-md-9">
                @if($products->count() > 0)
                    <div class="row row-cols-2 row-cols-md-3 g-4 search-products-grid">
                        @foreach ($products as $product)
                        <div class="col">
                            <div class="card h-100 search-card">
                                <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                                    @if ($product->images && is_array($product->images) && count($product->images) > 0)
                                    <img src="{{ $product->images[0] }}" class="card-img-top" alt="{{ $product->name }}" />
                                    @elseif ($product->image_url)
                                    <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}" />
                                    @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        No Image
                                    </div>
                                    @endif
                                    <div class="card-body">
                                        <h5 class="card-title text-dark">{{ $product->name }}</h5>
                                        <p class="card-text text-danger fw-bold">{{ number_format($product->price, 0, ',', '.') }} VND</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center">
                        <p>Không tìm thấy sản phẩm nào phù hợp với từ khóa "{{ $query }}".</p>
                        <a href="{{ route('shop') }}" class="btn btn-primary">Xem tất cả sản phẩm</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
     @include('partials.footer')
</body>
</html>
