<style>
    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
    }

    body {
        display: flex;
        flex-direction: column;
    }

    main, .main-content {
        flex: 1;
    }

    footer {
        margin-top: auto !important;
    }
</style>

<footer class="bg-dark text-white py-5" style="width: 100%;">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4 mb-md-0">
                <img src="{{ asset('images/logo.png') }}" alt="Shop Logo" style="height: 50px; width: auto; margin-bottom: 1.5rem;">
                <div style="line-height: 2;">
                    <div><i class="bi bi-geo-alt-fill" style="font-size: 1.2rem;"></i> <span style="margin-left: 10px;">Trịnh Văn Bô - Hà Nội</span></div>
                    <div><i class="bi bi-telephone-fill" style="font-size: 1.2rem;"></i> <span style="margin-left: 10px;">+84912499715</span></div>
                    <div><i class="bi bi-headset" style="font-size: 1.2rem;"></i> <span style="margin-left: 10px;">Zalo Business: +84912499715</span></div>
                    <div><i class="bi bi-clock-fill" style="font-size: 1.2rem;"></i> <span style="margin-left: 10px;">9:00am - 5:00pm</span></div>
                </div>
            </div>

            <div class="col-md-4 mb-4 mb-md-0">
                <h5 style="font-weight: 700; margin-bottom: 1.5rem;">About Us</h5>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="{{ route('home') }}" style="color: #e0e0e0; text-decoration: none;">Home</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ route('shop') }}" style="color: #e0e0e0; text-decoration: none;">Shop</a></li>
                    <li style="margin-bottom: 10px;"><a href="#" style="color: #e0e0e0; text-decoration: none;">Contact</a></li>
                    <li style="margin-bottom: 10px;"><a href="#" style="color: #e0e0e0; text-decoration: none;">Privacy Policy</a></li>
                </ul>
            </div>

            <div class="col-md-4">
                <h5 style="font-weight: 700; margin-bottom: 1.5rem;">Follow Us</h5>
                <div style="display: flex; gap: 15px;">
                    <a href="#" style="color: white; text-decoration: none; font-size: 24px;"><i class="bi bi-facebook"></i></a>
                    <a href="#" style="color: white; text-decoration: none; font-size: 24px;"><i class="bi bi-twitter"></i></a>
                    <a href="#" style="color: white; text-decoration: none; font-size: 24px;"><i class="bi bi-instagram"></i></a>
                    <a href="#" style="color: white; text-decoration: none; font-size: 24px;"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>

        <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 30px 0;">

        <div style="text-align: center; color: #a0a0a0; font-size: 14px;">
            <p style="margin: 0;">&copy; 2026 Shop Thời Trang. All rights reserved.</p>
            <p style="margin: 5px 0 0 0;">Designed with <i class="bi bi-heart-fill" style="color: #e53e3e;"></i> for fashion lovers</p>
        </div>
    </div>
</footer>
