@extends("layouts.app")

@section("title", "لوحة التحكم")

@section("header-title", "مرحبا بك في نظام ادارة المبيعات")

@section("header-subtitle", "ادارة محلك بكفاءة وسهولة")

@section("content")
    @php
        $user = auth()->user();
    @endphp

    <div class="container mt-5">
        <div class="row">
            @if($user->is_owner)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">ادارة المتجر الاكتروني</h5>
                        <p class="card-text">لوحة تحكم خاصة بالمتجر الاكتروني والطلبات.</p>
                        <a href="{{ route("online-store.dashboard") }}" class="btn btn-primary">ادارة المتجر</a>
                    </div>
                </div>
            </div>
            @endif

            <div class="col-md-4 mb-4">
                <div class="card border-danger">
                    <div class="card-body text-center" style="border-top: 4px solid #e91e63;">
                        <h5 class="card-title">ادارة النقل (برومبت)</h5>
                        <p class="card-text">ادارة السيارات والسائقين والرحلات</p>
                        <a href="{{ route("transport.dashboard") }}" class="btn btn-danger" style="background-color: #e91e63; border-color: #e91e63;">لوحة النقل</a>
                    </div>
                </div>
            </div>

            @if($user->is_owner)
            <div class="col-md-4 mb-4">
                <div class="card border-warning">
                    <div class="card-body text-center" style="border-top: 4px solid #795548;">
                        <h5 class="card-title">☕ ادارة الكافيه</h5>
                        <p class="card-text">نقطة البيع والطاولات والوصفات</p>
                        <a href="{{ route("cafe.index") }}" class="btn" style="background-color: #795548; border-color: #795548; color: #fff;">لوحة الكافيه</a>
                    </div>
                </div>
            </div>
            @endif

            @if($user->is_owner)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">ادارة المحلات والفروع</h5>
                        <p class="card-text">اضافة وتعديل وحذف المحلات والفروع</p>
                        <a href="{{ route("shops.index") }}" class="btn btn-primary">ادارة المحلات</a>
                    </div>
                </div>
            </div>
            @endif

            @if($user->is_owner)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">الموردين</h5>
                        <p class="card-text">ادارة بيانات الموردين</p>
                        <a href="{{ route("suppliers.index") }}" class="btn btn-primary">الموردين</a>
                    </div>
                </div>
            </div>
            @endif

            @if($user->is_owner)
            <div class="col-md-4 mb-4">
                <div class="card border-warning">
                    <div class="card-body text-center" style="border-top: 4px solid #ffc107;">
                        <h5 class="card-title">الخطابات</h5>
                        <p class="card-text">خطابات الايداع البنكي للموردين</p>
                        <a href="{{ route("suppliers.letters") }}" class="btn btn-warning" style="background-color: #ffc107; border-color: #ffc107; color: #000;">الخطابات</a>
                    </div>
                </div>
            </div>
            @endif

            @if($user->hasPermissionTo("manage_users"))
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">ادارة الموظفين</h5>
                        <p class="card-text">اضافة وتعديل الموظفين والصلاحيات</p>
                        <a href="{{ route("users.index") }}" class="btn btn-primary">ادارة الموظفين</a>
                    </div>
                </div>
            </div>
            @endif

            @if($user->hasPermissionTo("reports"))
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">التقارير</h5>
                        <p class="card-text">تقارير المبيعات والارباح</p>
                        <a href="{{ route("reports.index") }}" class="btn btn-primary">التقارير</a>
                    </div>
                </div>
            </div>
            @endif

            <div class="col-md-4 mb-4">
                <div class="card border-warning">
                    <div class="card-body text-center" style="border-top: 4px solid #ffc107;">
                        <h5 class="card-title">💰 إدارة المصروفات</h5>
                        <p class="card-text">تسجيل ومتابعة جميع المصروفات التشغيلية</p>
                        <a href="{{ route('expenses.dashboard') }}" class="btn btn-warning">لوحة المصروفات</a>
                    </div>
                </div>
            </div>
            

            @if($user->canViewHR() || $user->canManageHR())
            <div class="col-md-4 mb-4">
                <div class="card border-success">
                    <div class="card-body text-center" style="border-top: 4px solid #28a745;">
                        <h5 class="card-title">ادارة الموارد البشرية</h5>
                        <p class="card-text">ادارة الموظفين والرواتب والحضور</p>
                        <a href="{{ route("hr.dashboard") }}" class="btn btn-success">لوحة HR</a>
                    </div>
                </div>
            </div>
            @endif

            @if($user->is_owner)
            <!--<div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">الاعدادات</h5>
                        <p class="card-text">اعدادات النظام والمستخدمين</p>
                        <a href="{{ route('settings.index') }}" class="btn btn-primary">الاعدادات</a>
                    </div>
                </div>
            </div>-->
            @endif

            <div class="col-md-4 mb-4">
                <div class="card border-success">
                    <div class="card-body text-center" style="border-top: 4px solid #28a745;">
                        @php
                            $user = auth()->user();
                            $totalCustomers = $user->shop_id 
                                ? \App\Models\Customer::where('shop_id', $user->shop_id)->count()
                                : \App\Models\Customer::whereHas('shop', fn($q) => $q->where('user_id', $user->id))->count();
                        @endphp
                        <h5 class="card-title">👥 العملاء</h5>
                        <h3 class="mb-2">{{ number_format($totalCustomers) }}</h3>
                        <p class="card-text">إجمالي العملاء المسجلين</p>
                        <a href="{{ route('customers.index') }}" class="btn btn-success" style="background-color: #28a745; border-color: #28a745;">إدارة العملاء</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card border-info">
                    <div class="card-body text-center" style="border-top: 4px solid #17a2b8;">
                        <h5 class="card-title">فواتير البيع</h5>
                        <p class="card-text">ادارة فواتير البيع ومسحوبات العملاء</p>
                        <a href="{{ route("sales-invoices.index") }}" class="btn btn-info" style="background-color: #17a2b8; border-color: #17a2b8; color: #fff;">فواتير البيع</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card border-secondary">
                    <div class="card-body text-center" style="border-top: 4px solid #6c757d;">
                        <h5 class="card-title">مرتجعات المبيعات</h5>
                        <p class="card-text">ادارة مرتجعات المبيعات والفواتير</p>
                        <a href="{{ route("sales-returns.index") }}" class="btn btn-secondary" style="background-color: #6c757d; border-color: #6c757d;">مرتجعات المبيعات</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card border-dark">
                    <div class="card-body text-center" style="border-top: 4px solid #343a40;">
                        <h5 class="card-title">المخزون</h5>
                        <p class="card-text">ادارة المنتجات والمخزون</p>
                        <a href="{{ route("inventories.index") }}" class="btn btn-dark" style="background-color: #343a40; border-color: #343a40;">المخزون</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card border-primary">
                    <div class="card-body text-center" style="border-top: 4px solid #007bff;">
                        <h5 class="card-title">الفواتير</h5>
                        <p class="card-text">ادارة فواتير المشتريات والموردين</p>
                        <a href="{{ route("invoices.index") }}" class="btn btn-primary">الفواتير</a>
                    </div>
                </div>
            </div>
        </div>
    </div>  
@endsection
