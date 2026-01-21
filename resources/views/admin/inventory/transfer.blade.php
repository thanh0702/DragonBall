@extends('admin.layout')

@section('title', 'Chuyển Kho')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="bi bi-arrow-left-right"></i> Chuyển Kho</h1>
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

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Chuyển Hàng Giữa Các Kho</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.inventory.transfer.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="from_warehouse_id" class="form-label">Kho Nguồn *</label>
                            <select name="from_warehouse_id" id="from_warehouse_id" class="form-select @error('from_warehouse_id') is-invalid @enderror" required>
                                <option value="">-- Chọn Kho Nguồn --</option>
                                @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->_id }}" {{ old('from_warehouse_id') == $warehouse->_id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('from_warehouse_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="to_warehouse_id" class="form-label">Kho Đích *</label>
                            <select name="to_warehouse_id" id="to_warehouse_id" class="form-select @error('to_warehouse_id') is-invalid @enderror" required>
                                <option value="">-- Chọn Kho Đích --</option>
                                @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->_id }}" {{ old('to_warehouse_id') == $warehouse->_id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('to_warehouse_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="product_id" class="form-label">Sản Phẩm *</label>
                            <select name="product_id" id="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                                <option value="">-- Chọn Sản Phẩm --</option>
                                @foreach($products as $product)
                                <option value="{{ $product->_id }}" {{ old('product_id') == $product->_id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('product_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Số Lượng *</label>
                            <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                                   value="{{ old('quantity') }}" min="1" required>
                            @error('quantity') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Ghi Chú</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Lý do chuyển kho...">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-info w-100 text-white">
                            <i class="bi bi-check-circle"></i> Ghi Nhận Chuyển Kho
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Hướng Dẫn</h5>
                </div>
                <div class="card-body">
                    <h6>Quy Trình Chuyển Kho:</h6>
                    <ol class="small">
                        <li>Chọn kho nguồn (nơi lấy hàng)</li>
                        <li>Chọn kho đích (nơi nhận hàng)</li>
                        <li>Chọn sản phẩm cần chuyển</li>
                        <li>Nhập số lượng</li>
                        <li>Thêm ghi chú nếu cần</li>
                        <li>Nhấn "Ghi Nhận Chuyển Kho"</li>
                    </ol>

                    <hr class="my-3">

                    <h6>Lưu Ý:</h6>
                    <ul class="small">
                        <li>Kho nguồn và kho đích phải khác nhau</li>
                        <li>Số lượng không được vượt tồn kho nguồn</li>
                        <li>Tồn kho sẽ được cập nhật tự động cho cả 2 kho</li>
                        <li>Chuyển kho được ghi nhận với loại "Transfer"</li>
                        <li>Ghi chú giúp theo dõi lý do chuyển</li>
                    </ul>

                    <hr class="my-3">

                    <h6 class="mb-2">Trường Hợp Sử Dụng:</h6>
                    <ul class="small">
                        <li>Chuyển hàng từ kho tổng đến chi nhánh</li>
                        <li>Cân bằng tồn kho giữa các kho</li>
                        <li>Di chuyển hàng do thay đổi chiến lược bán</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
