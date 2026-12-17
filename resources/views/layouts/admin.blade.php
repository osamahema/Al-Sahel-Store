<!doctype html>
<html lang="ar" dir="rtl" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'لوحة التحكم') | متجر الساحل</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- ملفات قالب Bootstrap Dashboard (RTL) -->
    <link rel="stylesheet" href="{{ asset('dist/css/bootstrap.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.rtl.css') }}">

    <style>
        body {
            font-family: 'Tajawal', Tahoma, sans-serif;
        }

        .btn-main {
            background-color: #087eaa;
            color: #fff;
        }

        .btn-main:hover {
            background-color: #066383;
            color: #fff;
        }

        .sidebar .nav-link {
            color: #333;
        }

        .sidebar .nav-link.active {
            color: #087eaa;
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- الشريط العلوي --}}
    <header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow" data-bs-theme="dark">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="{{ route('admin.dashboard') }}">
            متجر الساحل
        </a>

        <ul class="navbar-nav flex-row d-md-none">
            <li class="nav-item text-nowrap">
                <button class="nav-link px-3 text-white" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu"
                    aria-controls="sidebarMenu" aria-expanded="false" aria-label="القائمة">
                    <span>القائمة</span>
                </button>
            </li>
        </ul>

        <ul class="navbar-nav flex-row ms-auto d-none d-md-flex align-items-center">
            <li class="nav-item text-nowrap">
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="nav-link text-white px-3 border-0 bg-transparent">
                        تسجيل الخروج
                    </button>
                </form>
            </li>
        </ul>
    </header>

    <div class="container-fluid">
        <div class="row">

            {{-- القائمة الجانبية --}}
            <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
                <div class="offcanvas-md offcanvas-end bg-body-tertiary" tabindex="-1" id="sidebarMenu"
                    aria-labelledby="sidebarMenuLabel">

                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="sidebarMenuLabel">متجر الساحل</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                            data-bs-target="#sidebarMenu" aria-label="إغلاق"></button>
                    </div>

                    <div class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                    href="{{ route('admin.dashboard') }}">
                                    <i data-feather="home"></i>
                                    الرئيسية
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                                    href="{{ route('admin.products.index') }}">
                                    <i data-feather="package"></i>
                                    المنتجات
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                                    href="{{ route('admin.categories.index') }}">
                                    <i data-feather="layers"></i>
                                    الأصناف
                                </a>
                            </li>
                        </ul>

                        <hr class="my-3">

                        <ul class="nav flex-column mb-auto">
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center gap-2" href="{{ route('home') }}">
                                    <i data-feather="external-link"></i>
                                    عرض المتجر
                                </a>
                            </li>

                            <li class="nav-item d-md-none">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="nav-link d-flex align-items-center gap-2 border-0 bg-transparent">
                                        <i data-feather="log-out"></i>
                                        تسجيل الخروج
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- المحتوى --}}
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">@yield('page-heading', 'لوحة التحكم')</h1>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @yield('content')

            </main>
        </div>
    </div>

    <script src="{{ asset('dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
    <script>
        // تحويل الأيقونات (feather) إلى SVG
        if (window.feather) {
            feather.replace({ 'aria-hidden': 'true' });
        }
    </script>

    @stack('scripts')
</body>

</html>