@extends('admin.layout')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Sales</li>
    </ol>
</nav>
@endsection

@section('content')
<style>
    .sales-header {
        background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
        color: white;
        padding: 30px;
        border-radius: 10px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    .sales-header h2 {
        margin: 0;
        font-weight: 700;
        font-size: 28px;
    }

    .sales-header .cart-link {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        padding: 10px 20px;
        border-radius: 25px;
        color: white;
        text-decoration: none;
        font-weight: 600;
        margin-top: 10px;
        transition: all 0.3s ease;
        border: 2px solid rgba(255, 255, 255, 0.4);
    }

    .sales-header .cart-link:hover {
        background: rgba(255, 255, 255, 0.3);
        border-color: white;
    }

    .filter-section {
        background: white;
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 30px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .filter-section .form-control,
    .filter-section .form-select {
        border: 2px solid #e2e8f0;
        border-radius: 6px;
        padding: 10px 15px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .filter-section .form-control:focus,
    .filter-section .form-select:focus {
        border-color: #2d3748;
        box-shadow: 0 0 0 0.2rem rgba(45, 55, 72, 0.15);
    }

    .filter-section .btn-search {
        background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
        border: none;
        padding: 10px 30px;
        font-weight: 600;
        border-radius: 6px;
    }

    .filter-section .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 24px;
    }

    .product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        border-color: #2d3748;
    }

    .product-image {
        width: 100%;
        height: 240px;
        object-fit: cover;
        background: #f7fafc;
    }

    .product-info {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .product-name {
        font-size: 16px;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 8px;
        line-height: 1.4;
        min-height: 38px;
    }

    .product-description {
        font-size: 13px;
        color: #718096;
        margin-bottom: 12px;
        line-height: 1.5;
    }

    .product-price {
        font-size: 20px;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 8px;
    }

    .product-stock {
        font-size: 12px;
        color: #a0aec0;
        margin-bottom: 16px;
    }

    .stock-badge {
        display: inline-block;
        padding: 4px 12px;
        background: #edf2f7;
        border-radius: 20px;
        font-weight: 600;
        color: #2d3748;
    }

    .stock-badge.low {
        background: #fed7d7;
        color: #c53030;
    }

    .stock-badge.out {
        background: #fed7d7;
        color: #c53030;
    }

    .add-to-cart-btn {
        background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
        border: none;
        color: white;
        padding: 10px 16px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }

    .add-to-cart-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
    }

    .add-to-cart-btn:disabled {
        opacity: 0.7;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state-icon {
        font-size: 64px;
        color: #cbd5e0;
        margin-bottom: 20px;
    }

    .empty-state-text {
        font-size: 18px;
        color: #718096;
    }

    .pagination {
        margin-top: 40px;
        justify-content: center;
    }

    .pagination .page-link {
        border-color: #e2e8f0;
        color: #2d3748;
        border-radius: 6px;
        margin: 0 4px;
    }

    .pagination .page-link:hover {
        background: #2d3748;
        border-color: #2d3748;
        color: white;
    }

    .pagination .page-item.active .page-link {
        background: #2d3748;
        border-color: #2d3748;
    }
</style>

<!-- Sales Header -->
<div class="sales-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h2><i class="bi bi-shop"></i> Point of Sale</h2>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">Manage product sales and track inventory</p>
        </div>
        <a href="{{ route('admin.sales.cart') }}" class="cart-link">
            <i class="bi bi-cart-fill"></i> Cart (<span id="cart-count">{{ $cartCount }}</span>)
        </a>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" id="filter-form">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-600">Search Products</label>
                <input type="text" name="search" class="form-control" placeholder="Search by name..." value="{{ $search }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-600">Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->_id }}" {{ $selectedCategory == $category->_id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-search w-100">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Products Grid -->
@if($products->count() > 0)
    <div class="product-grid">
        @foreach($products as $product)
            <div class="product-card">
                <img src="{{ $product->images[0] ?? 'https://via.placeholder.com/300x240?text=No+Image' }}" 
                     class="product-image" alt="{{ $product->name }}">
                <div class="product-info">
                    <h5 class="product-name">{{ $product->name }}</h5>
                    <p class="product-description">{{ Str::limit($product->description ?? 'No description', 60) }}</p>
                    
                    <div class="product-price">${{ number_format($product->price, 2) }}</div>
                    
                    <div class="product-stock">
                        @if($product->stock_quantity > 10)
                            <span class="stock-badge">Stock: {{ $product->stock_quantity }}</span>
                        @elseif($product->stock_quantity > 0)
                            <span class="stock-badge low">Low Stock: {{ $product->stock_quantity }}</span>
                        @else
                            <span class="stock-badge out">Out of Stock</span>
                        @endif
                    </div>

                    <button class="add-to-cart-btn add-to-cart" 
                            data-product-id="{{ $product->_id }}"
                            {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                        <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5">
        {{ $products->appends(request()->query())->links() }}
    </div>
@else
    <div class="empty-state">
        <div class="empty-state-icon">
            <i class="bi bi-inbox"></i>
        </div>
        <h4 class="empty-state-text">No products found</h4>
        <p style="color: #a0aec0;">Try adjusting your search filters</p>
    </div>
@endif

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('.add-to-cart').click(function(e) {
        e.preventDefault();
        
        var productId = $(this).data('product-id');
        var $btn = $(this);
        
        $.ajax({
            url: '{{ route("admin.sales.cart.add") }}',
            method: 'POST',
            data: {
                product_id: productId,
                quantity: 1,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Update cart count
                    $('#cart-count').text(response.cartCount);
                    
                    // Visual feedback
                    $btn.html('<i class="bi bi-check-circle"></i> Added!');
                    $btn.css('background', 'linear-gradient(135deg, #48bb78 0%, #38a169 100%)');
                    
                    setTimeout(function() {
                        $btn.html('<i class="bi bi-cart-plus"></i> Add to Cart');
                        $btn.css('background', '');
                    }, 2000);
                } else {
                    alert(response.message || 'Failed to add product to cart');
                }
            },
            error: function(xhr) {
                alert('Error adding product to cart');
                console.error(xhr);
            }
        });
    });
});
</script>
@endsection
