@extends('admin.layout')

@section('title', 'Quản lý Tồn Kho')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="bi bi-graph-up"></i> Quản lý Tồn Kho</h1>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Kho Hàng</label>
                    <select name="warehouse_id" class="form-select">
                        <option value="">-- Tất cả --</option>
                        @foreach($warehouses as $warehouse)
                        <option value="{{ $warehouse->_id }}" {{ request('warehouse_id') == $warehouse->_id ? 'selected' : '' }}>
                            {{ $warehouse->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sản Phẩm</label>
                    <select name="product_id" class="form-select">
                        <option value="">-- Tất cả --</option>
                        @foreach($products as $product)
                        <option value="{{ $product->_id }}" {{ request('product_id') == $product->_id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Trạng Thái</label>
                    <select name="status" class="form-select">
                        <option value="">-- Tất cả --</option>
                        <option value="low" {{ request('status') == 'low' ? 'selected' : '' }}>Tồn Thấp</option>
                        <option value="out" {{ request('status') == 'out' ? 'selected' : '' }}>Hết Hàng</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Lọc
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Sản Phẩm</th>
                        <th>Kho Hàng</th>
                        <th>Tồn Kho</th>
                        <th>Mức Tối Thiểu</th>
                        <th>Vị Trí</th>
                        <th>Trạng Thái</th>
                        <th>Cập Nhật</th>
                        <th>Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stocks as $stock)
                    <tr>
                        <td><strong>{{ $stock->product->name }}</strong></td>
                        <td>{{ $stock->warehouse->name }}</td>
                        <td>
                            <span class="badge bg-info">{{ $stock->quantity }}</span>
                        </td>
                        <td>{{ $stock->reorder_level }}</td>
                        <td>{{ $stock->location_shelf ?? 'N/A' }}</td>
                        <td>
                            @if($stock->isOutOfStock())
                            <span class="badge bg-danger">Hết Hàng</span>
                            @elseif($stock->isLowStock())
                            <span class="badge bg-warning">Tồn Thấp</span>
                            @else
                            <span class="badge bg-success">Bình Thường</span>
                            @endif
                        </td>
                        <td>
                            @if($stock->last_counted_at)
                            {{ $stock->last_counted_at->format('d/m/Y H:i') }}
                            @else
                            <small class="text-muted">-</small>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.inventory.stock.detail', $stock) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i> Chi Tiết
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Không có dữ liệu tồn kho</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $stocks->links() }}
    </div>
</div>
@endsection
