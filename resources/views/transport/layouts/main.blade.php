<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نظام إدارة النقل') - ادارة</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts - Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --info-color: #16a085;
            --light-bg: #f8f9fa;
        }
        
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f5f6fa;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, #1a252f 100%);
            color: white;
        }
        
        .sidebar a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 12px 15px;
            display: block;
            border-radius: 5px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }
        
        .sidebar a:hover, .sidebar a.active {
            background-color: rgba(255,255,255,0.1);
            color: white;
            padding-right: 20px;
        }
        
        .sidebar .brand {
            padding: 20px;
            font-size: 1.5rem;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        
        .card-header {
            background: white;
            border-bottom: 2px solid var(--light-bg);
            font-weight: 600;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        .stat-card .icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        
        .stat-card .value {
            font-size: 1.8rem;
            font-weight: bold;
        }
        
        .stat-card .label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .table th {
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
        .status-maintenance { background: #fff3cd; color: #856404; }
        .status-pending { background: #cce5ff; color: #004085; }
        
        .alert-card {
            border-right: 4px solid;
        }
        
        .alert-danger { border-color: var(--danger-color); }
        .alert-warning { border-color: var(--warning-color); }
        .alert-info { border-color: var(--info-color); }
        
        .action-btns .btn {
            padding: 5px 10px;
            font-size: 0.85rem;
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1>@yield('header-title', 'نظام إدارة المبيعات')</h1>
                    <p>@yield('header-subtitle', 'إدارة محلك بكفاءة وسهولة')</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" id="sidebarDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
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
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="brand">
                    <i class="bi bi-truck"></i> برومبت
                </div>
                
                <div class="px-3">
                    <a href="{{ route('transport.dashboard') }}" class="{{ request()->routeIs('transport.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> لوحة التحكم ادارة
                    </a>
                    
                    <a href="{{ route('transport.dashboard') }}" class="{{ request()->routeIs('transport.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> لوحة التحكم
                    </a>
                    
                    <div class="mt-3 mb-2 text-muted small">إدارة السيارات</div>
                    <a href="{{ route('transport.vehicles.index') }}" class="{{ request()->routeIs('transport.vehicles.*') ? 'active' : '' }}">
                        <i class="bi bi-car-front me-2"></i> السيارات
                    </a>
                    
                    <div class="mt-3 mb-2 text-muted small">إدارة السائقين</div>
                    <a href="{{ route('transport.drivers.index') }}" class="{{ request()->routeIs('transport.drivers.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge me-2"></i> السائقين
                    </a>
                    <a href="{{ route('transport.driver-accounts.index') }}" class="{{ request()->routeIs('transport.driver-accounts.*') ? 'active' : '' }}">
                        <i class="bi bi-wallet2 me-2"></i> حسابات السائقين
                    </a>
                    
                    <div class="mt-3 mb-2 text-muted small">إدارة الرحلات</div>
                    <a href="{{ route('transport.trips.index') }}" class="{{ request()->routeIs('transport.trips.*') ? 'active' : '' }}">
                        <i class="bi bi-signpost-split me-2"></i> الرحلات
                    </a>
                    
                    <div class="mt-3 mb-2 text-muted small">المصروفات</div>
                    <a href="{{ route('transport.expenses.fuel.index') }}" class="{{ request()->routeIs('transport.expenses.fuel.*') ? 'active' : '' }}">
                        <i class="bi bi-fuel-pump me-2"></i> الوقود
                    </a>
                    <a href="{{ route('transport.expenses.tolls.index') }}" class="{{ request()->routeIs('transport.expenses.tolls.*') ? 'active' : '' }}">
                        <i class="bi bi-credit-card me-2"></i> الكارتات
                    </a>
                    <a href="{{ route('transport.expenses.fines.index') }}" class="{{ request()->routeIs('transport.expenses.fines.*') ? 'active' : '' }}">
                        <i class="bi bi-exclamation-triangle me-2"></i> الغرامات
                    </a>
                    <a href="{{ route('transport.expenses.maintenance.index') }}" class="{{ request()->routeIs('transport.expenses.maintenance.*') ? 'active' : '' }}">
                        <i class="bi bi-wrench me-2"></i> الصيانة
                    </a>
                    
                    <div class="mt-3 mb-2 text-muted small">التقارير</div>
                    <a href="{{ route('transport.reports.vehicles') }}" class="{{ request()->routeIs('transport.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart me-2"></i> التقارير
                    </a>
                    
                    <div class="mt-4">
                        <a href="{{ route('dashboard') }}" class="text-white-50">
                            <i class="bi bi-arrow-left me-2"></i> العودة للوحة التحكم
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
