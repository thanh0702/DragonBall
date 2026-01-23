@extends('admin.layout')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.sales') }}">Sales</a></li>
        <li class="breadcrumb-item active" aria-current="page">Invoice</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Invoice #{{ $order->_id }}</h5>
                <button onclick="window.print()" class="btn btn-primary float-end">Print Invoice</button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Shop Information</h6>
                        <p><strong>ShopFashion</strong></p>
                        <p>123 Fashion Street</p>
                        <p>City, State 12345</p>
                        <p>Phone: (123) 456-7890</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h6>Invoice Details</h6>
                        <p><strong>Invoice #:</strong> {{ $order->_id }}</p>
                        <p><strong>Date:</strong> {{ $order->created_at->format('d/m/Y') }}</p>
                        <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <h6>Customer Information</h6>
                        <p><strong>Name:</strong> {{ $order->user->name ?? 'N/A' }}</p>
                        <p><strong>Email:</strong> {{ $order->user->email ?? 'N/A' }}</p>
                        <p><strong>Phone:</strong> {{ $order->user->mobile ?? 'N/A' }}</p>
                        <p><strong>Address:</strong> {{ $order->shipping_address }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Payment Information</h6>
                        <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method ?? 'N/A') }}</p>
                        <p><strong>Total Amount:</strong> ${{ number_format($order->total_amount, 2) }}</p>
                    </div>
                </div>

                <hr>

                <h6>Order Items</h6>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Size</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td>{{ $item->product->name ?? 'N/A' }}</td>
                                    <td>{{ $item->size ?? 'N/A' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end"><strong>Total:</strong></td>
                                <td><strong>${{ number_format($order->total_amount, 2) }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <hr>

                <div class="row">
                    <div class="col-12 text-center">
                        <p>Thank you for your business!</p>
                        <p>Please keep this invoice for your records.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
@media print {
    .card-header .btn {
        display: none;
    }
    .breadcrumb {
        display: none;
    }
}
</style>
