@extends('admin.layout')

@section('title', 'Chi Tiết Tồn Kho')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>
                <i class="bi bi-info-circle"></i> 
                Chi Tiết Tồn Kho: {{ $stock->product->name }}
            </h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.inventory.stock') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Quay Lại
            </a>
        </div>
    </div>

    <!-- Stock Info -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="text-muted">Kho Hàng</h6>
                    <h4>{{ $stock->warehouse->name }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Tồn Kho</h6>
                    <h2>{{ $stock->quantity }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning">
                <div class="card-body">
                    <h6>Mức Tối Thiểu</h6>
                    <h2>{{ $stock->reorder_level }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <h6>Vị Trí Kệ</h6>
                    <h4>{{ $stock->location_shelf ?? 'N/A' }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction History -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">
                <i class="bi bi-clock-history"></i> Lịch Sử Giao Dịch
            </h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Loại Giao Dịch</th>
                        <th>Số Lượng</th>
                        <th>Tham Chiếu</th>
                        <th>Thực Hiện Bởi</th>
                        <th>Ngày Giờ</th>
                        <th>Ghi Chú</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>
                            <span class="badge bg-{{ $transaction->type == 'import' ? 'success' : ($transaction->type == 'export' ? 'warning' : ($transaction->type == 'transfer' ? 'info' : 'danger')) }}">
                                {{ $transaction->typeNameAttribute }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ $transaction->quantity }}</strong>
                        </td>
                        <td>{{ $transaction->reference_number }}</td>
                        <td>{{ $transaction->performed_by }}</td>
                        <td>{{ $transaction->performed_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($transaction->notes)
                            {{ $transaction->notes }}
                            @else
                            <small class="text-muted">-</small>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Không có giao dịch</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
