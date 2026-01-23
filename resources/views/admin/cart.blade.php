@extends('admin.layout')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.sales') }}">Sales</a></li>
        <li class="breadcrumb-item active" aria-current="page">Cart</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Shopping Cart ({{ $cart->items->sum('quantity') }} items)</h5>
                <a href="{{ route('admin.sales') }}" class="btn btn-secondary">Continue Shopping</a>
            </div>
            <div class="card-body">
                @if($cart->items->isEmpty())
                    <p>Your cart is empty.</p>
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Size</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart->items as $item)
                                    <tr>
                                        <td>{{ $item->product->name ?? 'N/A' }}</td>
                                        <td>{{ $item->size ?? 'N/A' }}</td>
                                        <td>
                                            <input type="number" class="form-control quantity-input" data-cart-item-id="{{ $item->_id }}" value="{{ $item->quantity }}" min="1">
                                        </td>
                                        <td>${{ number_format($item->product->price ?? 0, 2) }}</td>
                                        <td>${{ number_format(($item->product->price ?? 0) * $item->quantity, 2) }}</td>
                                        <td>
                                            <button class="btn btn-danger btn-sm delete-item" data-cart-item-id="{{ $item->_id }}">Remove</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <h5>Total: ${{ number_format($cart->items->sum(function($item) { return ($item->product->price ?? 0) * $item->quantity; }), 2) }}</h5>
                        </div>
                        <div class="col-md-6 text-end">
                            <form method="POST" action="{{ route('admin.sales.payment.process') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="payment_method" class="form-label">Payment Method</label>
                                    <select name="payment_method" class="form-control" required>
                                        <option value="cash">Cash</option>
                                        <option value="transfer">Bank Transfer</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-success">Process Payment</button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('.quantity-input').change(function() {
        var cartItemId = $(this).data('cart-item-id');
        var quantity = $(this).val();
        $.ajax({
            url: '{{ route("admin.sales.cart.update") }}',
            method: 'POST',
            data: {
                cart_item_id: cartItemId,
                quantity: quantity,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr) {
                alert('Error updating cart item');
            }
        });
    });

    $('.delete-item').click(function() {
        var cartItemId = $(this).data('cart-item-id');
        $.ajax({
            url: '{{ route("admin.sales.cart.delete") }}',
            method: 'POST',
            data: {
                cart_item_id: cartItemId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr) {
                alert('Error deleting cart item');
            }
        });
    });
});
</script>
@endsection
