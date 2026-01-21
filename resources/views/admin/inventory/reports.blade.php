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
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Lọc
                    </button>
                </div>
            </form>
        </div>
    </div>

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
    @media print {
        .btn, .pagination, .form-control {
            display: none !important;
        }
    }
</style>
@endsection
