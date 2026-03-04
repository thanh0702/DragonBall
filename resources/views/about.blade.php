<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Về chúng tôi - Shop Thời Trang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
</head>
<body>
    @include('partials.header')

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h1 class="mb-4 text-center">Về Shop Thời Trang</h1>
                <p class="lead text-center mb-5">Nơi cập nhật xu hướng thời trang hiện đại với sản phẩm chất lượng và mức giá hợp lý.</p>

                <div class="card mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">Sứ mệnh</h4>
                        <p class="mb-0">Mang đến trải nghiệm mua sắm trực tuyến đơn giản, minh bạch và thuận tiện cho mọi khách hàng yêu thích thời trang.</p>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">Giá trị cốt lõi</h4>
                        <ul class="mb-0">
                            <li>Chất lượng sản phẩm được kiểm soát rõ ràng.</li>
                            <li>Hỗ trợ khách hàng nhanh chóng, thân thiện.</li>
                            <li>Cập nhật mẫu mới thường xuyên theo mùa và xu hướng.</li>
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body p-4">
                        <h4 class="mb-3">Thông tin liên hệ nhanh</h4>
                        <p class="mb-1"><i class="bi bi-geo-alt-fill"></i> Trịnh Văn Bô - Hà Nội</p>
                        <p class="mb-1"><i class="bi bi-telephone-fill"></i> +84 912 499 715</p>
                        <p class="mb-0"><i class="bi bi-clock-fill"></i> 9:00 - 17:00 (Thứ 2 - Thứ 7)</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
