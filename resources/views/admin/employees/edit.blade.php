@extends('admin.layout')

@section('breadcrumb')
<nav class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
    <a href="{{ route('admin.employees.index') }}">Employees</a> /
    <span>Edit Employee</span>
</nav>
@endsection

@section('content')
<h1>Sửa thông tin nhân viên</h1>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.employees.update', $employee) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name', $employee->name) }}">
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required value="{{ old('email', $employee->email) }}">
    </div>

    <div class="mb-3">
        <label for="mobile" class="form-label">Mobile</label>
        <input type="text" name="mobile" class="form-control" required value="{{ old('mobile', $employee->mobile) }}">
    </div>

    <div class="mb-3">
        <label for="role" class="form-label">Role</label>
        <select name="role" class="form-control" required>
            <option value="employee" {{ old('role', $employee->role) == 'employee' ? 'selected' : '' }}>Employee</option>
            <option value="admin" {{ old('role', $employee->role) == 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="shift_notes" class="form-label">Ghi chú ca làm</label>
        <textarea name="shift_notes" id="shift_notes" class="form-control" rows="4" placeholder="Nhập ghi chú ca làm, thời gian làm việc, hoặc các lưu ý khác...">{{ old('shift_notes', $employee->shift_notes) }}</textarea>
        <small class="form-text text-muted">Ví dụ: Thứ 2-6, 8h-17h, Hỗ trợ khu vực North...</small>
    </div>

    <div class="mb-3">
        <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Hủy</a>
        <button type="submit" class="btn btn-primary">Cập nhật nhân viên</button>
    </div>
</form>
@endsection
