@extends('admin.layout')

@section('breadcrumb')
<nav class="breadcrumb" aria-label="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> >
    <a href="{{ route('admin.products.index') }}">Products</a> >
    <span>Report</span>
</nav>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="font-weight: 700; font-size: 20px; color: #1a202c; margin: 0;">
        <i class="bi bi-bar-chart"></i> Báo cáo quản lý sản phẩm
    </h2>
    <button onclick="window.print()" class="btn btn-outline-primary">
        <i class="bi bi-printer"></i> In báo cáo
    </button>
</div>

<!-- Date Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="start_date" class="form-label">Từ Ngày</label>
                <input type="date" name="start_date" id="start_date" class="form-control" 
                       value="{{ $startDate->format('Y-m-d') }}">
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label">Đến Ngày</label>
                <input type="date" name="end_date" id="end_date" class="form-control" 
                       value="{{ $endDate->format('Y-m-d') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Xem báo cáo
                </button>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <a href="{{ route('admin.products.report') }}" class="btn btn-secondary w-100">
                    <i class="bi bi-arrow-clockwise"></i> Đặt lại
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Thời gian báo cáo -->
<div class="mb-3" style="background-color: #f8f9fa; padding: 12px; border-radius: 5px;">
    <small class="text-muted">
        <strong>Báo cáo từ:</strong> {{ $startDate->format('d/m/Y H:i') }} 
        <strong>đến:</strong> {{ $endDate->format('d/m/Y H:i') }}
    </small>
</div>

<!-- Thống kê tổng quan -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Tổng sản phẩm</h5>
                <h3 class="mb-0">{{ $totalProducts }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h5 class="card-title">Sắp hết hàng</h5>
                <h3 class="mb-0">{{ $lowStockProducts }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Đơn hàng thành công</h5>
                <h3 class="mb-0">{{ $successfulOrders }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h5 class="card-title">Tổng doanh thu</h5>
                <h3 class="mb-0">{{ number_format($totalRevenue, 0, ',', '.') }} VND</h3>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Sản phẩm được bán chạy -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-fire"></i> Top 10 Sản phẩm bán chạy</h5>
            </div>
            <div class="card-body">
                @if($bestSellingProducts->count() > 0)
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-end">Doanh thu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bestSellingProducts as $item)
                                <tr>
                                    <td>{{ Str::limit($item['product']->name, 25) }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-info">{{ $item['quantity'] }}</span>
                                    </td>
                                    <td class="text-end">
                                        <strong>{{ number_format($item['revenue'], 0, ',', '.') }} VND</strong>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i> Chưa có sản phẩm nào được bán.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sản phẩm sắp hết hàng -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Sản phẩm sắp hết hàng (≤10)</h5>
            </div>
            <div class="card-body">
                @if($almostOutOfStock->count() > 0)
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">Tồn kho</th>
                                <th class="text-end">Giá</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($almostOutOfStock as $product)
                                <tr>
                                    <td>{{ Str::limit($product->name, 25) }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark">{{ $product->stock_quantity }}</span>
                                    </td>
                                    <td class="text-end">{{ number_format($product->price, 0, ',', '.') }} VND</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-success mb-0">
                        <i class="bi bi-check-circle"></i> Tất cả sản phẩm đều còn hàng đủ.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Sản phẩm theo danh mục -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> Số lượng sản phẩm theo danh mục</h5>
            </div>
            <div class="card-body">
                @if($productsByCategory->count() > 0)
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Danh mục</th>
                                <th class="text-center">Số lượng</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($productsByCategory as $cat)
                                <tr>
                                    <td>{{ $cat['category'] }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">{{ $cat['count'] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i> Chưa có dữ liệu
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Giá trị tồn kho -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-currency-dollar"></i> Thông tin tồn kho</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted">Tổng giá trị tồn kho</h6>
                        <h3 class="text-success">{{ number_format($inventoryValue->total_value, 0, ',', '.') }} VND</h3>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Sản phẩm tạo trong khoảng</h6>
                        <h3 class="text-info">{{ $productsCreatedInRange }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sản phẩm đã bán theo ngày -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="bi bi-calendar-event"></i> Sản phẩm đã bán theo ngày tháng năm</h5>
    </div>
    <div class="card-body">
        @if($soldByDay->count() > 0)
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Ngày</th>
                        <th class="text-center">Số đơn hàng</th>
                        <th class="text-center">Tổng sản phẩm bán</th>
                        <th class="text-end">Tổng doanh thu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($soldByDay as $date => $data)
                        <tr>
                            <td><strong>{{ $date }}</strong></td>
                            <td class="text-center">
                                <span class="badge bg-primary">{{ $data['orders'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $data['quantity'] }}</span>
                            </td>
                            <td class="text-end">
                                <strong>{{ number_format($data['amount'], 0, ',', '.') }} VND</strong>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-info mb-0">
                <i class="bi bi-info-circle"></i> Chưa có sản phẩm nào được bán trong khoảng thời gian này.
            </div>
        @endif
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Quay lại danh sách sản phẩm
    </a>
</div>
@endsection

<style>
    @media print {
        .breadcrumb,
        .btn,
        form {
            display: none !important;
        }
        
        body {
            background: white;
        }
        
        .card {
            page-break-inside: avoid;
            border: 1px solid #ddd;
        }
        
        .table {
            font-size: 12px;
        }
        
        h2, h5, h6 {
            page-break-after: avoid;
        }
    }
</style>