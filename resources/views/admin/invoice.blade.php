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
<div class="invoice-container">
    <div class="invoice-header">
        <div class="row">
            <div class="col-6">
                <img src="{{ asset('images/logo.png') }}" alt="ShopFashion Logo" class="invoice-logo">
                <h2 class="invoice-title">ShopFashion</h2>
                <p class="invoice-address">123 Fashion Street<br>City, State 12345<br>Phone: (123) 456-7890</p>
            </div>
            <div class="col-6 text-end">
                <h1 class="invoice-number">INVOICE</h1>
                <p><strong>Invoice #:</strong> {{ $order->_id }}</p>
                <p><strong>Date:</strong> {{ $order->created_at->format('d/m/Y') }}</p>
                <p><strong>Status:</strong> <span class="badge bg-{{ $order->status == 'completed' ? 'success' : 'warning' }}">{{ ucfirst($order->status) }}</span></p>
            </div>
        </div>
    </div>

    <div class="invoice-body">
        <div class="row">
            <div class="col-md-6">
                <div class="invoice-section">
                    <h5>Bill To:</h5>
                    <p><strong>{{ $order->user->name ?? 'N/A' }}</strong></p>
                    <p>{{ $order->user->email ?? 'N/A' }}</p>
                    <p>{{ $order->user->mobile ?? 'N/A' }}</p>
                    <p>{{ $order->shipping_address }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="invoice-section">
                    <h5>Payment Information:</h5>
                    <p><strong>Method:</strong> {{ ucfirst($order->payment_method ?? 'N/A') }}</p>
                    <p><strong>Total Amount:</strong> ${{ number_format($order->total_amount, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="invoice-items">
            <h5>Order Items</h5>
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Product</th>
                        <th>Size</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->product->name ?? 'N/A' }}</td>
                            <td>{{ $item->size ?? 'N/A' }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">${{ number_format($item->price, 2) }}</td>
                            <td class="text-end">${{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end"><strong>Total:</strong></td>
                        <td class="text-end"><strong>${{ number_format($order->total_amount, 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="invoice-footer">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="thank-you">Thank you for your business!</p>
                    <p>Please keep this invoice for your records.</p>
                    <button onclick="window.print()" class="btn btn-primary mt-3">Print Invoice</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
.invoice-container {
    max-width: 800px;
    margin: 0 auto;
    background: white;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.invoice-header {
    background: #f8f9fa;
    padding: 30px;
    border-bottom: 2px solid #007bff;
}

.invoice-logo {
    max-width: 100px;
    height: auto;
    margin-bottom: 10px;
}

.invoice-title {
    font-size: 24px;
    font-weight: bold;
    color: #007bff;
    margin-bottom: 5px;
}

.invoice-address {
    font-size: 14px;
    color: #666;
    margin: 0;
}

.invoice-number {
    font-size: 36px;
    font-weight: bold;
    color: #007bff;
    margin-bottom: 10px;
}

.invoice-body {
    padding: 30px;
}

.invoice-section {
    margin-bottom: 20px;
}

.invoice-section h5 {
    color: #007bff;
    border-bottom: 1px solid #eee;
    padding-bottom: 5px;
}

.invoice-items h5 {
    color: #007bff;
    margin-bottom: 15px;
}

.table th {
    background-color: #007bff;
    color: white;
    border: none;
}

.table td {
    border: 1px solid #dee2e6;
}

.invoice-footer {
    background: #f8f9fa;
    padding: 20px;
    border-top: 1px solid #dee2e6;
    margin-top: 30px;
}

.thank-you {
    font-size: 18px;
    font-weight: bold;
    color: #007bff;
    margin-bottom: 5px;
}

@media print {
    body * {
        visibility: hidden;
    }
    .invoice-container, .invoice-container * {
        visibility: visible;
    }
    .invoice-container {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-shadow: none;
        border: none;
    }
    .btn {
        display: none !important;
    }
    .breadcrumb {
        display: none !important;
    }
}
</style>
