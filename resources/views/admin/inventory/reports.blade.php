@extends('admin.layout')

@section('title', 'Báo Cáo Kho Hàng')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="bi bi-file-earmark-pdf"></i> Báo Cáo Kho Hàng</h1>
        </div>
    </div>

    <!-- Date Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-2">
                    <label for="start_date" class="form-label">Từ Ngày</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" 
                           value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-2">
                    <label for="end_date" class="form-label">Đến Ngày</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" 
                           value="{{ $endDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-8">
                    <label>&nbsp;</label>
                    <div class="btn-group w-100" role="group">
                        <button type="button" class="btn btn-outline-secondary" onclick="setDateRange(7)">
                            7 Ngày
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="setDateRange(30)">
                            30 Ngày
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="setDateRange(90)">
                            90 Ngày
                        </button>
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search"></i> Lọc
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function setDateRange(days) {
            const endDate = new Date();
            const startDate = new Date(endDate);
            startDate.setDate(startDate.getDate() - days);

            document.getElementById('start_date').value = formatDate(startDate);
            document.getElementById('end_date').value = formatDate(endDate);
        }

        function formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        // Mặc định: lọc 7 ngày gần nhất khi load trang lần đầu
        if (!new URLSearchParams(window.location.search).has('start_date')) {
            setDateRange(7);
        }
    </script>

    <!-- Summary Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Tổng Nhập Kho</h6>
                    <h2>{{ number_format($summary['total_import']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h6 class="card-title">Tổng Xuất Kho</h6>
                    <h2>{{ number_format($summary['total_export']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Tổng Chuyển Kho</h6>
                    <h2>{{ number_format($summary['total_transfer']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6 class="card-title">Tổng Hư Hỏng</h6>
                    <h2>{{ number_format($summary['total_damage']) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Chi Tiết Giao Dịch</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Ngày Giờ</th>
                        <th>Loại Giao Dịch</th>
                        <th>Sản Phẩm</th>
                        <th>Kho Hàng</th>
                        <th>Số Lượng</th>
                        <th>Tham Chiếu</th>
                        <th>Thực Hiện Bởi</th>
                        <th>Ghi Chú</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->performed_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge bg-{{ $transaction->type == 'import' ? 'success' : ($transaction->type == 'export' ? 'warning' : ($transaction->type == 'transfer' ? 'info' : 'danger')) }}">
                                {{ $transaction->typeNameAttribute }}
                            </span>
                        </td>
                        <td><strong>{{ $transaction->product->name }}</strong></td>
                        <td>{{ $transaction->warehouse->name }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $transaction->quantity }}</span>
                        </td>
                        <td>{{ $transaction->reference_number }}</td>
                        <td>{{ $transaction->performed_by }}</td>
                        <td>
                            @if($transaction->notes)
                            <small>{{ Str::limit($transaction->notes, 30) }}</small>
                            @else
                            <small class="text-muted">-</small>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Không có giao dịch trong khoảng thời gian này</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $transactions->links() }}
    </div>

    <!-- Export Options -->
    <div class="mt-4">
        <button class="btn btn-outline-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> In Báo Cáo
        </button>
    </div>
</div>

<style>
    /* Bản in */
    @media print {
        /* Ẩn các phần không cần in */
        body {
            background: white !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .sidebar, header, .pagination, .btn, form, input {
            display: none !important;
        }

        .content {
            margin-left: 0 !important;
            padding: 0 !important;
        }

        .container-fluid {
            max-width: 100% !important;
            padding: 20mm !important;
        }

        /* Chỉnh print */
        @page {
            size: A4;
            margin: 10mm;
        }

        /* Tiêu đề báo cáo */
        .print-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        .print-header h1 {
            margin: 0 0 5px 0;
            font-size: 28px;
            color: #000;
        }

        .print-header p {
            margin: 5px 0;
            font-size: 12px;
            color: #666;
        }

        .report-period {
            text-align: right;
            font-size: 12px;
            margin-bottom: 20px;
            font-style: italic;
        }

        /* Thống kê */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
            page-break-inside: avoid;
        }

        .summary-box {
            border: 1px solid #333;
            padding: 15px;
            text-align: center;
        }

        .summary-box h6 {
            margin: 0 0 10px 0;
            font-size: 11px;
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
        }

        .summary-box h3 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
            color: #000;
        }

        /* Bảng */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 11px;
        }

        table thead {
            background-color: #f5f5f5;
        }

        table th {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            color: #000;
        }

        table td {
            border: 1px solid #ddd;
            padding: 8px;
            color: #000;
        }

        table tbody tr:nth-child(even) {
            background-color: #fafafa;
        }

        table tbody tr:nth-child(odd) {
            background-color: #fff;
        }

        /* Badge in không màu */
        .badge {
            border: 1px solid #000 !important;
            background-color: #f5f5f5 !important;
            color: #000 !important;
            padding: 3px 6px;
            font-size: 10px;
        }

        /* Footer */
        .print-footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #333;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 11px;
        }

        .footer-left {
            flex: 1;
            text-align: left;
        }

        .footer-right {
            flex: 1;
            text-align: right;
        }

        .signature-line {
            margin-top: 30px;
            height: 40px;
            border-top: 1px solid #000;
            text-align: center;
            font-size: 11px;
            color: #666;
            padding-top: 5px;
        }

        /* Không in các link */
        a {
            text-decoration: none !important;
            color: #000 !important;
        }

        /* Tránh cắt giữa bảng */
        .card, .table-responsive {
            page-break-inside: avoid;
        }
    }

    /* CSS cho màn hình */
    .print-header {
        display: none;
    }

    .print-footer {
        display: none;
    }

    .report-period {
        display: none;
    }
</style>

<!-- In được ẩn - Chỉ hiện khi in -->
<div class="d-none">
    <div class="print-header">
        <h1>📋 BÁOCHOCÁO KHO HÀNG</h1>
        <p>Shop Thời Trang Online</p>
    </div>
    <div class="report-period">
        <p>Từ ngày: <strong>{{ $startDate->format('d/m/Y') }}</strong> đến <strong>{{ $endDate->format('d/m/Y') }}</strong></p>
        <p>Ngày in: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="summary-grid">
        <div class="summary-box">
            <h6>Tổng Nhập Kho</h6>
            <h3>{{ number_format($summary['total_import']) }}</h3>
        </div>
        <div class="summary-box">
            <h6>Tổng Xuất Kho</h6>
            <h3>{{ number_format($summary['total_export']) }}</h3>
        </div>
        <div class="summary-box">
            <h6>Tổng Chuyển Kho</h6>
            <h3>{{ number_format($summary['total_transfer']) }}</h3>
        </div>
        <div class="summary-box">
            <h6>Tổng Hư Hỏng</h6>
            <h3>{{ number_format($summary['total_damage']) }}</h3>
        </div>
    </div>

    <div style="page-break-after: always;"></div>
</div>

@endsection
