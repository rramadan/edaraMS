<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إعدادات المتجر - نظام إدارة المبيعات</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .settings-section { margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid #e9ecef; }
        .settings-section:last-child { border-bottom: none; }
        .settings-section h4 { color: #495057; }
        .form-check-input:checked { background-color: #0d6efd; border-color: #0d6efd; }
        .nav-tabs .nav-link { color: #6c757d; }
        .nav-tabs .nav-link.active { color: #0d6efd; font-weight: bold; border-color: #dee2e6 #dee2e6 #fff; }
        .tab-content { padding-top: 1.5rem; }
    </style>
</head>
<body>
    @php
        $settings = $settings ?? [];
        if (is_string($settings)) {
            $settings = json_decode($settings, true) ?? [];
        }
    @endphp
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}"><i class="fas fa-cube"></i> نظام الإدارة</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('online-store.dashboard') }}">لوحة التحكم</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('online-store.settings') }}">إعدادات المتجر</a></li>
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

    <!-- Main Content -->
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-cogs me-2"></i> إعدادات المتجر الإلكتروني</h5>
                    </div>
                    <div class="card-body p-4">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('online-store.settings.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true"><i class="fas fa-store me-1"></i> إعدادات عامة</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="products-inventory-tab" data-bs-toggle="tab" data-bs-target="#products-inventory" type="button" role="tab" aria-controls="products-inventory" aria-selected="false"><i class="fas fa-boxes-stacked me-1"></i> المنتجات والمخزون</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="customers-delivery-tab" data-bs-toggle="tab" data-bs-target="#customers-delivery" type="button" role="tab" aria-controls="customers-delivery" aria-selected="false"><i class="fas fa-truck-fast me-1"></i> العملاء والتوصيل</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="payment-notifications-tab" data-bs-toggle="tab" data-bs-target="#payment-notifications" type="button" role="tab" aria-controls="payment-notifications" aria-selected="false"><i class="fas fa-credit-card me-1"></i> الدفع والإشعارات</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="design-security-tab" data-bs-toggle="tab" data-bs-target="#design-security" type="button" role="tab" aria-controls="design-security" aria-selected="false"><i class="fas fa-palette me-1"></i> التصميم والأمان</button>
                                </li>
                            </ul>

                            <!-- Tab content -->
                            <div class="tab-content" id="settingsTabsContent">
                                <!-- General Settings Tab -->
                                <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                                    <div class="settings-section">
                                        <h4><i class="fas fa-toggle-on text-primary me-2"></i>حالة المتجر</h4>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="is_active" value="0">
                                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ (old('is_active', $settings['is_active'] ?? true)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_active">تفعيل المتجر الإلكتروني (إظهار للعملاء)</label>
                                        </div>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="maintenance_mode" value="0">
                                            <input class="form-check-input" type="checkbox" id="maintenance_mode" name="maintenance_mode" value="1" {{ (old('maintenance_mode', $settings['maintenance_mode'] ?? false)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="maintenance_mode">تفعيل وضع الصيانة</label>
                                        </div>
                                    </div>

                                    <div class="settings-section">
                                        <h4><i class="fas fa-info-circle text-primary me-2"></i>المعلومات الأساسية</h4>
                                        <div class="row g-3 mt-2">
                                            <div class="col-md-6">
                                                <label for="store_name" class="form-label">اسم المتجر</label>
                                                <input type="text" class="form-control" id="store_name" name="store_name" value="{{ old('store_name', $shop->name) }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="store_slug" class="form-label">رابط المتجر (Slug)</label>
                                                <input type="text" class="form-control" id="store_slug" name="store_slug" value="{{ old('store_slug', $shop->slug) }}" dir="ltr">
                                                <div class="form-text">يستخدم في رابط المتجر. مثال: store.com/store/<b>my-shop</b></div>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="store_logo" class="form-label">لوجو المتجر</label>
                                                <input type="file" class="form-control" id="store_logo" name="store_logo">
                                                @if($shop->logo)
                                                    <div class="mt-2">
                                                        <img src="{{ asset('storage/' . $shop->logo) }}" alt="Store Logo" class="img-thumbnail" style="max-height: 100px;">
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="col-md-6">
                                                <label for="store_email" class="form-label">البريد الإلكتروني للتواصل</label>
                                                <input type="email" class="form-control" id="store_email" name="store_email" value="{{ old('store_email', $settings['store_email'] ?? '') }}">
                                            </div>
                                            <div class="col-12">
                                                <label for="store_description" class="form-label">وصف مختصر للمتجر</label>
                                                <textarea class="form-control" id="store_description" name="store_description" rows="3">{{ old('store_description', $settings['store_description'] ?? '') }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="settings-section">
                                        <h4><i class="fas fa-globe text-primary me-2"></i>الإعدادات الإقليمية</h4>
                                        <div class="row g-3 mt-2">
                                            <div class="col-md-4">
                                                <label for="language" class="form-label">لغة المتجر</label>
                                                <select class="form-select" id="language" name="language">
                                                    <option value="ar" {{ (old('language', $settings['language'] ?? 'ar') == 'ar') ? 'selected' : '' }}>العربية</option>
                                                    <option value="en" {{ (old('language', $settings['language'] ?? 'ar') == 'en') ? 'selected' : '' }}>English</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="currency" class="form-label">العملة</label>
                                                <input type="text" class="form-control" id="currency" name="currency" value="{{ old('currency', $settings['currency'] ?? 'جنية') }}">
                                                <div class="form-text">مثال: جنية, USD</div>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="geo_region" class="form-label">المنطقة الجغرافية</label>
                                                <input type="text" class="form-control" id="geo_region" name="geo_region" value="{{ old('geo_region', $settings['geo_region'] ?? 'Saudi Arabia') }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="settings-section">
                                        <h4><i class="fas fa-shopping-cart text-primary me-2"></i>إعدادات الطلبات</h4>
                                        <div class="row g-3 mt-2">
                                            <div class="col-md-6">
                                                <label for="minimum_order_amount" class="form-label">الحد الأدنى للطلب</label>
                                                <input type="number" step="0.01" class="form-control" id="minimum_order_amount" name="minimum_order_amount" value="{{ old('minimum_order_amount', $settings['minimum_order_amount'] ?? '0') }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="order_preparation_time" class="form-label">وقت تجهيز الطلب</label>
                                                <input type="text" class="form-control" id="order_preparation_time" name="order_preparation_time" value="{{ old('order_preparation_time', $settings['order_preparation_time'] ?? '24 ساعة') }}">
                                                <div class="form-text">مثال: 2-4 ساعات, 1 يوم عمل</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Products & Inventory Tab -->
                                <div class="tab-pane fade" id="products-inventory" role="tabpanel" aria-labelledby="products-inventory-tab">
                                    <div class="settings-section">
                                        <h4><i class="fas fa-eye text-primary me-2"></i>عرض المنتجات</h4>
                                        <div class="row g-3 mt-2">
                                            <div class="col-md-6">
                                                <label for="default_product_sort" class="form-label">الترتيب الافتراضي للمنتجات</label>
                                                <select class="form-select" id="default_product_sort" name="default_product_sort">
                                                    <option value="latest" {{ (old('default_product_sort', $settings['default_product_sort'] ?? 'latest') == 'latest') ? 'selected' : '' }}>الأحدث</option>
                                                    <option value="price_asc" {{ (old('default_product_sort', $settings['default_product_sort'] ?? 'latest') == 'price_asc') ? 'selected' : '' }}>الأقل سعرًا</option>
                                                    <option value="price_desc" {{ (old('default_product_sort', $settings['default_product_sort'] ?? 'latest') == 'price_desc') ? 'selected' : '' }}>الأعلى سعرًا</option>
                                                    <option value="best_selling" {{ (old('default_product_sort', $settings['default_product_sort'] ?? 'latest') == 'best_selling') ? 'selected' : '' }}>الأكثر مبيعًا</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="hide_out_of_stock" value="0">
                                            <input class="form-check-input" type="checkbox" id="hide_out_of_stock" name="hide_out_of_stock" value="1" {{ (old('hide_out_of_stock', $settings['hide_out_of_stock'] ?? false)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="hide_out_of_stock">إخفاء المنتجات غير المتوفرة تلقائيًا</label>
                                        </div>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="display_price_with_tax" value="0">
                                            <input class="form-check-input" type="checkbox" id="display_price_with_tax" name="display_price_with_tax" value="1" {{ (old('display_price_with_tax', $settings['display_price_with_tax'] ?? false)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="display_price_with_tax">عرض السعر شامل الضريبة</label>
                                        </div>
                                    </div>

                                    <div class="settings-section">
                                        <h4><i class="fas fa-warehouse text-primary me-2"></i>المخزون والطلبات</h4>
                                        <div class="row g-3 mt-2">
                                            <div class="col-md-6">
                                                <label for="inventory_model" class="form-label">نموذج المخزون</label>
                                                <select class="form-select" id="inventory_model" name="inventory_model">
                                                    <option value="unified" {{ (old('inventory_model', $settings['inventory_model'] ?? 'unified') == 'unified') ? 'selected' : '' }}>مخزون موحد لكل الفروع</option>
                                                    <option value="per_branch" {{ (old('inventory_model', $settings['inventory_model'] ?? 'unified') == 'per_branch') ? 'selected' : '' }}>مخزون منفصل لكل فرع</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="deduct_stock_on" class="form-label">خصم الكمية من المخزون عند</label>
                                                <select class="form-select" id="deduct_stock_on" name="deduct_stock_on">
                                                    <option value="order_creation" {{ (old('deduct_stock_on', $settings['deduct_stock_on'] ?? 'order_creation') == 'order_creation') ? 'selected' : '' }}>إنشاء الطلب</option>
                                                    <option value="payment_confirmation" {{ (old('deduct_stock_on', $settings['deduct_stock_on'] ?? 'order_creation') == 'payment_confirmation') ? 'selected' : '' }}>تأكيد الدفع</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="allow_backorders" value="0">
                                            <input class="form-check-input" type="checkbox" id="allow_backorders" name="allow_backorders" value="1" {{ (old('allow_backorders', $settings['allow_backorders'] ?? false)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="allow_backorders">السماح بالطلب في حالة نفاد المخزون (Backorder)</label>
                                        </div>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="auto_disable_on_zero_stock" value="0">
                                            <input class="form-check-input" type="checkbox" id="auto_disable_on_zero_stock" name="auto_disable_on_zero_stock" value="1" {{ (old('auto_disable_on_zero_stock', $settings['auto_disable_on_zero_stock'] ?? true)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="auto_disable_on_zero_stock">إيقاف المنتج تلقائيًا عند نفاد الكمية</label>
                                        </div>
                                    </div>

                                    <div class="settings-section">
                                        <h4><i class="fas fa-tags text-primary me-2"></i>سلة المشتريات والخصومات</h4>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="enable_coupons" value="0">
                                            <input class="form-check-input" type="checkbox" id="enable_coupons" name="enable_coupons" value="1" {{ (old('enable_coupons', $settings['enable_coupons'] ?? true)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="enable_coupons">تفعيل كوبونات الخصم</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Customers & Delivery Tab -->
                                <div class="tab-pane fade" id="customers-delivery" role="tabpanel" aria-labelledby="customers-delivery-tab">
                                    <div class="settings-section">
                                        <h4><i class="fas fa-user-cog text-primary me-2"></i>حسابات العملاء</h4>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="allow_registration" value="0">
                                            <input class="form-check-input" type="checkbox" id="allow_registration" name="allow_registration" value="1" {{ (old('allow_registration', $settings['allow_registration'] ?? true)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="allow_registration">السماح للعملاء بإنشاء حساب جديد</label>
                                        </div>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="require_login_to_order" value="0">
                                            <input class="form-check-input" type="checkbox" id="require_login_to_order" name="require_login_to_order" value="1" {{ (old('require_login_to_order', $settings['require_login_to_order'] ?? false)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="require_login_to_order">إلزام العميل بتسجيل الدخول لإتمام الطلب</label>
                                        </div>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="enable_otp_verification" value="0">
                                            <input class="form-check-input" type="checkbox" id="enable_otp_verification" name="enable_otp_verification" value="1" {{ (old('enable_otp_verification', $settings['enable_otp_verification'] ?? true)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="enable_otp_verification">تفعيل التحقق عبر OTP عند تسجيل حساب جديد</label>
                                        </div>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="allow_multiple_addresses" value="0">
                                            <input class="form-check-input" type="checkbox" id="allow_multiple_addresses" name="allow_multiple_addresses" value="1" {{ (old('allow_multiple_addresses', $settings['allow_multiple_addresses'] ?? true)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="allow_multiple_addresses">السماح للعميل بحفظ عدة عناوين توصيل</label>
                                        </div>
                                    </div>

                                    <div class="settings-section">
                                        <h4><i class="fas fa-shipping-fast text-primary me-2"></i>أنواع الطلبات والتوصيل</h4>
                                        <p class="text-muted">حدد أنواع الطلبات المتاحة في متجرك.</p>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="order_type_delivery" value="0">
                                            <input class="form-check-input" type="checkbox" id="order_type_delivery" name="order_type_delivery" value="1" {{ (old('order_type_delivery', $settings['order_type_delivery'] ?? true)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="order_type_delivery">تفعيل طلبات التوصيل</label>
                                        </div>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="order_type_pickup" value="0">
                                            <input class="form-check-input" type="checkbox" id="order_type_pickup" name="order_type_pickup" value="1" {{ (old('order_type_pickup', $settings['order_type_pickup'] ?? true)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="order_type_pickup">تفعيل الاستلام من الفرع</label>
                                        </div>
                                        <div class="mt-4">
                                            <label for="delivery_zones" class="form-label">مناطق التوصيل وتكلفتها</label>
                                            <textarea class="form-control" id="delivery_zones" name="delivery_zones" rows="4" dir="ltr">{{ old('delivery_zones', $settings['delivery_zones'] ?? '') }}</textarea>
                                            <div class="form-text">أدخل المناطق بصيغة JSON. مثال: [{"zone": "Riyadh", "cost": 25}, {"zone": "Jeddah", "cost": 35}]</div>
                                        </div>
                                        <div class="row g-3 mt-2">
                                            <div class="col-md-6">
                                                <label for="allow_order_cancellation_within" class="form-label">السماح بإلغاء الطلب خلال (بالدقائق)</label>
                                                <input type="number" class="form-control" id="allow_order_cancellation_within" name="allow_order_cancellation_within" value="{{ old('allow_order_cancellation_within', $settings['allow_order_cancellation_within'] ?? '60') }}">
                                                <div class="form-text">ضع 0 لعدم السماح بالإلغاء.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment & Notifications Tab -->
                                <div class="tab-pane fade" id="payment-notifications" role="tabpanel" aria-labelledby="payment-notifications-tab">
                                    <div class="settings-section">
                                        <h4><i class="fas fa-money-check-alt text-primary me-2"></i>طرق الدفع</h4>
                                        <p class="text-muted">قم بتفعيل طرق الدفع التي ترغب بتوفيرها للعملاء.</p>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="payment_method_cod" value="0">
                                            <input class="form-check-input" type="checkbox" id="payment_method_cod" name="payment_method_cod" value="1" {{ (old('payment_method_cod', $settings['payment_method_cod'] ?? true)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="payment_method_cod">الدفع عند الاستلام (COD)</label>
                                        </div>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="payment_method_card" value="0">
                                            <input class="form-check-input" type="checkbox" id="payment_method_card" name="payment_method_card" value="1" {{ (old('payment_method_card', $settings['payment_method_card'] ?? false)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="payment_method_card">بطاقات بنكية (Visa, MasterCard)</label>
                                        </div>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="payment_method_wallet" value="0">
                                            <input class="form-check-input" type="checkbox" id="payment_method_wallet" name="payment_method_wallet" value="1" {{ (old('payment_method_wallet', $settings['payment_method_wallet'] ?? false)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="payment_method_wallet">محافظ إلكترونية (Apple Pay)</label>
                                        </div>
                                        <div class="mt-4">
                                            <label for="payment_gateways" class="form-label">إعدادات بوابات الدفع</label>
                                            <textarea class="form-control" id="payment_gateways" name="payment_gateways" rows="4" dir="ltr">{{ old('payment_gateways', $settings['payment_gateways'] ?? '') }}</textarea>
                                            <div class="form-text">أدخل إعدادات الربط بصيغة JSON. (مثال: مفاتيح API لـ Stripe أو Moyasar)</div>
                                        </div>
                                    </div>

                                    <div class="settings-section">
                                        <h4><i class="fas fa-bell text-primary me-2"></i>إعدادات الإشعارات</h4>
                                        <p class="text-muted">إشعارات العميل</p>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="notify_customer_on_order_creation" value="0">
                                            <input class="form-check-input" type="checkbox" id="notify_customer_on_order_creation" name="notify_customer_on_order_creation" value="1" {{ (old('notify_customer_on_order_creation', $settings['notify_customer_on_order_creation'] ?? true)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="notify_customer_on_order_creation">إشعار العميل عند إنشاء طلب جديد</label>
                                        </div>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="notify_customer_on_status_change" value="0">
                                            <input class="form-check-input" type="checkbox" id="notify_customer_on_status_change" name="notify_customer_on_status_change" value="1" {{ (old('notify_customer_on_status_change', $settings['notify_customer_on_status_change'] ?? true)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="notify_customer_on_status_change">إشعار العميل عند تغيير حالة الطلب</label>
                                        </div>
                                        <p class="text-muted mt-4">إشعارات الإدارة</p>
                                        <div class="form-check form-switch mt-3">
                                            <input type="hidden" name="notify_admin_on_new_order" value="0">
                                            <input class="form-check-input" type="checkbox" id="notify_admin_on_new_order" name="notify_admin_on_new_order" value="1" {{ (old('notify_admin_on_new_order', $settings['notify_admin_on_new_order'] ?? true)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="notify_admin_on_new_order">إشعار الإدارة عند وصول طلب جديد</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Design & Security Tab -->
                                <div class="tab-pane fade" id="design-security" role="tabpanel" aria-labelledby="design-security-tab">
                                    <div class="settings-section">
                                        <h4><i class="fas fa-paint-brush text-primary me-2"></i>الشكل والتصميم</h4>
                                        <div class="row g-3 mt-2">
                                            <div class="col-md-6">
                                                <label for="theme" class="form-label">ثيم المتجر</label>
                                                <select class="form-select" id="theme" name="theme">
                                                    <option value="default" {{ (old('theme', $settings['theme'] ?? 'default') == 'default') ? 'selected' : '' }}>الافتراضي</option>
                                                    <option value="dark" {{ (old('theme', $settings['theme'] ?? 'default') == 'dark') ? 'selected' : '' }}>داكن</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="primary_color" class="form-label">اللون الأساسي</label>
                                                <input type="color" class="form-control form-control-color" id="primary_color" name="primary_color" value="{{ old('primary_color', $settings['primary_color'] ?? '#0d6efd') }}" title="اختر اللون الأساسي">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="product_view_layout" class="form-label">طريقة عرض المنتجات</label>
                                                <select class="form-select" id="product_view_layout" name="product_view_layout">
                                                    <option value="grid" {{ (old('product_view_layout', $settings['product_view_layout'] ?? 'grid') == 'grid') ? 'selected' : '' }}>شبكة (Grid)</option>
                                                    <option value="list" {{ (old('product_view_layout', $settings['product_view_layout'] ?? 'grid') == 'list') ? 'selected' : '' }}>قائمة (List)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="settings-section">
                                        <h4><i class="fas fa-user-shield text-primary me-2"></i>الأمان والمتقدم</h4>
                                        <div class="row g-3 mt-2">
                                            <div class="col-md-6">
                                                <label for="daily_order_limit" class="form-label">الحد الأقصى للطلبات اليومية</label>
                                                <input type="number" class="form-control" id="daily_order_limit" name="daily_order_limit" value="{{ old('daily_order_limit', $settings['daily_order_limit'] ?? '0') }}">
                                                <div class="form-text">ضع 0 لعدم وجود حد.</div>
                                            </div>
                                        </div>
                                        <div class="mt-4">
                                            <label for="close_store_schedule" class="form-label">أوقات عمل المتجر (للإغلاق التلقائي)</label>
                                            <textarea class="form-control" id="close_store_schedule" name="close_store_schedule" rows="4" dir="ltr">{{ old('close_store_schedule', $settings['close_store_schedule'] ?? '') }}</textarea>
                                            <div class="form-text">أدخل الأوقات بصيغة JSON. مثال: {"sunday": {"open": "09:00", "close": "22:00"}, "friday": "closed"}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4 pt-4 border-top">
                                <button type="submit" class="btn btn-primary btn-lg px-5"><i class="fas fa-save me-2"></i> حفظ التغييرات</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
