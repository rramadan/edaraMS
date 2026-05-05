<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>لوحة التحكم - نظام إدارة المبيعات</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
        .icon-box { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 15px; }
    </style>
</head>
@php
    $shop = $shop ?? auth()->user()->shop;
    $settings = $shop->online_store_settings ?? [];
    if (is_string($settings)) {
        $settings = json_decode($settings, true) ?? [];
    }
@endphp
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#"><i class="fas fa-cube"></i> نظام الإدارة</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">الرئيسية</a></li>
                </ul>
                <div class="d-flex align-items-center text-white gap-3">
                    <span><i class="fas fa-user-circle"></i> مرحباً، {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button class="btn btn-light btn-sm text-primary fw-bold">تسجيل الخروج</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Online Store Section (New) -->
        <div class="row mb-5">
            <div class="col-12 mb-3">
                <h4 class="text-primary border-bottom pb-2"><i class="fas fa-store"></i> إدارة المتجر الإلكتروني</h4>
            </div>
            
            <!-- Visit Store Card -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <div class="icon-box bg-primary text-white">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h5 class="card-title">واجهة المتجر</h5>
                        <p class="card-text text-muted small">معاينة المتجر كما يظهر للعملاء</p>
                        @if(auth()->user()->shop && auth()->user()->shop->slug)
                            <a href="{{ route('online-store.home', auth()->user()->shop->slug) }}" target="_blank" class="btn btn-outline-primary w-100">زيارة المتجر <i class="fas fa-external-link-alt"></i></a>
                        @else
                            <button class="btn btn-secondary w-100" disabled>المتجر غير مفعل</button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Manage Products Card -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <div class="icon-box bg-success text-white">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <h5 class="card-title">المنتجات والمخزون</h5>
                        <p class="card-text text-muted small">إضافة منتجات جديدة وتحديث الكميات</p>
                        <a href="{{ route('inventories.index') }}" class="btn btn-outline-success w-100">إدارة المخزون</a>
                    </div>
                </div>
            </div>

            <!-- Store Settings Card -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <div class="icon-box bg-secondary text-white">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h5 class="card-title">إعدادات المتجر</h5>
                        <p class="card-text text-muted small">تعديل إعدادات المتجر الإلكتروني والعرض</p>
                        <a href="{{ route('online-store.settings') }}" class="btn btn-outline-secondary w-100">إعدادات المتجر</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Online Orders Management Section -->
        <div class="row mb-5">
            <div class="col-12 mb-3">
                <h4 class="text-primary border-bottom pb-2"><i class="fas fa-shopping-cart"></i> إدارة الطلبات الإلكترونية</h4>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-list"></i> قائمة الطلبات الإلكترونية</h5>
                    </div>
                    <div class="card-body">
                        @if($orders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>رقم الطلب</th>
                                            <th>العميل</th>
                                            <th>الهاتف</th>
                                            <th>المجموع</th>
                                            <th>الحالة</th>
                                            <th>تاريخ الطلب</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orders as $order)
                                        <tr>
                                            <td>
                                                <strong>{{ $order->order_number }}</strong>
                                            </td>
                                            <td>{{ $order->customer_name }}</td>
                                            <td>{{ $order->customer_phone }}</td>
                                            <td>{{ number_format($order->total, 2) }} {{ $settings['currency'] ?? 'جنية' }}</td>
                                            <td>
                                                @php
                                                    $statusClass = [
                                                        'pending' => 'badge bg-warning',
                                                        'confirmed' => 'badge bg-info',
                                                        'preparing' => 'badge bg-primary',
                                                        'ready' => 'badge bg-success',
                                                        'delivered' => 'badge bg-success',
                                                        'cancelled' => 'badge bg-danger'
                                                    ];
                                                    $statusText = [
                                                        'pending' => 'في انتظار التأكيد',
                                                        'confirmed' => 'مؤكد',
                                                        'preparing' => 'قيد التحضير',
                                                        'ready' => 'جاهز للاستلام',
                                                        'delivered' => 'تم التسليم',
                                                        'cancelled' => 'ملغي'
                                                    ];
                                                @endphp
                                                <span class="{{ $statusClass[$order->status] ?? 'badge bg-secondary' }}">
                                                    {{ $statusText[$order->status] ?? $order->status }}
                                                </span>
                                            </td>
                                            <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('online-store.track-order', ['shopSlug' => $shop->slug, 'order_number' => $order->order_number]) }}"
                                                       class="btn btn-sm btn-outline-primary"
                                                       target="_blank"
                                                       title="تتبع الطلب">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @if($order->status !== 'delivered' && $order->status !== 'cancelled')
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                                    type="button"
                                                                    data-bs-toggle="dropdown"
                                                                    aria-expanded="false">
                                                                <i class="fas fa-edit"></i> تحديث الحالة
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                @if($order->status === 'pending')
                                                                    <li><a class="dropdown-item" href="#" onclick="updateOrderStatus({{ $order->id }}, 'confirmed')">تأكيد الطلب</a></li>
                                                                @endif
                                                                @if(in_array($order->status, ['pending', 'confirmed']))
                                                                    <li><a class="dropdown-item" href="#" onclick="updateOrderStatus({{ $order->id }}, 'preparing')">بدء التحضير</a></li>
                                                                @endif
                                                                @if(in_array($order->status, ['pending', 'confirmed', 'preparing']))
                                                                    <li><a class="dropdown-item" href="#" onclick="updateOrderStatus({{ $order->id }}, 'ready')">جاهز للاستلام</a></li>
                                                                @endif
                                                                @if(in_array($order->status, ['pending', 'confirmed', 'preparing', 'ready']))
                                                                    <li><a class="dropdown-item" href="#" onclick="updateOrderStatus({{ $order->id }}, 'delivered')">تم التسليم</a></li>
                                                                @endif
                                                                @if($order->status !== 'cancelled')
                                                                    <li><hr class="dropdown-divider"></li>
                                                                    <li><a class="dropdown-item text-danger" href="#" onclick="updateOrderStatus({{ $order->id }}, 'cancelled')">إلغاء الطلب</a></li>
                                                                @endif
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-4">
                                {{ $orders->links() }}
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">لا توجد طلبات إلكترونية حتى الآن</h5>
                                <p class="text-muted">ستظهر الطلبات الإلكترونية هنا عندما يقوم العملاء بالطلب من متجرك</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- General Management Section -->
        <div class="row">
            <div class="col-12 mb-3">
                <h4 class="text-dark border-bottom pb-2"><i class="fas fa-th-large"></i> الإدارة العامة</h4>
            </div>

            <div class="col-md-3 mb-4">
                <a href="{{ route('sales-invoices.index') }}" class="card text-decoration-none text-dark h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-file-invoice-dollar fa-2x text-info mb-3"></i>
                        <h6>فواتير المبيعات</h6>
                    </div>
                </a>
            </div>
            <!-- يمكن إضافة المزيد من البطاقات هنا لباقي الأقسام -->
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function updateOrderStatus(orderId, status) {
            if (confirm('هل أنت متأكد من تحديث حالة الطلب؟')) {
                fetch(`{{ url('online-store/dashboard/orders') }}/${orderId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ status: status })
                })
                .then(response => {
                    if (response.ok) {
                        return response.json();
                    } else {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                })
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('حدث خطأ أثناء تحديث الحالة: ' + (data.message || 'خطأ غير معروف'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('حدث خطأ أثناء تحديث الحالة: ' + error.message);
                });
            }
        }
    </script>
</body>
</html>
