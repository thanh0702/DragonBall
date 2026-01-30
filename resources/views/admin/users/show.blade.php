@extends('admin.layout')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="mb-0">Chi Tiết Người Dùng</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Quay Lại</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5 class="text-muted mb-2">Tên</h5>
                            <p class="mb-0"><strong>{{ $user->name }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted mb-2">Email</h5>
                            <p class="mb-0"><strong>{{ $user->email }}</strong></p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5 class="text-muted mb-2">Số Điện Thoại</h5>
                            <p class="mb-0"><strong>{{ $user->mobile ?? 'Chưa cập nhật' }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted mb-2">Vai Trò</h5>
                            <p class="mb-0">
                                <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : ($user->role === 'employee' ? 'bg-warning' : 'bg-info') }}">
                                    {{ $user->role === 'admin' ? 'Quản trị viên' : ($user->role === 'employee' ? 'Nhân viên' : 'Khách hàng') }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5 class="text-muted mb-2">Trạng Thái</h5>
                            <p class="mb-0">
                                @if ($user->is_active)
                                    <span class="badge bg-success">Kích hoạt</span>
                                @else
                                    <span class="badge bg-danger">Khóa</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted mb-2">Ngày Tạo</h5>
                            <p class="mb-0"><strong>{{ $user->created_at->format('d/m/Y H:i') }}</strong></p>
                        </div>
                    </div>

                    @if ($user->shift_notes)
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <h5 class="text-muted mb-2">Ghi Chú Ca Làm Việc</h5>
                                <p class="mb-0"><strong>{{ $user->shift_notes }}</strong></p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Hành Động</h5>
                </div>
                <div class="card-body">
                    @if ($user->is_active)
                        <form method="POST" action="{{ route('admin.users.lock', $user->_id) }}" 
                              onsubmit="return confirm('Bạn chắc chắn muốn khóa tài khoản này? Người dùng sẽ không thể đăng nhập.');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-lock me-2"></i>Khóa Tài Khoản
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.users.unlock', $user->_id) }}" 
                              onsubmit="return confirm('Bạn chắc chắn muốn kích hoạt tài khoản này?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-unlock me-2"></i>Kích Hoạt Tài Khoản
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        @if ($user->role === 'user')
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Đơn Hàng</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">
                            Tổng số đơn hàng: <strong>{{ $user->orders()->count() }}</strong>
                        </p>
                        <p class="text-muted mb-0">
                            Tổng giá trị: <strong>{{ number_format($user->orders()->sum('total'), 0, ',', '.') }} đ</strong>
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Địa Chỉ</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">
                            Tổng số địa chỉ: <strong>{{ $user->addresses()->count() }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
.card {
    border: 1px solid #ddd;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.card-header {
    border-bottom: 1px solid #ddd;
}
</style>
@endsection
