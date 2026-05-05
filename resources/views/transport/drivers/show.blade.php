@extends('transport.layouts.main')

@section('title', 'تفاصيل السائق')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-badge me-2"></i>تفاصيل السائق: {{ $driver->name }}</h2>
    <div>
        <a href="{{ route('transport.drivers.edit', $driver->id) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> تعديل
        </a>
        <a href="{{ route('transport.drivers.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-right me-1"></i> العودة للقائمة
        </a>
    </div>
</div>

<!-- Driver Info -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>معلومات السائق
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>الاسم:</strong></td>
                        <td>{{ $driver->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>رقم الهاتف:</strong></td>
                        <td>{{ $driver->phone_number }}</td>
                    </tr>
                    <tr>
                        <td><strong>رقم الرخصة:</strong></td>
                        <td>{{ $driver->license_number }}</td>
                    </tr>
                    <tr>
                        <td><strong>نوع الرخصة:</strong></td>
                        <td>{{ $driver->license_type ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>تاريخ انتهاء الرخصة:</strong></td>
                        <td>
                            @if($driver->license_expiry_date)
                                @php
                                    $days = \Carbon\Carbon::now()->diffInDays($driver->license_expiry_date, false);
                                @endphp
                                {{ $driver->license_expiry_date->format('Y-m-d') }}
                                @if($days <= 30)
                                    <span class="badge bg-{{ $days <= 7 ? 'danger' : 'warning' }}">
                                        {{ $days <= 0 ? 'منتهية' : 'متبقي ' . $days . ' يوم' }}
                                    </span>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>نسبة العمولة:</strong></td>
                        <td>{{ $driver->commission_rate ? $driver->commission_rate . '%' : '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>الراتب:</strong></td>
                        <td>{{ $driver->salary ? number_format($driver->salary, 2) : '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>الفرع:</strong></td>
                        <td>{{ $driver->branch->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>الحالة:</strong></td>
                        <td>
                            @if($driver->status == 'نشط')
                                <span class="badge bg-success">نشط</span>
                            @elseif($driver->status == 'في إجازة')
                                <span class="badge bg-info">في إجازة</span>
                            @elseif($driver->status == 'موقوف')
                                <span class="badge bg-danger">موقوف</span>
                            @else
                                <span class="badge bg-secondary">غير نشط</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Financial Summary -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-cash-stack me-2"></i>الملخص المالي
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small">إجمالي الرحلات</div>
                            <div class="h4">{{ $totalTrips }}</div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-success bg-opacity-10 rounded">
                            <div class="text-muted small">إجمالي النولون</div>
                            <div class="h4 text-success">{{ number_format($totalNolon, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-danger bg-opacity-10 rounded">
                            <div class="text-muted small">إجمالي الغرامات</div>
                            <div class="h5 text-danger">- {{ number_format($totalFines, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-primary bg-opacity-10 rounded">
                            <div class="text-muted small">نصيب السائق</div>
                            <div class="h4 text-primary">{{ number_format($driverShare, 2) }}</div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="d-grid gap-2">
                    <a href="{{ route('transport.driver-accounts.show', $driver->id) }}" class="btn btn-success">
                        <i class="bi bi-wallet2 me-1"></i> عرض حساب السائق
                    </a>
                    <a href="{{ route('transport.drivers.alerts', $driver->id) }}" class="btn btn-warning">
                        <i class="bi bi-exclamation-triangle me-1"></i> التنبيهات
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Active Custody -->
@if($activeCustody)
<div class="card mb-4 border-warning">
    <div class="card-header bg-warning text-dark">
        <i class="bi bi-exclamation-circle me-2"></i>عهدة مفتوحة
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <strong>المبلغ:</strong> {{ number_format($activeCustody->amount, 2) }} ج.م
            </div>
            <div class="col-md-4">
                <strong>المصروف:</strong> {{ number_format($activeCustody->amount - $activeCustody->remaining_amount, 2) }} ج.م
            </div>
            <div class="col-md-4">
                <strong>المتبقي:</strong> {{ number_format($activeCustody->remaining_amount, 2) }} ج.م
            </div>
        </div>
    </div>
</div>
@endif

<!-- Pending Fines -->
@if($pendingFines->count() > 0)
<div class="card mb-4 border-danger">
    <div class="card-header bg-danger text-white">
        <i class="bi bi-exclamation-triangle me-2"></i>غرامات غير مسددة
    </div>
    <div class="card-body">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>النوع</th>
                    <th>القيمة</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingFines as $fine)
                    <tr>
                        <td>{{ $fine->fine_date->format('Y-m-d') }}</td>
                        <td>{{ $fine->fine_type }}</td>
                        <td>{{ number_format($fine->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Recent Trips -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-signpost-split me-2"></i>آخر الرحلات
    </div>
    <div class="card-body">
        @if($recentTrips->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>رقم الرحلة</th>
                            <th>التاريخ</th>
                            <th>السيارة</th>
                            <th>النولون</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTrips as $trip)
                            <tr>
                                <td>{{ $trip->id }}</td>
                                <td>{{ $trip->start_date->format('Y-m-d') }}</td>
                                <td>{{ $trip->vehicle->plate_number ?? '-' }}</td>
                                <td>{{ number_format($trip->trip_cost, 2) }}</td>
                                <td>
                                    @if($trip->status == 'مكتملة')
                                        <span class="badge bg-success">مكتملة</span>
                                    @elseif($trip->status == 'قيد التنفيذ')
                                        <span class="badge bg-warning">قيد التنفيذ</span>
                                    @else
                                        <span class="badge bg-secondary">ملغاة</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center">لا توجد رحلات</p>
        @endif
    </div>
</div>
@endsection
