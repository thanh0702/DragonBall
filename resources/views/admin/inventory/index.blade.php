@extends('admin.layout')

@section('title', 'Quản lý Kho Hàng')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-4">
                <i class="bi bi-box-seam"></i> Bảng Điều Khiển Kho Hàng
            </h1>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Tổng Kho</h5>
                    <h2>{{ $warehouses }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Tổng Tồn Kho</h5>
                    <h2>{{ number_format($totalStock) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Hàng Tồn Thấp</h5>
                    <h2>{{ $lowStockCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5 class="card-title">Hết Hàng</h5>
                    <h2>{{ $outOfStockCount }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="btn-group" role="group">
                <a href="{{ route('admin.warehouses.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-building"></i> Quản lý Kho
                </a>
                <a href="{{ route('admin.inventory.stock') }}" class="btn btn-outline-primary">
                    <i class="bi bi-graph-up"></i> Tồn Kho
                </a>
                <a href="{{ route('admin.inventory.import') }}" class="btn btn-outline-success">
                    <i class="bi bi-arrow-down"></i> Nhập Kho
                </a>
                <a href="{{ route('admin.inventory.export') }}" class="btn btn-outline-warning">
                    <i class="bi bi-arrow-up"></i> Xuất Kho
                </a>
                <a href="{{ route('admin.inventory.transfer') }}" class="btn btn-outline-info">
                    <i class="bi bi-arrow-left-right"></i> Chuyển Kho
                </a>
                <a href="{{ route('admin.inventory.reports') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-file-earmark-pdf"></i> Báo Cáo
                </a>
            </div>
        </div>
    </div>

    <!-- Low Stock Products -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="bi bi-exclamation-triangle"></i> Sản Phẩm Tồn Thấp
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($lowStockProducts as $stock)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">{{ $stock->product->name }}</h6>
                                <small class="text-muted">{{ $stock->warehouse->name }}</small>
                            </div>
                            <span class="badge bg-warning">{{ $stock->quantity }} / {{ $stock->reorder_level }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center">Không có sản phẩm tồn thấp</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history"></i> Giao Dịch Gần Đây
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($recentTransactions as $transaction)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">{{ $transaction->product->name }}</h6>
                                <small class="text-muted">
                                    {{ $transaction->typeNameAttribute }} - {{ $transaction->performed_by }}
                                </small>
                            </div>
                            <span class="badge bg-primary">{{ $transaction->quantity }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center">Không có giao dịch</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
