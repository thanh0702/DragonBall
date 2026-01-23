@extends('admin.layout')

@section('breadcrumb')
<nav class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
    <span>Employees</span>
</nav>
@endsection

@section('content')
<h1>Quản lý nhân viên</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row mb-3">
    <div class="col-md-8">
        <form method="GET" action="{{ route('admin.employees.index') }}" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Tìm kiếm nhân viên theo tên, email hoặc sĐT..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-secondary">
                <i class="bi bi-search"></i> Tìm kiếm
            </button>
            @if(request('search'))
                <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Xóa
                </a>
            @endif
        </form>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">Thêm nhân viên mới</a>
    </div>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Role</th>
            <th>Ghi chú ca làm</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($employees as $employee)
            <tr>
                <td>{{ $employee->name }}</td>
                <td>{{ $employee->email }}</td>
                <td>{{ $employee->mobile }}</td>
                <td>
                    <span class="badge bg-{{ $employee->role === 'admin' ? 'primary' : 'secondary' }}">
                        {{ ucfirst($employee->role) }}
                    </span>
                </td>
                <td>
                    @if($employee->shift_notes)
                        <small class="text-muted">{{ Str::limit($employee->shift_notes, 40) }}</small>
                    @else
                        <small class="text-muted text-secondary">-</small>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil"></i> Sửa
                    </a>
                    <form action="{{ route('admin.employees.destroy', $employee) }}"
                          method="POST" class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this employee?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No employees found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
