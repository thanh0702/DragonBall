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

<!-- Print Header (hidden on screen) -->
<div class="print-header">
    <div class="logo-section">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
        <div class="company-info">
            <h1>SHOP THỜI TRANG</h1>
            <p>Địa chỉ: 123 Đường ABC, Quận XYZ, TP.HCM</p>
            <p>Điện thoại: (028) 1234-5678 | Email: info@shopthoitrang.com</p>
        </div>
    </div>
    <div class="report-title">BÁO CÁO QUẢN LÝ SẢN PHẨM</div>
    <div class="report-meta">
        <p><strong>Thời gian báo cáo:</strong> Từ {{ $startDate->format('d/m/Y') }} đến {{ $endDate->format('d/m/Y') }}</p>
        <p><strong>Ngày xuất báo cáo:</strong> {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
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

<!-- Print Summary (hidden on screen) -->
<div class="print-summary">
    <div class="summary-grid">
        <div class="summary-item">
            <span class="label">Tổng sản phẩm</span>
            <span class="value">{{ $totalProducts }}</span>
        </div>
        <div class="summary-item">
            <span class="label">Sắp hết hàng</span>
            <span class="value">{{ $lowStockProducts }}</span>
        </div>
        <div class="summary-item">
            <span class="label">Đơn hàng thành công</span>
            <span class="value">{{ $successfulOrders }}</span>
        </div>
        <div class="summary-item">
            <span class="label">Tổng doanh thu</span>
            <span class="value">{{ number_format($totalRevenue, 0, ',', '.') }} VND</span>
        </div>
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
    <h5 class="section-header"><i class="bi bi-fire"></i> Top 10 Sản phẩm bán chạy</h5>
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
<h5 class="section-header"><i class="bi bi-list-ul"></i> Số lượng sản phẩm theo danh mục</h5>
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
<h5 class="section-header"><i class="bi bi-calendar-event"></i> Sản phẩm đã bán theo ngày tháng năm</h5>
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

<!-- Print Footer (hidden on screen) -->
<div class="print-footer">
    <div class="footer-content">
        <div class="footer-left">
            <p><strong>SHOP THỜI TRANG</strong></p>
            <p>Địa chỉ: 123 Đường ABC, Quận XYZ, TP.HCM</p>
            <p>Điện thoại: (028) 1234-5678</p>
        </div>
        <div class="footer-right">
            <p>Ngày in: {{ now()->format('d/m/Y') }}</p>
            <p>Người in: {{ auth()->user()->name ?? 'Admin' }}</p>
        </div>
    </div>
    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-line">Người lập báo cáo</div>
        </div>
        <div class="signature-box">
            <div class="signature-line">Kế toán trưởng</div>
        </div>
        <div class="signature-box">
            <div class="signature-line">Giám đốc</div>
        </div>
    </div>
</div>

@endsection

<style>
    @media print {
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: white !important;
            font-family: 'Times New Roman', serif;
            color: #000;
            line-height: 1.4;
            font-size: 12px;
        }

        /* Hide non-print elements */
        .breadcrumb,
        .btn,
        form,
        .card-header .btn,
        a:not(.print-link),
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
        .layout-sidenav-light,
        .mb-3,
        .mt-4 {
            display: none !important;
        }

        /* Page setup */
        @page {
            size: A4;
            margin: 20mm 15mm 20mm 15mm;
        }

        /* Main container */
        .container,
        .container-fluid {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Print Header */
        .print-header {
            display: block !important;
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #000;
            page-break-after: avoid;
        }

        .print-header .logo-section {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .print-header .logo {
            width: 60px;
            height: 60px;
            margin-right: 15px;
            border-radius: 50%;
            object-fit: cover;
        }

        .print-header .company-info h1 {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
            color: #000;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .print-header .company-info p {
            margin: 5px 0;
            font-size: 11px;
            color: #666;
        }

        .print-header .report-title {
            font-size: 18px;
            font-weight: bold;
            margin: 15px 0 10px 0;
            color: #000;
            border-top: 1px solid #ccc;
            border-bottom: 1px solid #ccc;
            padding: 8px 0;
        }

        .print-header .report-meta {
            font-size: 10px;
            color: #666;
            margin-top: 10px;
        }

        /* Summary Section */
        .print-summary {
            display: block !important;
            margin: 25px 0;
            page-break-inside: avoid;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .summary-item {
            text-align: center;
            padding: 15px 10px;
            border: 1px solid #000;
            background: #f9f9f9;
        }

        .summary-item .label {
            font-size: 10px;
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
            margin-bottom: 8px;
            display: block;
        }

        .summary-item .value {
            font-size: 18px;
            font-weight: bold;
            color: #000;
            display: block;
        }

        /* Section Headers */
        .section-header {
            font-size: 14px;
            font-weight: bold;
            color: #000;
            margin: 25px 0 15px 0;
            padding-bottom: 8px;
            border-bottom: 1px solid #000;
            page-break-after: avoid;
        }

        /* Tables */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 11px;
            page-break-inside: avoid;
        }

        .table thead {
            background: #f0f0f0;
        }

        .table th {
            border: 1px solid #000;
            padding: 8px 6px;
            text-align: left;
            font-weight: bold;
            color: #000;
            background: #e0e0e0;
        }

        .table td {
            border: 1px solid #ccc;
            padding: 6px;
            color: #000;
        }

        .table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        .table tbody tr:nth-child(odd) {
            background: white;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 9px;
            border-radius: 3px;
            font-weight: bold;
            border: 1px solid #000;
            background: #fff;
            color: #000;
        }

        /* Text alignment */
        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: right;
        }

        /* Alerts */
        .alert {
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            background: #f9f9f9;
            font-size: 10px;
            color: #333;
        }

        .alert-info {
            border-left: 4px solid #17a2b8;
        }

        .alert-success {
            border-left: 4px solid #28a745;
        }

        /* Cards */
        .card {
            border: 1px solid #ccc;
            margin-bottom: 20px;
            page-break-inside: avoid;
        }

        .card-body {
            padding: 15px;
        }

        /* Row layout for print */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }

        .col-md-6 {
            flex: 0 0 50%;
            max-width: 50%;
            padding: 0 10px;
            box-sizing: border-box;
        }

        .col-md-3 {
            flex: 0 0 25%;
            max-width: 25%;
            padding: 0 5px;
            box-sizing: border-box;
        }

        /* Page breaks */
        .page-break {
            page-break-before: always;
        }

        .no-break {
            page-break-inside: avoid;
        }

        /* Print Footer */
        .print-footer {
            display: block !important;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #000;
            text-align: center;
            font-size: 10px;
            color: #666;
            page-break-inside: avoid;
        }

        .print-footer .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .footer-left,
        .footer-right {
            flex: 1;
        }

        .footer-left {
            text-align: left;
        }

        .footer-right {
            text-align: right;
        }

        .signature-section {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }

        .signature-box {
            flex: 1;
            text-align: center;
            margin: 0 20px;
        }

        .signature-line {
            border-top: 1px solid #000;
            width: 150px;
            margin: 40px auto 5px auto;
            padding-top: 5px;
            font-size: 9px;
            color: #666;
        }
    }

    /* Screen styles - hide print elements */
    .print-header,
    .print-summary,
    .print-footer {
        display: none;
    }
</style>
