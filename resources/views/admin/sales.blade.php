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
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Sales - Point of Sale</h5>
                <a href="{{ route('admin.sales.cart') }}" class="btn btn-primary float-end">
                    <i class="bi bi-cart"></i> Cart (<span id="cart-count">{{ $cartCount }}</span>)
                </a>
            </div>
            <div class="card-body">
                <!-- Search and Filter -->
                <form method="GET" class="mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ $search }}">
                        </div>
                        <div class="col-md-3">
                            <select name="category" class="form-control">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->_id }}" {{ $selectedCategory == $category->_id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-secondary">Search</button>
                        </div>
                    </div>
                </form>

                <!-- Products Grid -->
                <div class="row">
                    @foreach($products as $product)
                        <div class="col-md-3 mb-4">
                            <div class="card h-100">
                                <img src="{{ $product->images[0] ?? 'https://via.placeholder.com/300x200' }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $product->name }}</h6>
                                    <p class="card-text text-muted">{{ Str::limit($product->description, 50) }}</p>
                                    <p class="card-text"><strong>${{ number_format($product->price, 2) }}</strong></p>
                                    <p class="card-text">Stock: {{ $product->stock_quantity }}</p>
                                    <button class="btn btn-success btn-sm add-to-cart" data-product-id="{{ $product->_id }}">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                {{ $products->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('.add-to-cart').click(function() {
        var productId = $(this).data('product-id');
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
                    $('#cart-count').text(response.cartCount);
                    alert('Product added to cart!');
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr) {
                alert('Error adding product to cart');
            }
        });
    });
});
</script>
@endsection
