@extends("layouts.app")

@section("title", "الإعدادات")

@section("header-title", "إعدادات النظام والمستخدمين")

@section("header-subtitle", "تخصيص إعدادات النظام والمستخدم")

@section("content")
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" id="settingsTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="system-tab" data-bs-toggle="tab" href="#system" role="tab" aria-controls="system" aria-selected="true">
                                <i class="fas fa-cogs"></i> إعدادات النظام
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="user-tab" data-bs-toggle="tab" href="#user" role="tab" aria-controls="user" aria-selected="false">
                                <i class="fas fa-user"></i> إعدادات المستخدم
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <form action="{{ route('settings.update') }}" method="POST">
                        @csrf
                        
                        <div class="tab-content" id="settingsTabContent">
                            <!-- System Settings Tab -->
                            <div class="tab-pane fade show active" id="system" role="tabpanel" aria-labelledby="system-tab">
                                <h5 class="mb-4">إعدادات النظام العامة</h5>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="company_name">اسم الشركة</label>
                                            <input type="text" class="form-control" id="company_name" name="system_settings[company_name]" 
                                                   value="{{ old('system_settings.company_name', $systemSettings['company_name'] ?? '') }}">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="currency">العملة</label>
                                            <select class="form-control" id="currency" name="system_settings[currency]">
                                                <option value="EGP" {{ (old('system_settings.currency', $systemSettings['currency'] ?? 'EGP') == 'EGP') ? 'selected' : '' }}>جنيه مصري (EGP)</option>
                                                <option value="USD" {{ (old('system_settings.currency', $systemSettings['currency'] ?? 'EGP') == 'USD') ? 'selected' : '' }}>دولار أمريكي (USD)</option>
                                                <option value="EUR" {{ (old('system_settings.currency', $systemSettings['currency'] ?? 'EGP') == 'EUR') ? 'selected' : '' }}>يورو (EUR)</option>
                                                <option value="SAR" {{ (old('system_settings.currency', $systemSettings['currency'] ?? 'EGP') == 'SAR') ? 'selected' : '' }}>ريال سعودي (SAR)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tax_rate">معدل الضريبة (%)</label>
                                            <input type="number" step="0.01" class="form-control" id="tax_rate" name="system_settings[tax_rate]" 
                                                   value="{{ old('system_settings.tax_rate', $systemSettings['tax_rate'] ?? 0) }}">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="language">اللغة</label>
                                            <select class="form-control" id="language" name="system_settings[language]">
                                                <option value="ar" {{ (old('system_settings.language', $systemSettings['language'] ?? 'ar') == 'ar') ? 'selected' : '' }}>العربية</option>
                                                <option value="en" {{ (old('system_settings.language', $systemSettings['language'] ?? 'ar') == 'en') ? 'selected' : '' }}>English</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <h6 class="mt-4 mb-3">معلومات التواصل</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">البريد الإلكتروني</label>
                                            <input type="email" class="form-control" id="email" name="system_settings[email]" 
                                                   value="{{ old('system_settings.email', $systemSettings['email'] ?? '') }}">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="phone">رقم الهاتف</label>
                                            <input type="text" class="form-control" id="phone" name="system_settings[phone]" 
                                                   value="{{ old('system_settings.phone', $systemSettings['phone'] ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="address">العنوان</label>
                                            <input type="text" class="form-control" id="address" name="system_settings[address]" 
                                                   value="{{ old('system_settings.address', $systemSettings['address'] ?? '') }}">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="working_hours">ساعات العمل</label>
                                            <input type="text" class="form-control" id="working_hours" name="system_settings[working_hours]" 
                                                   value="{{ old('system_settings.working_hours', $systemSettings['working_hours'] ?? '') }}" 
                                                   placeholder="مثال: الأحد - الخميس: 9:00 - 18:00">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- User Settings Tab -->
                            <div class="tab-pane fade" id="user" role="tabpanel" aria-labelledby="user-tab">
                                <h5 class="mb-4">إعدادات المستخدم الشخصية</h5>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="theme">المظهر</label>
                                            <select class="form-control" id="theme" name="user_settings[theme]">
                                                <option value="light" {{ (old('user_settings.theme', $userSettings['theme'] ?? 'light') == 'light') ? 'selected' : '' }}>فاتح</option>
                                                <option value="dark" {{ (old('user_settings.theme', $userSettings['theme'] ?? 'light') == 'dark') ? 'selected' : '' }}>داكن</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="notifications">الإشعارات</label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="email_notifications" name="user_settings[email_notifications]" 
                                                       value="1" {{ (old('user_settings.email_notifications', $userSettings['email_notifications'] ?? false)) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="email_notifications">
                                                    إشعارات البريد الإلكتروني
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="sms_notifications" name="user_settings[sms_notifications]" 
                                                       value="1" {{ (old('user_settings.sms_notifications', $userSettings['sms_notifications'] ?? false)) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="sms_notifications">
                                                    إشعارات الرسائل النصية
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="dashboard_layout">تخطيط لوحة التحكم</label>
                                            <select class="form-control" id="dashboard_layout" name="user_settings[dashboard_layout]">
                                                <option value="grid" {{ (old('user_settings.dashboard_layout', $userSettings['dashboard_layout'] ?? 'grid') == 'grid') ? 'selected' : '' }}>شبكة</option>
                                                <option value="list" {{ (old('user_settings.dashboard_layout', $userSettings['dashboard_layout'] ?? 'grid') == 'list') ? 'selected' : '' }}>قائمة</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="items_per_page">عدد العناصر في الصفحة</label>
                                            <select class="form-control" id="items_per_page" name="user_settings[items_per_page]">
                                                <option value="10" {{ (old('user_settings.items_per_page', $userSettings['items_per_page'] ?? 10) == 10) ? 'selected' : '' }}>10</option>
                                                <option value="25" {{ (old('user_settings.items_per_page', $userSettings['items_per_page'] ?? 10) == 25) ? 'selected' : '' }}>25</option>
                                                <option value="50" {{ (old('user_settings.items_per_page', $userSettings['items_per_page'] ?? 10) == 50) ? 'selected' : '' }}>50</option>
                                                <option value="100" {{ (old('user_settings.items_per_page', $userSettings['items_per_page'] ?? 10) == 100) ? 'selected' : '' }}>100</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> حفظ الإعدادات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection