<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'المتجر الإلكتروني') - {{ $shop->name }}</title>

    @php
        $settings = $settings ?? ($shop->online_store_settings ?? []);
        if (is_string($settings)) {
            $settings = json_decode($settings, true) ?? [];
        }
    @endphp

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .product-card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        .product-image {
            height: 200px;
            object-fit: cover;
        }
        .cart-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.8rem;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
        }

        @if(($settings['theme'] ?? 'default') === 'dark')
        body { background-color: #1a1a1a; color: #ffffff; }
        .card { background-color: #2d2d2d; border-color: #404040; color: #ffffff; }
        .breadcrumb { background-color: #2d2d2d; }
        .breadcrumb-item a { color: #007bff; }
        .badge { background-color: #007bff !important; }
        .btn-outline-primary { color: #007bff; border-color: #007bff; }
        .btn-outline-primary:hover { background-color: #007bff; color: #ffffff; }
        .text-muted { color: #cccccc !important; }
        .text-warning { color: #ffc107 !important; }
        .text-danger { color: #dc3545 !important; }
        .navbar { background-color: #2d2d2d !important; }
        .footer { background-color: #2d2d2d !important; }
        @endif
    </style>

    {{-- تطبيق الألوان من الإعدادات --}}
    @if(isset($settings['primary_color']))
    <style>
        .bg-primary{ background-color: {{ $settings['primary_color'] }} !important; }
        .text-primary{ color: {{ $settings['primary_color'] }} !important; }
        .btn-primary { background-color: {{ $settings['primary_color'] }} !important; border-color: {{ $settings['primary_color'] }} !important; }
        .btn-primary:hover { background-color: {{ $settings['primary_color'] }} !important; border-color: {{ $settings['primary_color'] }} !important; opacity: 0.8; }
        .btn-outline-primary{ color: {{ $settings['primary_color'] }} !important; border-color: {{ $settings['primary_color'] }} !important; }
        .btn-outline-primary:hover{ background-color: {{ $settings['primary_color'] }} !important; color: #fff !important; }
        .navbar { background-color: {{ $settings['primary_color'] }} !important; }
        .page-item.active .page-link { background-color: {{ $settings['primary_color'] }} !important; border-color: {{ $settings['primary_color'] }} !important; }
        .page-link { color: {{ $settings['primary_color'] }} !important; }
        .form-check-input:checked { background-color: {{ $settings['primary_color'] }} !important; border-color: {{ $settings['primary_color'] }} !important; }
        .nav-tabs .nav-link.active { color: {{ $settings['primary_color'] }} !important; border-color: {{ $settings['primary_color'] }} !important; }
    </style>
    @endif

    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('online-store.home', $shop->slug) }}">
                <i class="fas fa-store"></i> {{ $shop->name }}
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('online-store.home', $shop->slug) }}">
                            <i class="fas fa-home"></i> الرئيسية
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-list"></i> الفئات
                        </a>
                        <ul class="dropdown-menu">
                            @foreach(\App\Models\Category::where('shop_id', $shop->id)->get() as $category)
                                <li><a class="dropdown-item" href="{{ route('online-store.categories', $shop->slug) }}?category={{ $category->id }}">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('online-store.cart.index', $shop->slug) }}">
                            <i class="fas fa-shopping-cart position-relative">
                                <span class="cart-badge" id="cart-count">{{ $cartItemCount ?? 0 }}</span>
                            </i> السلة
                        </a>
                    </li>
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-box"></i> طلباتي</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    @if(Route::has('online-store.logout'))
                                        <form action="{{ route('online-store.logout', $shop->slug) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger border-0 bg-transparent w-100 d-flex align-items-center justify-content-start gap-2 py-2"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</button>
                                        </form>
                                    @endif
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('online-store.login', $shop->slug) }}">دخول</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-light btn-sm ms-lg-2" href="{{ route('online-store.register', $shop->slug) }}">إنشاء حساب</a>
                        </li>
                    @endauth
                    @if(Route::has('online-store.track-order'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('online-store.track-order', ['shopSlug' => $shop->slug]) }}">
                                <i class="fas fa-search"></i> تتبع الطلب
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>{{ $shop->name }}</h5>
                    <p>متجر إلكتروني شامل لجميع احتياجاتك</p>
                </div>
                <div class="col-md-4">
                    <h5>روابط سريعة</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('online-store.home', $shop->slug) }}" class="text-light">الرئيسية</a></li>
                        <li><a href="{{ route('online-store.cart.index', $shop->slug) }}" class="text-light">سلة التسوق</a></li>
                        @if(Route::has('online-store.track-order'))
                            <li><a href="{{ route('online-store.track-order', ['shopSlug' => $shop->slug]) }}" class="text-light">تتبع الطلب</a></li>
                        @endif
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>تواصل معنا</h5>
                    <p><i class="fas fa-phone"></i> {{ $shop->phone ?? 'رقم الهاتف غير محدد' }}</p>
                    <p><i class="fas fa-envelope"></i> {{ $shop->email ?? 'البريد الإلكتروني غير محدد' }}</p>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; {{ date('Y') }} {{ $shop->name }}. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
