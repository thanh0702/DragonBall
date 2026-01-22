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
            font-family: 'Segoe UI', 'Arial', sans-serif;
            color: #333;
            line-height: 1.6;
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .breadcrumb,
        .btn,
        form,
        .card-header .btn,
        a,
        nav,
        .sidebar,
        aside,
        [class*="sidebar"],
        [class*="menu"],
        .navbar,
        .header,
        .footer,
        .d-flex.justify-content-between,
        .layout-sidenav,
        .layout-sidenav-light {
            display: none !important;
        }

        /* Professional Print Header */
        .print-header {
            text-align: center;
            margin-bottom: 25px;
            padding: 20px 0;
            border-bottom: 3px solid #2c3e50;
            page-break-after: avoid;
        }

        .print-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .print-header p {
            font-size: 13px;
            color: #666;
            margin: 4px 0;
            font-weight: 500;
        }

        /* Enhanced Meta Items */
        .print-meta {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin: 25px 0;
            page-break-inside: avoid;
        }

        .print-meta-item {
            text-align: center;
            padding: 15px 12px;
            border: 2px solid #e0e0e0;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }

        .print-meta-item label {
            display: block;
            font-size: 11px;
            color: #888;
            margin-bottom: 8px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .print-meta-item .value {
            display: block;
            font-size: 20px;
            font-weight: 700;
            color: #2c3e50;
        }

        h2 {
            display: none !important;
        }

        h5 {
            font-size: 15px;
            font-weight: 700;
            margin-top: 20px;
            margin-bottom: 12px;
            page-break-after: avoid;
            border-bottom: 2px solid #3498db;
            padding-bottom: 8px;
            color: #2c3e50;
            letter-spacing: 0.3px;
        }

        .card {
            page-break-inside: avoid;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            margin-bottom: 20px;
            break-inside: avoid;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%) !important;
            border-bottom: 2px solid #dee2e6;
            padding: 12px;
        }

        .card-body {
            padding: 12px;
        }

        .table {
            font-size: 11px;
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .table thead {
            background: #34495e;
            color: white;
            border-bottom: 2px solid #2c3e50;
        }

        .table th {
            padding: 10px 8px;
            text-align: left;
            font-weight: 700;
            border: 1px solid #bdc3c7;
        }

        .table td {
            padding: 8px;
            border: 1px solid #e0e0e0;
        }

        .table tbody tr:nth-child(odd) {
            background: #f8f9fa;
        }

        .table tbody tr:nth-child(even) {
            background: white;
        }

        .badge {
            display: inline-block;
            padding: 4px 9px;
            font-size: 10px;
            border-radius: 3px;
            font-weight: 700;
            border: 1px solid #bdc3c7;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: right;
        }

        .text-muted {
            color: #7f8c8d;
        }

        .alert {
            padding: 12px;
            margin-bottom: 15px;
            border-left: 4px solid #3498db;
            background: #ecf0f1;
            border-radius: 3px;
            font-size: 11px;
        }

        .alert-info {
            border-left-color: #3498db;
            background: #d6eaf8;
        }

        .alert-success {
            border-left-color: #27ae60;
            background: #d5f4e6;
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
            break-inside: avoid;
        }

        /* Professional Print Footer */
        .print-footer {
            margin-top: 35px;
            padding-top: 15px;
            border-top: 3px solid #2c3e50;
            text-align: center;
            font-size: 11px;
            color: #7f8c8d;
            page-break-inside: avoid;
        }

        .mb-4 {
            margin-bottom: 25px;
        }

        .mb-3 {
            margin-bottom: 15px;
        }

        .container,
        .container-fluid {
            width: 100%;
            max-width: 100%;
            margin: 0 !important;
            padding: 0 !important;
            box-sizing: border-box;
        }

        main,
        [role="main"],
        .main-content {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .layout-content,
        .layout-page,
        [class*="wrapper"],
        [class*="container"] {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
        }

        /* Content area */
        @page {
            size: A4;
            margin: 0;
        }

        html,
        body {
            width: 100%;
            margin: 0;
            padding: 0;
            overflow: visible;
        }

        /* Print area wrapper */
        .container-print {
            width: 100%;
            margin: 0;
            padding: 20mm;
            box-sizing: border-box;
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
    }

    @page {
        size: A4;
        margin: 15mm;
        @bottom-center {
            content: "Trang " counter(page) " / " counter(pages);
        }
    }
</style>