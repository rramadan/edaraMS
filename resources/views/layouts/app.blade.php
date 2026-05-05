<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نظام إدارة المبيعات')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #ffffff;
            color: #000000;
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        
        /* Wrapper for Sidebar and Content */
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        /* Sidebar Styles */
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            background: #343a40;
            color: #fff;
            transition: all 0.3s;
            min-height: 100vh;
        }

        #sidebar.active {
            margin-right: -250px; /* RTL: Hide to the right */
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: #212529;
        }
        
        #sidebar .sidebar-header strong {
            display: none;
        }

        #sidebar ul.components {
            padding: 20px 0;
            border-bottom: 1px solid #4b545c;
        }

        #sidebar ul p {
            color: #fff;
            padding: 10px;
        }

        #sidebar ul li a {
            padding: 10px 20px;
            font-size: 1.1em;
            display: block;
            color: #adb5bd;
            text-decoration: none;
            transition: 0.3s;
        }

        #sidebar ul li a:hover {
            color: #fff;
            background: #495057;
        }

        #sidebar ul li.active > a, 
        #sidebar ul li a[aria-expanded="true"] {
            color: #fff;
            background: #007bff;
        }

        #sidebar ul ul a {
            font-size: 0.9em !important;
            padding-right: 40px !important; /* Indent for RTL */
            background: #343a40;
        }
        
        #sidebar ul li a i {
            margin-left: 10px;
            width: 20px;
            text-align: center;
        }

        /* Content Area */
        #content {
            width: 100%;
            min-height: 100vh;
            transition: all 0.3s;
        }

        .dashboard-header {
            background: #f8f9fa;
            color: #000000;
            padding: 20px 0;
            border-bottom: 1px solid #dee2e6;
        }

        .card {
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
        }

        .content {
            padding: 40px 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                margin-right: -250px;
            }
            #sidebar.active {
                margin-right: 0;
            }
            #sidebarCollapse span {
                display: none;
            }
        }

        .notification-dropdown-menu {
            min-width: 320px;
            max-width: 360px;
        }

        .notification-dropdown-menu .dropdown-header {
            font-weight: 700;
        }

        /* Footer Hover Effects */
        .hover-link {
            transition: all 0.3s ease;
        }
        .hover-link:hover {
            color: #007bff !important;
            transform: translateX(-5px);
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="wrapper">
    <!-- Sidebar -->
    @include('layouts.partials.sidebar')

    <!-- Page Content -->
    <div id="content">
        <div class="dashboard-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-8 d-flex align-items-center">
                        <button type="button" id="sidebarCollapse" class="btn btn-primary ms-3">
                            <i class="fas fa-bars"></i>
                        </button>
                        <div>
                            <h1 class="h3 mb-0">@yield('header-title', 'نظام إدارة المبيعات')</h1>
                            <p class="mb-0 text-muted">@yield('header-subtitle', 'إدارة محلك بكفاءة وسهولة')</p>
                        </div>
                    </div>
                    <div class="col-md-4 text-end d-flex justify-content-end align-items-center gap-2">
                        @auth
                            @php
                                $notifications = auth()->user()->notifications()->latest()->take(5)->get();
                                $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();
                            @endphp
                            <div class="dropdown">
                                <button class="btn btn-light position-relative" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-bell fa-lg"></i>
                                    @if($unreadCount > 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unreadCount }}</span>
                                    @endif
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end notification-dropdown-menu" aria-labelledby="notificationDropdown">
                                    <li class="dropdown-header">الإشعارات</li>
                                    @forelse($notifications as $notification)
                                        <li>
                                            <a href="{{ route('notifications.index') }}" class="dropdown-item py-2">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div class="me-2">
                                                        <div class="fw-semibold {{ $notification->is_read ? 'text-muted' : '' }}">{{ $notification->title }}</div>
                                                        <div class="text-truncate" style="max-width: 240px;">{{ \Illuminate\Support\Str::limit($notification->message, 80) }}</div>
                                                    </div>
                                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                                </div>
                                            </a>
                                        </li>
                                    @empty
                                        <li><div class="dropdown-item text-center text-muted">لا توجد إشعارات</div></li>
                                    @endforelse
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-center" href="{{ route('notifications.index') }}">عرض جميع الإشعارات</a></li>
                                </ul>
                            </div>
                        @endauth
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" id="sidebarDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle fa-lg"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="sidebarDropdown">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">لوحة التحكم</a></li>
                                <li><form action="{{ route('logout') }}" method="POST" class="m-0"><button type="submit" class="dropdown-item">تسجيل الخروج</button>@csrf</form></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><span class="dropdown-item-text">{{ auth()->user()->name }}</span></li>
                                <li><span class="dropdown-item-text">{{ auth()->user()->branch->name ?? 'لا يوجد فرع' }}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>

            @yield('content')
        </div>

        @php
            $shop = auth()->check() ? (auth()->user()->shop ?? \App\Models\Shop::first()) : \App\Models\Shop::first();
            $systemSettings = $shop ? $shop->settings : [];
        @endphp

        <!-- Footer -->
        <footer class="text-light py-5 mt-5" style="background: linear-gradient(135deg, #000000 0%, #212529 100%);">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-store fa-2x me-3 text-primary"></i>
                            <h5 class="mb-0">{{ $systemSettings['company_name'] ?? config('app.name', 'نظام إدارة المبيعات') }}</h5>
                        </div>
                        <p class="mb-3">إدارة محلك بكفاءة وسهولة مع أدوات متقدمة لإدارة المخزون والمبيعات والتقارير والموارد البشرية والنقل والكافيتريا.</p>
                        <div class="d-flex">
                            <a href="#" class="text-light me-3 fs-4" title="فيسبوك"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="text-light me-3 fs-4" title="تويتر"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-light me-3 fs-4" title="إنستغرام"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="text-light me-3 fs-4" title="لينكدإن"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 mb-4">
                        <h6 class="mb-3 fw-bold">روابط سريعة</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="{{ route('dashboard') }}" class="text-light text-decoration-none hover-link"><i class="fas fa-tachometer-alt me-2"></i>لوحة التحكم</a></li>
                            <li class="mb-2"><a href="{{ route('sales-invoices.index') }}" class="text-light text-decoration-none hover-link"><i class="fas fa-shopping-cart me-2"></i>المبيعات</a></li>
                            <li class="mb-2"><a href="{{ route('inventories.index') }}" class="text-light text-decoration-none hover-link"><i class="fas fa-boxes me-2"></i>المخزون</a></li>
                            <li class="mb-2"><a href="{{ route('reports.index') }}" class="text-light text-decoration-none hover-link"><i class="fas fa-chart-bar me-2"></i>التقارير</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-3 mb-4">
                        <h6 class="mb-3 fw-bold">الإدارات</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="{{ route('customers.index') }}" class="text-light text-decoration-none hover-link"><i class="fas fa-users me-2"></i>العملاء</a></li>
                            <li class="mb-2"><a href="{{ route('suppliers.index') }}" class="text-light text-decoration-none hover-link"><i class="fas fa-truck me-2"></i>الموردين</a></li>
                            <li class="mb-2"><a href="{{ route('hr.dashboard') }}" class="text-light text-decoration-none hover-link"><i class="fas fa-user-tie me-2"></i>الموارد البشرية</a></li>
                            <li class="mb-2"><a href="{{ route('transport.dashboard') }}" class="text-light text-decoration-none hover-link"><i class="fas fa-shipping-fast me-2"></i>النقل</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <h6 class="mb-3 fw-bold">تواصل معنا</h6>
                        <ul class="list-unstyled">
                            @php
                                $email = $systemSettings['email'] ?? 'info@edarams.com';
                                $phone = $systemSettings['phone'] ?? '01029493005';
                                $address = $systemSettings['address'] ?? 'جمهورية مصر العربية، الوادي الجديد، الخارجة';
                                $working_hours = $systemSettings['working_hours'] ?? 'السبت - الجمعة: -- 24 ساعة';
                            @endphp
                            <li class="mb-2"><i class="fas fa-envelope me-2 text-primary"></i> <a href="mailto:{{ $email }}" class="text-light text-decoration-none">{{ $email }}</a></li>
                            <li class="mb-2"><i class="fas fa-phone me-2 text-primary"></i> <a href="tel:{{ $phone }}" class="text-light text-decoration-none">{{ $phone }}</a></li>
                            <li class="mb-2"><i class="fas fa-map-marker-alt me-2 text-primary"></i> {{ $address }}</li>
                            <li class="mb-2"><i class="fas fa-clock me-2 text-primary"></i> {{ $working_hours }}</li>
                        </ul>
                    </div>
                </div>
                <hr class="my-4 border-light">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="mb-0">&copy; {{ date('Y') }} نظام إدارة المبيعات. جميع الحقوق محفوظة.</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <small class="text-light">تصميم إبداعي لتجربة مستخدم مميزة | بواسطة فريق التطوير</small>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        $(document).ready(function () {
            // استرجاع حالة القائمة من LocalStorage
            const sidebarState = localStorage.getItem('sidebarState');
            
            // في الشاشات الكبيرة، الوضع الافتراضي هو active (ظاهر)
            // في الشاشات الصغيرة، الوضع الافتراضي هو مخفي
            if (window.innerWidth > 768) {
                if (sidebarState === 'hidden') {
                    $('#sidebar').addClass('active'); // active هنا تعني مخفي في CSS للشاشات الكبيرة (margin-right negative)
                } else {
                    $('#sidebar').removeClass('active');
                }
            }

            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
                
                // حفظ الحالة
                if (window.innerWidth > 768) {
                    if ($('#sidebar').hasClass('active')) {
                        localStorage.setItem('sidebarState', 'hidden');
                    } else {
                        localStorage.setItem('sidebarState', 'visible');
                    }
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
