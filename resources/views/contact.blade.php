<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Liên hệ - Shop Thời Trang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
</head>
<body>
    @include('partials.header')

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="mb-4 text-center">Liên hệ</h1>
                <p class="text-center text-muted mb-5">Bạn cần hỗ trợ đơn hàng, đổi trả hoặc tư vấn sản phẩm? Hãy liên hệ với chúng tôi.</p>

                <div class="card mb-4">
                    <div class="card-body p-4">
                        <h5 class="mb-3">Thông tin cửa hàng</h5>
                        <p class="mb-2"><i class="bi bi-geo-alt-fill"></i> Trịnh Văn Bô - Hà Nội</p>
                        <p class="mb-2"><i class="bi bi-telephone-fill"></i> +84 912 499 715</p>
                        <p class="mb-0"><i class="bi bi-envelope-fill"></i> support@shopfashion.vn</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body p-4">
                        <h5 class="mb-3">Thời gian hỗ trợ</h5>
                        <p class="mb-1">Thứ 2 - Thứ 7: 9:00 - 17:00</p>
                        <p class="mb-0">Chủ nhật: Nghỉ</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
