@extends('layouts.hr')

@section('title', 'لوحة التحكم الإدارية')
@section('header', 'نظرة عامة على الموارد البشرية')

@section('content')
<div class="row g-4">
    <!-- كروت الإحصائيات -->
    <div class="col-md-3">
        <div class="card bg-primary text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">إجمالي العهد النشطة</h6>
                    <h2 class="mb-0 fw-bold">124</h2>
                </div>
                <i class="bi bi-box-seam fs-1"></i>
            </div>
            <a href="{{ route('hr.allowances.index') }}" class="text-white text-decoration-none mt-2 small">عرض التفاصيل <i class="bi bi-arrow-left"></i></a>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">طلبات السلف المعلقة</h6>
                    <h2 class="mb-0 fw-bold">8</h2>
                </div>
                <i class="bi bi-wallet2 fs-1"></i>
            </div>
            <a href="{{ route('hr.advances.index') }}" class="text-white text-decoration-none mt-2 small">عرض الطلبات <i class="bi bi-arrow-left"></i></a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-dark p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">مستندات قاربت على الانتهاء</h6>
                    <h2 class="mb-0 fw-bold">15</h2>
                </div>
                <i class="bi bi-exclamation-triangle fs-1"></i>
            </div>
            <a href="/hr/documents/expiring" class="text-dark text-decoration-none mt-2 small">مراجعة الآن <i class="bi bi-arrow-left"></i></a>
        </div>
    </div>
</div>

<!-- إضافة جداول مختصرة أو رسوم بيانية هنا -->
@endsection