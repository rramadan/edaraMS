@extends('layouts.app')

@section('title', 'إدارة الكافيه')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-coffee">
                    <h3 class="mb-0"><i class="fas fa-coffee"></i> إدارة الكافيه</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- POS -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-cash-register fa-4x text-primary mb-3"></i>
                                    <h4>نقطة البيع (POS)</h4>
                                    <p class="text-muted">نظام بيع سريع مع دعم اللمس</p>
                                    <a href="{{ route('cafe.pos') }}" class="btn btn-primary">فتح POS</a>
                                </div>
                            </div>
                        </div>

                        <!-- Tables -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 border-success">
                                <div class="card-body text-center">
                                    <i class="fas fa-chair fa-4x text-success mb-3"></i>
                                    <h4>إدارة الطاولات</h4>
                                    <p class="text-muted">فتح حسابات طاولات - نقل - دمج</p>
                                    <a href="{{ route('cafe.tables') }}" class="btn btn-success">فتح الإدارة</a>
                                </div>
                            </div>
                        </div>

                        <!-- Recipes -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 border-info">
                                <div class="card-body text-center">
                                    <i class="fas fa-utensils fa-4x text-info mb-3"></i>
                                    <h4>الوصفات</h4>
                                    <p class="text-muted">تحديد مكونات المنتجات وحساب التكلفة</p>
                                    <a href="{{ route('cafe.recipes') }}" class="btn btn-info">فتح الإدارة</a>
                                </div>
                            </div>
                        </div>

                        <!-- Shifts -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 border-warning">
                                <div class="card-body text-center">
                                    <i class="fas fa-clock fa-4x text-warning mb-3"></i>
                                    <h4>الشيفتات</h4>
                                    <p class="text-muted">فتح وإغلاق شيفتات الكاشير</p>
                                    <a href="{{ route('cafe.shifts') }}" class="btn btn-warning">فتح الإدارة</a>
                                </div>
                            </div>
                        </div>

                        <!-- Kitchen -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 border-danger">
                                <div class="card-body text-center">
                                    <i class="fas fa-kitchen-set fa-4x text-danger mb-3"></i>
                                    <h4>طلبات المطبخ</h4>
                                    <p class="text-muted">عرض وإدارة طلبات المطبخ والبار</p>
                                    <a href="{{ route('cafe.kitchen') }}" class="btn btn-danger">فتح الإدارة</a>
                                </div>
                            </div>
                        </div>

                        <!-- Reports -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 border-secondary">
                                <div class="card-body text-center">
                                    <i class="fas fa-chart-bar fa-4x text-secondary mb-3"></i>
                                    <h4>التقارير</h4>
                                    <p class="text-muted">مبيعات - أرباح - استهلاك مواد</p>
                                    <a href="{{ route('cafe.reports') }}" class="btn btn-secondary">فتح التقارير</a>
                                </div>
                            </div>
                        </div>

                        <!-- Settings -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 border-dark">
                                <div class="card-body text-center">
                                    <i class="fas fa-cogs fa-4x text-dark mb-3"></i>
                                    <h4>الإعدادات</h4>
                                    <p class="text-muted">ضريبة - خدمة - طابعات - happy hour</p>
                                    <a href="{{ route('cafe.settings') }}" class="btn btn-dark">فتح الإعدادات</a>
                                </div>  
                            </div>  
                        </div>  
                    </div>  
                </div>  
            </div>  
        </div>  
    </div>  
</div>  
@endsection

@push('styles') 
<style>
.bg-coffee {
    background: linear-gradient(135deg, #6f4e37 0%, #8b6c4e 100%);
    color: white;
}
</style>    
@endpush
