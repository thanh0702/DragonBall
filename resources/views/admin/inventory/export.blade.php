@extends('admin.layout')

@section('title', 'Xuất Kho')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="bi bi-arrow-up-circle"></i> Xuất Kho</h1>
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
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Ghi Nhận Xuất Kho</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.inventory.export.store') }}" method="POST">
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
                            <label for="type" class="form-label">Loại Xuất *</label>
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="">-- Chọn Loại --</option>
                                @foreach($types as $key => $value)
                                <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                                @endforeach
                            </select>
                            @error('type') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Số Lượng *</label>
                            <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                                   value="{{ old('quantity') }}" min="1" required>
                            @error('quantity') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="reference_number" class="form-label">Số Tham Chiếu (Đơn Hàng/Phiếu)</label>
                            <input type="text" name="reference_number" id="reference_number" class="form-control" 
                                   value="{{ old('reference_number') }}" placeholder="VD: ORD-2025-001">
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Ghi Chú</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Lý do xuất kho...">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-warning w-100">
                            <i class="bi bi-check-circle"></i> Ghi Nhận Xuất Kho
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
                    <h6>Quy Trình Xuất Kho:</h6>
                    <ol class="small">
                        <li>Chọn kho hàng xuất</li>
                        <li>Chọn sản phẩm cần xuất</li>
                        <li>Chọn loại xuất:
                            <ul>
                                <li><strong>Xuất bán</strong>: Bán cho khách hàng</li>
                                <li><strong>Hư hỏng</strong>: Sản phẩm bị hư</li>
                                <li><strong>Điều chỉnh</strong>: Điều chỉnh lỗi</li>
                            </ul>
                        </li>
                        <li>Nhập số lượng</li>
                        <li>Thêm số tham chiếu và ghi chú</li>
                        <li>Nhấn "Ghi Nhận Xuất Kho"</li>
                    </ol>

                    <hr class="my-3">

                    <h6>Lưu Ý:</h6>
                    <ul class="small">
                        <li>Số lượng không được vượt tồn kho</li>
                        <li>Ghi chú giúp theo dõi lý do xuất</li>
                        <li>Xuất kho thường xuyên được lên báo cáo</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
