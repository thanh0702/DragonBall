<header>
    <style>
        body {
            padding-top: 0;
        }
        .navbar-nav .nav-link {
            position: relative;
            text-decoration: none;
        }
        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: black;
            transition: width 0.3s ease;
        }
        .navbar-nav .nav-link:hover::after {
            width: 100%;
        }
        .sticky-header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1030;
            background-color: black;
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
            color: white;
        }
        .sticky-header .nav-link {
            color: white !important;
        }
        .sticky-header .nav-link:hover::after {
            background-color: white;
        }
        .sticky-header .navbar-brand img {
            filter: brightness(0) invert(1);
        }
        .mobile-logo {
            width: 108px;
            height: auto;
        }
        .desktop-logo {
            height: 70px;
            width: 200px;
        }
        .mobile-search-form {
            flex: 1;
            margin: 0 8px;
        }
        .mobile-search-input {
            min-width: 0;
        }
        .mobile-icon-link {
            padding: 0.3rem;
            color: white !important;
            position: relative;
            line-height: 1;
        }
        .mobile-actions {
            display: flex;
            align-items: center;
            margin-left: auto;
            gap: 2px;
        }
        .mobile-menu-toggle {
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: white;
            padding: 0.22rem 0.42rem;
            margin-left: 2px;
            line-height: 1;
        }
        .mobile-nav-links a {
            color: white;
            text-decoration: none;
            font-size: 0.85rem;
            display: block;
            padding: 8px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }
    </style>
    <nav class="navbar navbar-expand-lg navbar-dark border-bottom py-3 sticky-header">
        <div class="container">
            <div class="d-flex d-lg-none align-items-center w-100">
                <a class="navbar-brand d-flex align-items-center m-0" href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mobile-logo" />
                </a>
                <div class="mobile-actions">
                    <button class="btn mobile-icon-link" type="button" title="Search" data-bs-toggle="modal" data-bs-target="#mobileSearchModal">
                        <i class="bi bi-search" style="font-size: 1.1rem;"></i>
                    </button>
                    @if(Auth::check())
                    <a class="mobile-icon-link" href="/account" title="Account">
                        <i class="bi bi-person" style="font-size: 1.1rem;"></i>
                    </a>
                    @else
                    <a class="mobile-icon-link" href="{{ route('login') }}" title="Account">
                        <i class="bi bi-person" style="font-size: 1.1rem;"></i>
                    </a>
                    @endif
                    <a class="mobile-icon-link" href="{{ route('wishlist.show') }}" title="Wishlist">
                        <i class="bi bi-heart" style="font-size: 1.1rem;"></i>
                        @if($wishlistCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger text-white">
                            <span class="wishlist-count">{{ $wishlistCount }}</span>
                            <span class="visually-hidden">items in wishlist</span>
                        </span>
                        @endif
                    </a>
                    <a class="mobile-icon-link" href="/cart" title="Cart">
                        <i class="bi bi-bag" style="font-size: 1.1rem;"></i>
                        @if($cartCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                            {{ $cartCount }}
                            <span class="visually-hidden">items in cart</span>
                        </span>
                        @endif
                    </a>
                    <button class="btn mobile-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNavMenu" aria-controls="mobileNavMenu" aria-expanded="false" aria-label="Toggle navigation">
                        <i class="bi bi-list" style="font-size: 1rem;"></i>
                    </button>
                </div>
            </div>

            <div id="mobileNavMenu" class="collapse d-lg-none w-100 mt-2 mobile-nav-links">
                <a href="{{ route('home') }}">HOME</a>
                <a href="{{ route('shop') }}">SHOP</a>
                <a href="/cart">CART</a>
                <a href="{{ route('about') }}">ABOUT</a>
                <a href="{{ route('contact') }}">CONTACT</a>
                @if(Auth::check() && (Auth::user()->isAdmin() || Auth::user()->isEmployee()))
                <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('admin.sales') }}">ADMIN</a>
                @endif
            </div>

            <div class="d-none d-lg-flex align-items-center w-100">
                <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="desktop-logo" />
                </a>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">HOME</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('shop') }}">SHOP</a></li>
                    <li class="nav-item"><a class="nav-link" href="/cart">CART</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">ABOUT</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">CONTACT</a></li>
                    @if(Auth::check() && (Auth::user()->isAdmin() || Auth::user()->isEmployee()))
                    <li class="nav-item"><a class="nav-link" href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('admin.sales') }}">ADMIN</a></li>
                    @endif
                </ul>
                <ul class="navbar-nav mb-2 mb-lg-0 d-flex align-items-center">
                    <li class="nav-item me-3">
                        <form method="GET" action="{{ route('search') }}" class="d-flex">
                            <div class="input-group">
                                <input type="text" name="q" class="form-control form-control-sm" placeholder="Tìm kiếm sản phẩm..." style="width: 250px; border-radius: 20px 0 0 20px;" required>
                                <button type="submit" class="btn btn-outline-light btn-sm" style="border-radius: 0 20px 20px 0;" title="Search">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </form>
                    </li>
                    <li class="nav-item me-3">
                        @if(Auth::check())
                        <a class="nav-link" href="/account" title="Account">
                            <i class="bi bi-person" style="font-size: 1.2rem;"></i>
                        </a>
                        @else
                        <a class="nav-link" href="{{ route('login') }}" title="Account">
                            <i class="bi bi-person" style="font-size: 1.2rem;"></i>
                        </a>
                        @endif
                    </li>
                    <li class="nav-item me-3 position-relative">
                        <a class="nav-link" href="{{ route('wishlist.show') }}" title="Wishlist">
                            <i class="bi bi-heart" style="font-size: 1.2rem;"></i>
                            @if($wishlistCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger text-white">
                                <span class="wishlist-count">{{ $wishlistCount }}</span>
                                <span class="visually-hidden">items in wishlist</span>
                            </span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item position-relative">
                        <a class="nav-link" href="/cart" title="Cart">
                            <i class="bi bi-bag" style="font-size: 1.2rem;"></i>
                            @if($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                                {{ $cartCount }}
                                <span class="visually-hidden">items in cart</span>
                            </span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="modal fade d-lg-none" id="mobileSearchModal" tabindex="-1" aria-labelledby="mobileSearchModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mobileSearchModalLabel">Tìm kiếm sản phẩm</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="GET" action="{{ route('search') }}" class="d-flex">
                        <div class="input-group">
                            <input id="mobileSearchInput" type="text" name="q" class="form-control" placeholder="Nhập tên sản phẩm..." required>
                            <button type="submit" class="btn btn-dark">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

   <!-- Scroll to Top Button -->
<button id="scrollToTopBtn" title="Go to top">
    <span class="arrow-up"></span>
</button>

<style>
#scrollToTopBtn {
    position: fixed;
    top: 60%;
    right: 25px;
    z-index: 1100;
    background-color: #b22222; /* màu đỏ */
    border: none;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
}

/* Tạo mũi tên trắng bằng border */
.arrow-up {
    width: 12px;
    height: 12px;
    border-left: 3px solid white;
    border-bottom: 3px solid white;
    transform: rotate(135deg); /* xoay thành mũi tên lên */
    margin-bottom: 0px; /* căn chỉnh giữa nút */
}
</style>

<script>
// Lấy button
const scrollToTopBtn = document.getElementById("scrollToTopBtn");

const stickyHeader = document.querySelector('.sticky-header');

function applyHeaderOffset() {
    if (!stickyHeader) {
        return;
    }
    const headerHeight = stickyHeader.offsetHeight;
    document.body.style.paddingTop = `${headerHeight}px`;
}

applyHeaderOffset();
window.addEventListener('load', applyHeaderOffset);
window.addEventListener('resize', applyHeaderOffset);

const mobileNavMenu = document.getElementById('mobileNavMenu');
if (mobileNavMenu) {
    mobileNavMenu.addEventListener('shown.bs.collapse', applyHeaderOffset);
    mobileNavMenu.addEventListener('hidden.bs.collapse', applyHeaderOffset);
}

// Hiện nút khi scroll xuống 100px
window.onscroll = function() {
    if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
        scrollToTopBtn.style.display = "flex";
    } else {
        scrollToTopBtn.style.display = "none";
    }
};

// Khi bấm thì cuộn lên đầu trang
scrollToTopBtn.addEventListener("click", function() {
    window.scrollTo({top: 0, behavior: 'smooth'});
});

const mobileSearchModal = document.getElementById('mobileSearchModal');
if (mobileSearchModal) {
    mobileSearchModal.addEventListener('shown.bs.modal', function () {
        const mobileSearchInput = document.getElementById('mobileSearchInput');
        if (mobileSearchInput) {
            setTimeout(() => mobileSearchInput.focus(), 80);
        }
    });
}

</script>

</header>
