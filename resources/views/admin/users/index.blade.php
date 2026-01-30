@extends('admin.layout')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="mb-0">Quản Lý Người Dùng</h1>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Tìm theo tên, email, số điện thoại..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="role" class="form-select">
                        <option value="">Tất cả vai trò</option>
                        <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>Khách hàng</option>
                        <option value="employee" {{ request('role') === 'employee' ? 'selected' : '' }}>Nhân viên</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Quản trị viên</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Tất cả trạng thái</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Kích hoạt</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Khóa</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Tìm Kiếm</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary w-100">Xóa Bộ Lọc</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Số Điện Thoại</th>
                        <th>Vai Trò</th>
                        <th>Trạng Thái</th>
                        <th>Ngày Tạo</th>
                        <th>Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <strong>{{ $user->name }}</strong>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->mobile ?? 'N/A' }}</td>
                            <td>
                                <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : ($user->role === 'employee' ? 'bg-warning' : 'bg-info') }}">
                                    {{ $user->role === 'admin' ? 'Quản trị viên' : ($user->role === 'employee' ? 'Nhân viên' : 'Khách hàng') }}
                                </span>
                            </td>
                            <td>
                                @if ($user->is_active)
                                    <span class="badge bg-success">Kích hoạt</span>
                                @else
                                    <span class="badge bg-danger">Khóa</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.users.show', $user->_id) }}" class="btn btn-sm btn-info" title="Xem chi tiết">
                                        <i class="fas fa-eye me-1"></i> Xem
                                    </a>
                                    
                                    @if ($user->is_active)
                                        <form method="POST" action="{{ route('admin.users.lock', $user->_id) }}" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Bạn chắc chắn muốn khóa tài khoản này?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-warning" title="Khóa tài khoản">
                                                <i class="fas fa-lock me-1"></i> Khóa
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.unlock', $user->_id) }}" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Bạn chắc chắn muốn kích hoạt tài khoản này?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success" title="Kích hoạt tài khoản">
                                                <i class="fas fa-unlock me-1"></i> Mở
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Không có người dùng nào
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $users->links() }}
    </div>
</div>

<style>
.d-flex {
    display: flex;
}
.gap-2 {
    gap: 0.5rem;
}
</style>
@endsection
