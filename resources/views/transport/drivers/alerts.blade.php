@extends('transport.layouts.main')

@section('title', 'تنبيهات السائق')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-exclamation-triangle me-2"></i>تنبيهات السائق: {{ $driver->name }}</h2>
    <div>
        <a href="{{ route('transport.drivers.show', $driver->id) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-right me-1"></i> العودة لتفاصيل السائق
        </a>
    </div>
</div>

<!-- Driver Info Summary -->
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-person-badge me-2"></i>معلومات السائق
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <strong>الاسم:</strong> {{ $driver->name }}
            </div>
            <div class="col-md-3">
                <strong>رقم الهاتف:</strong> {{ $driver->phone_number }}
            </div>
            <div class="col-md-3">
                <strong>رقم الرخصة:</strong> {{ $driver->license_number }}
            </div>
            <div class="col-md-3">
                <strong>الحالة:</strong>
                @if($driver->status == 'نشط')
                    <span class="badge bg-success">نشط</span>
                @else
                    <span class="badge bg-secondary">{{ $driver->status }}</span>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Alerts Section -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-bell me-2"></i>التنبيهات
    </div>
    <div class="card-body">
        @if(count($alerts) > 0)
            <div class="alert-section">
                @foreach($alerts as $alert)
                    <div class="alert alert-{{ $alert['type'] }} alert-card d-flex align-items-center mb-3" role="alert">
                        <i class="bi bi-{{ $alert['icon'] }} me-2 fs-4"></i>
                        <div>
                            {{ $alert['message'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-check-circle text-success fs-1"></i>
                <p class="mt-3 text-muted">لا توجد تنبيهات للسائق</p>
            </div>
        @endif
    </div>
</div>

<!-- Quick Actions -->
<div class="card mt-4">
    <div class="card-header">
        <i class="bi bi-lightning me-2"></i>إجراءات سريعة
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-2">
                <a href="{{ route('transport.drivers.edit', $driver->id) }}" class="btn btn-primary w-100">
                    <i class="bi bi-pencil me-1"></i> تعديل بيانات السائق
                </a>
            </div>
            <div class="col-md-4 mb-2">
                <a href="{{ route('transport.driver-accounts.show', $driver->id) }}" class="btn btn-success w-100">
                    <i class="bi bi-wallet2 me-1"></i> عرض حساب السائق
                </a>
            </div>
            <div class="col-md-4 mb-2">
                <a href="{{ route('transport.drivers.index') }}" class="btn btn-secondary w-100">
                    <i class="bi bi-list me-1"></i> قائمة السائقين
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
