@extends('admin.layout')

@section('title', 'Nhập Kho')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="bi bi-arrow-down-circle"></i> Nhập Kho</h1>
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
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Ghi Nhận Nhập Kho</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.inventory.import.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="warehouse_id" class="form-label">Kho Hàng *</label>
                            <select name="warehouse_id" id="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" required>
                                <option value="">-- Chọn Kho --</option>
                                @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->_id }}" {{ old('warehouse_id') == $warehouse->_id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('warehouse_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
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
                            <label for="reference_number" class="form-label">Số Tham Chiếu (Hóa Đơn/PO) *</label>
                            <input type="text" name="reference_number" id="reference_number" class="form-control @error('reference_number') is-invalid @enderror" 
                                   value="{{ old('reference_number') }}" placeholder="VD: INV-2025-001" required>
                            @error('reference_number') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Ghi Chú</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Nhập ghi chú thêm...">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle"></i> Ghi Nhận Nhập Kho
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Hướng Dẫn</h5>
                </div>
                <div class="card-body">
                    <h6>Quy Trình Nhập Kho:</h6>
                    <ol class="small">
                        <li>Chọn kho hàng nhập</li>
                        <li>Chọn sản phẩm cần nhập</li>
                        <li>Nhập số lượng</li>
                        <li>Nhập số tham chiếu từ hóa đơn hoặc PO</li>
                        <li>Thêm ghi chú nếu cần</li>
                        <li>Nhấn "Ghi Nhận Nhập Kho"</li>
                    </ol>

                    <hr class="my-3">

                    <h6>Lưu Ý:</h6>
                    <ul class="small">
                        <li>Số lượng phải lớn hơn 0</li>
                        <li>Số tham chiếu là bắt buộc (dùng để audit)</li>
                        <li>Ghi chú giúp theo dõi nguồn gốc hàng</li>
                        <li>Tồn kho sẽ được cập nhật tự động</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
