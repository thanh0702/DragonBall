<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Account - Shop Thời Trang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <style>
        .account-layout {
            display: flex;
        }
        .sidebar {
            min-width: 200px;
            /* border-right: 1px solid #ddd; */
            padding-top: 20px;
        }
        .sidebar h2 {
            font-weight: bold;
            padding-left: 15px;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }
        .sidebar a {
            display: block;
            padding: 10px 15px;
            font-weight: bold;
            color: #000;
            text-decoration: none;
            text-transform: uppercase;
            position: relative;
        }
        .sidebar a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: black;
            transition: width 0.3s ease;
        }
        .sidebar a:hover::after {
            width: 100%;
        }
        .content {
            padding: 20px;
        }
        .account-welcome {
            margin-top: 2rem;
        }

        @media (max-width: 767.98px) {
            .account-layout {
                flex-direction: column;
                gap: 12px;
            }
            .sidebar {
                min-width: 100%;
                padding-top: 0;
            }
            .sidebar h2 {
                font-size: 1rem;
                padding-left: 0;
                margin-bottom: 0.75rem;
            }
            .account-sidebar-links {
                display: grid !important;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }
            .sidebar a {
                padding: 8px 10px;
                font-size: 0.8rem;
                border: 1px solid #ddd;
                border-radius: 6px;
                text-align: center;
            }
            .sidebar a::after {
                display: none;
            }
            .content {
                padding: 8px 0;
            }
            .content.ps-4 {
                padding-left: 0 !important;
            }
            .account-welcome {
                margin-top: 0;
                font-size: 0.95rem;
            }
            .content p {
                font-size: 0.9rem;
                line-height: 1.5;
            }
        }
    </style>
</head>
<body>
    @include('partials.header')

    <div class="container my-4 account-layout">
        <nav class="sidebar d-flex flex-column">
            <h2>MY ACCOUNT</h2>
            <div class="d-flex flex-column mb-3 account-sidebar-links">
                <a href="{{ route('account') }}" class="mb-2">DASHBOARD</a>
                <a href="{{ route('account.orders') }}" class="mb-2">ORDERS</a>
                <a href="{{ route('account.details') }}" class="mb-2">ACCOUNT DETAILS</a>
                <a href="{{ route('account.addresses') }}" class="mb-2">ADDRESSES</a>
            </div>
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                LOGOUT
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </nav>

        <div class="content flex-grow-1 d-flex flex-column ps-4">
            <p class="mb-1 account-welcome">Hello <strong>{{ $user->name }}</strong></p>
            <p>
                From your account dashboard you can view your
                <a href="{{ route('account.orders') }}">orders</a>, manage your
                <a href="{{ route('account.addresses') }}">shipping addresses</a>, and edit your
                <a href="{{ route('account.details') }}">password and account details</a>.
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
     @include('partials.footer')
</body>
</html>
