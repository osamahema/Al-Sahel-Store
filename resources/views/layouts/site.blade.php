<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'متجر الساحل')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="{{ asset('dist/css/bootstrap.rtl.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">

    <style>
        :root {
            --primary: #744b34;
            --primary-dark: #553726;
            --secondary: #c08c59;
            --light-blue: #f8f2ed;
            --text: #40291d;
            --muted: #958575;
            --white: #ffffff;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Tajawal', sans-serif;
            background: #fbf9f6;
            color: var(--text);
            font-size: 16px;
        }

        a { text-decoration: none; }

        .main-navbar {
            background: rgba(255,255,255,.97);
            box-shadow: 0 3px 22px rgba(74,48,33,.07);
            padding: 13px 0;
        }

        .navbar-brand {
            color: var(--primary-dark) !important;
            font-size: 25px;
            font-weight: 800;
        }

        .brand-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            background: var(--light-blue);
            border-radius: 13px;
            color: var(--primary);
            margin-left: 8px;
        }

        .navbar-nav { gap: 9px; }

        .navbar-nav .nav-link {
            color: #654e40;
            font-weight: 600;
            padding: 10px 15px !important;
            border-radius: 9px;
            transition: .2s;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary);
            background: var(--light-blue);
        }

        .nav-register {
            background: var(--primary);
            color: white !important;
            border-radius: 10px;
            padding: 10px 20px !important;
        }

        .nav-register:hover {
            background: var(--primary-dark) !important;
            color: white !important;
        }


        .main-content {
            min-height: 75vh;
            padding: 45px 0;
        }

        .auth-section {
            min-height: 650px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 15px;
            background:
                radial-gradient(circle at 15% 20%, #f3e9df 0, transparent 30%),
                radial-gradient(circle at 85% 80%, #f5ece3 0, transparent 30%);
        }

        .auth-card {
            width: 100%;
            max-width: 490px;
            background: white;
            border: 1px solid #f4eee8;
            border-radius: 23px;
            padding: 42px;
            box-shadow: 0 18px 55px rgba(90,59,41,.10);
        }

        .auth-icon {
            width: 67px;
            height: 67px;
            border-radius: 19px;
            background: var(--light-blue);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 20px;
        }

        .auth-title {
            font-size: 29px;
            font-weight: 800;
            color: var(--primary-dark);
            text-align: center;
            margin-bottom: 8px;
        }

        .auth-description {
            text-align: center;
            color: var(--muted);
            margin-bottom: 30px;
            font-size: 16px;
        }

        .form-label {
            font-weight: 700;
            color: #573928;
            margin-bottom: 9px;
        }

        .form-control {
            border: 1px solid #ece4dc;
            border-radius: 11px;
            min-height: 49px;
            padding: 11px 15px;
            font-family: 'Tajawal', sans-serif;
            font-size: 16px;
            background: #fefcfb;
        }

        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 4px rgba(192,140,89,.13);
            background: white;
        }

        .auth-button {
            width: 100%;
            border: 0;
            border-radius: 11px;
            padding: 13px;
            background: linear-gradient(135deg, #7a5037, #5c3c29);
            color: white;
            font-family: 'Tajawal', sans-serif;
            font-size: 18px;
            font-weight: 700;
            transition: .25s;
        }

        .auth-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(115,75,52,.2);
        }

        .auth-link {
            color: var(--primary);
            font-weight: 700;
        }

        .auth-link:hover { color: var(--primary-dark); }

        .site-alert {
            border-radius: 12px;
            font-weight: 500;
        }

        .main-footer {
            background: #3f291c;
            color: #f2e7dc;
            padding: 27px 0;
            text-align: center;
        }

        .main-footer strong { color: white; }

        @media (max-width: 576px) {
            .auth-card { padding: 27px 20px; }
            .auth-title { font-size: 25px; }
            .main-content { padding: 20px 0; }
        }
    </style>

    @stack('styles')
    <style>
        .btn-primary { --bs-btn-bg: #5d4037; --bs-btn-border-color: #5d4037; --bs-btn-hover-bg: #4a322b; --bs-btn-hover-border-color: #4a322b; --bs-btn-active-bg: #4a322b; --bs-btn-active-border-color: #4a322b; }
        .form-control:focus, .form-select:focus { border-color: #bc9a7c; box-shadow: 0 0 0 .25rem rgba(111,78,55,.2); }
        .page-link { color: #5d4037; }
        .active > .page-link { background-color: #5d4037; border-color: #5d4037; }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg main-navbar">
    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">
            <span class="brand-icon">⌂</span>
            متجر الساحل
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false"
                aria-label="فتح القائمة">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav me-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">الرئيسية</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}#products">المنتجات</a>
                </li>



                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">تسجيل الدخول</a>
                    </li>

                @else
                    @if (auth()->user()->is_admin)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('filament.admin.pages.dashboard') }}">
                            لوحة التحكم
                        </a>
                    </li>
                    @endif

                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-link border-0 bg-transparent">
                                تسجيل الخروج
                            </button>
                        </form>
                    </li>
                @endguest

            </ul>
        </div>
    </div>
</nav>

@if (session('success'))
    <div class="container mt-3">
        <div class="alert alert-success site-alert">
            {{ session('success') }}
        </div>
    </div>
@endif

@if (session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger site-alert">
            {{ session('error') }}
        </div>
    </div>
@endif

@if ($errors->any())
    <div class="container mt-3">
        <div class="alert alert-danger site-alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    </div>
@endif

<main class="main-content">
    @yield('content')
</main>

<footer class="main-footer">
    <div class="container">
        <strong>عمل الطالب: أسامة إبراهيم وافي</strong>
        <p class="mb-0 mt-2">تحت إشراف الدكتور: بدران محمد عوض</p>
    </div>
</footer>

<script src="{{ asset('dist/js/bootstrap.bundle.min.js') }}"></script>

@stack('scripts')

</body>
</html>