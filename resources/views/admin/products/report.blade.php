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

<!-- Print Header (chỉ hiển thị khi in) -->
<div class="print-header" style="display: none;">
    <h1>SHOP THỜI TRANG</h1>
    <p>Báo Cáo Quản Lý Sản Phẩm</p>
    <p style="font-size: 11px; margin-top: 8px;">
        Từ ngày: <strong>{{ $startDate->format('d/m/Y') }}</strong> đến <strong>{{ $endDate->format('d/m/Y') }}</strong>
    </p>
    <p style="font-size: 11px;">Ngày in: {{ now()->format('d/m/Y H:i') }}</p>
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
<div class="print-meta" style="display: none;">
    <div class="print-meta-item">
        <label>Tổng sản phẩm</label>
        <span class="value">{{ $totalProducts }}</span>
    </div>
    <div class="print-meta-item">
        <label>Sắp hết hàng</label>
        <span class="value">{{ $lowStockProducts }}</span>
    </div>
    <div class="print-meta-item">
        <label>Đơn hàng thành công</label>
        <span class="value">{{ $successfulOrders }}</span>
    </div>
    <div class="print-meta-item">
        <label>Tổng doanh thu</label>
        <span class="value">{{ number_format($totalRevenue / 1000000, 1) }}M VND</span>
    </div>
</div>

<!-- Thống kê tổng quan (web) -->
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

<!-- Print Footer -->
<div class="print-footer" style="display: none;">
    <p><strong>SHOP THỜI TRANG</strong></p>
    <p>Báo cáo được in vào lúc: {{ now()->format('d/m/Y H:i:s') }}</p>
    <p style="margin-top: 10px; font-size: 10px; color: #999;">--- Kết thúc báo cáo ---</p>
</div>

@endsection

<style>
    @media print {
        * {
            margin: 0;
            padding: 0;
        }

        body {
            background: white;
            font-family: 'Arial', sans-serif;
            color: #333;
            line-height: 1.5;
        }

        .breadcrumb,
        .btn,
        form,
        .card-header .btn,
        a {
            display: none !important;
        }

        /* Print Header */
        .print-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #333;
        }

        .print-header h1 {
            font-size: 24px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .print-header p {
            font-size: 12px;
            margin: 3px 0;
            color: #666;
        }

        .print-meta {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 25px;
            page-break-inside: avoid;
        }

        .print-meta-item {
            text-align: center;
            padding: 12px;
            border: 1px solid #ddd;
            background: #f9f9f9;
        }

        .print-meta-item label {
            display: block;
            font-size: 11px;
            color: #666;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .print-meta-item .value {
            display: block;
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        h2 {
            display: none;
        }

        h5 {
            font-size: 14px;
            margin-top: 15px;
            margin-bottom: 10px;
            page-break-after: avoid;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }

        .card {
            page-break-inside: avoid;
            border: 1px solid #ddd;
            margin-bottom: 20px;
            page-break-after: auto;
        }

        .card-header {
            background: #f8f9fa !important;
            border-bottom: 2px solid #ddd;
            padding: 10px;
        }

        .card-body {
            padding: 10px;
        }

        .table {
            font-size: 11px;
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .table thead {
            background: #e9ecef;
            border-bottom: 2px solid #333;
        }

        .table th {
            padding: 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #ddd;
        }

        .table td {
            padding: 6px 8px;
            border: 1px solid #ddd;
        }

        .table tbody tr:nth-child(odd) {
            background: #f9f9f9;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 10px;
            border-radius: 3px;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: right;
        }

        .text-muted {
            color: #666;
        }

        .alert {
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }

        .alert-info {
            background: #e7f3ff;
            border-color: #b3d9ff;
        }

        .alert-success {
            background: #dff0d8;
            border-color: #c6e9b5;
        }

        .row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .row.mb-4 {
            margin-bottom: 25px;
        }

        .col-md-6 {
            page-break-inside: avoid;
        }

        /* Print Footer */
        .print-footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #333;
            text-align: center;
            font-size: 11px;
            color: #666;
        }

        /* Report Information */
        .report-info {
            background: #f0f0f0;
            padding: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
            font-size: 12px;
        }

        /* Page Break */
        .page-break {
            page-break-after: always;
        }

        /* Prevent elements from breaking */
        .card,
        table,
        h5 {
            page-break-inside: avoid;
        }

        /* Print spacing */
        .mb-4 {
            margin-bottom: 20px;
        }

        .mb-3 {
            margin-bottom: 15px;
        }

        /* Hide navbar, breadcrumb when printing */
        nav,
        .breadcrumb,
        .d-flex.justify-content-between {
            display: none;
        }

        /* Adjust container for printing */
        .container-fluid,
        body {
            max-width: 100%;
            margin: 0;
            padding: 20px;
        }
    }

    @page {
        size: A4;
        margin: 15mm;
        @bottom-center {
            content: "Trang " counter(page) " / " counter(pages);
        }
    }
</style>