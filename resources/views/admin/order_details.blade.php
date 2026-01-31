@extends('admin.layout')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.sales') }}">Sales</a></li>
        <li class="breadcrumb-item active" aria-current="page">Order Details</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Order #{{ $order->_id }}</h5>
                <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'secondary') }}">{{ ucfirst($order->status) }}</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Order Information</h6>
                        <p><strong>Customer:</strong> {{ $order->user->name ?? 'N/A' }}</p>
                        <p><strong>Email:</strong> {{ $order->user->email ?? 'N/A' }}</p>
                        <p><strong>Phone:</strong> {{ $order->user->mobile ?? 'N/A' }}</p>
                        <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method ?? 'N/A') }}</p>
                        <p><strong>Shipping Address:</strong> {{ $order->shipping_address }}</p>
                        <p><strong>Order Date:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Order Items</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Size</th>
                                        <th>Qty</th>
                                        <th>Price</th>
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
                            </table>
                        </div>
                        <h5 class="text-end">Total: ${{ number_format($order->total_amount, 2) }}</h5>
                    </div>
                </div>

                @if($order->payment_method == 'transfer')
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6>Bank Transfer Information</h6>
                            @php
                                $qrContent = 'Order ID: ' . $order->id;
                                $amount = intval($order->total_amount);
                                $accountNumber = config('sepay.account_number');
                                $bankCode = config('sepay.bank_code');
                                $qrBaseUrl = config('sepay.qr_base_url');
                                $qrTemplate = config('sepay.qr_template', 'print');
                                $qrDownload = config('sepay.qr_download', '0');
                                $qrUrl = "{$qrBaseUrl}?acc={$accountNumber}&bank={$bankCode}&amount={$amount}&des=" . urlencode($qrContent) . "&template={$qrTemplate}&download={$qrDownload}";
                            @endphp
                            <img src="{{ $qrUrl }}" alt="VietQR" style="max-width: 200px;">
                            <p><strong>Transfer Content:</strong> {{ $qrContent }} - Amount: ${{ number_format($order->total_amount, 2) }}</p>
                        </div>
                    </div>
                @endif

                @if(in_array($order->status, ['pending', 'paid']))
                    <div class="row mt-3">
                        <div class="col-12 text-center">
                            <form method="POST" action="{{ route('admin.sales.order.complete', $order->_id) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success">Complete Order</button>
                            </form>
                            <form method="POST" action="{{ route('admin.sales.order.cancel', $order->_id) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-danger">Cancel Order</button>
                            </form>
                        </div>
                    </div>
                @elseif($order->status == 'completed')
                    <div class="row mt-3">
                        <div class="col-12 text-center">
                            <a href="{{ route('admin.sales.order.invoice', $order->_id) }}" class="btn btn-primary">Print Invoice</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
