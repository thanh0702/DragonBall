@extends('admin.layout')

@section('title', 'Quản lý Kho')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="bi bi-building"></i> Quản lý Kho Hàng</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.warehouses.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Thêm Kho Mới
            </a>
        </div>
    </div>

    @if($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($message = Session::get('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Tên Kho</th>
                        <th>Mã Kho</th>
                        <th>Địa Điểm</th>
                        <th>Quản Lý</th>
                        <th>Tồn Kho</th>
                        <th>Dung Tích</th>
                        <th>Trạng Thái</th>
                        <th>Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($warehouses as $warehouse)
                    <tr>
                        <td><strong>{{ $warehouse->name }}</strong></td>
                        <td>{{ $warehouse->code }}</td>
                        <td>{{ $warehouse->location }}</td>
                        <td>{{ $warehouse->manager_name }}</td>
                        <td>
                            <span class="badge bg-info">{{ $warehouse->stocks->sum('quantity') }}</span>
                        </td>
                        <td>{{ number_format($warehouse->capacity) }}</td>
                        <td>
                            @if($warehouse->status)
                            <span class="badge bg-success">Hoạt động</span>
                            @else
                            <span class="badge bg-secondary">Không hoạt động</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.warehouses.edit', $warehouse) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i> Sửa
                            </a>
                            <form action="{{ route('admin.warehouses.destroy', $warehouse) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn chắc chắn?')">
                                    <i class="bi bi-trash"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Chưa có kho hàng nào</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $warehouses->links() }}
    </div>
</div>
@endsection
