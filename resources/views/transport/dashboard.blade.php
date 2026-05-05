
@extends('transport.layouts.main')

@section('title', 'لوحة التحكم - نظام النقل')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="bi bi-speedometer2 me-2"></i>
            لوحة تحكم نظام النقل
        </h2>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <!-- Vehicles Stats -->
    <div class="col-md-3">
        <div class="stat-card" style="border-left: 4px solid #3498db;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">إجمالي السيارات</div>
                    <div class="value">{{ $totalVehicles }}</div>
                    <div class="text-muted small">
                        <span class="text-success">{{ $activeVehicles }} نشطة</span>
                        @if($vehiclesInMaintenance > 0)
                            <span class="text-warning"> | {{ $vehiclesInMaintenance }} صيانة</span>
                        @endif
                    </div>
                </div>
                <div class="icon text-primary">
                    <i class="bi bi-car-front-fill"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Drivers Stats -->
    <div class="col-md-3">
        <div class="stat-card" style="border-left: 4px solid #27ae60;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">إجمالي السائقين</div>
                    <div class="value">{{ $totalDrivers }}</div>
                    <div class="text-muted small">
                        <span class="text-success">{{ $activeDrivers }} نشط</span>
                    </div>
                </div>
                <div class="icon text-success">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Trips Stats -->
    <div class="col-md-3">
        <div class="stat-card" style="border-left: 4px solid #9b59b6;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">إجمالي الرحلات</div>
                    <div class="value">{{ $totalTrips }}</div>
                    <div class="text-muted small">
                        <span class="text-info">{{ $activeTrips }} قيد التنفيذ</span>
                    </div>
                </div>
                <div class="icon" style="color: #9b59b6;">
                    <i class="bi bi-signpost-split"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Net Profit -->
    <div class="col-md-3">
        <div class="stat-card" style="border-left: 4px solid #e74c3c;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">صافي الربح الشهري</div>
                    <div class="value">{{ number_format($monthlyProfit, 2) }}</div>
                    <div class="text-muted small">ج.م</div>
                </div>
                <div class="icon text-danger">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Financial Summary -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-cash-stack me-2"></i>
                الملخص المالي للشهر الحالي
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-2 offset-md-1">
                        <div class="p-3">
                            <div class="text-muted small">النولون</div>
                            <div class="h4 text-success">{{ number_format($monthlyNolon, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="p-3">
                            <div class="text-muted small">الوقود</div>
                            <div class="h5 text-danger">- {{ number_format($monthlyFuel, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="p-3">
                            <div class="text-muted small">الكارتات</div>
                            <div class="h5 text-danger">- {{ number_format($monthlyTolls, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="p-3">
                            <div class="text-muted small">الغرامات</div>
                            <div class="h5 text-danger">- {{ number_format($monthlyFines, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="p-3">
                            <div class="text-muted small">الصيانة</div>
                            <div class="h5 text-danger">- {{ number_format($monthlyMaintenance, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alerts and Quick Actions -->
<div class="row">
    <!-- Upcoming Maintenance -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <i class="bi bi-wrench me-2"></i>
                صيانة مستقبلية قريبة
            </div>
            <div class="card-body">
                @if($upcomingMaintenance->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>السيارة</th>
                                    <th>التاريخ</th>
                                    <th>النوع</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($upcomingMaintenance as $maintenance)
                                    <tr>
                                        <td>{{ $maintenance->vehicle->plate_number ?? '-' }}</td>
                                        <td>{{ $maintenance->next_maintenance_date->format('Y-m-d') }}</td>
                                        <td>{{ $maintenance->maintenance_type }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">لا توجد صيانة مستقبلية</p>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Expiring Licenses -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <i class="bi bi-exclamation-triangle me-2"></i>
                رخص تقترب من الانتهاء
            </div>
            <div class="card-body">
                @if($expiringLicenses->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>السائق</th>
                                    <th>تاريخ الانتهاء</th>
                                    <th>الأيام المتبقية</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expiringLicenses as $driver)
                                    <tr>
                                        <td>{{ $driver->name }}</td>
                                        <td>{{ $driver->license_expiry_date->format('Y-m-d') }}</td>
                                        <td>
                                            @php
                                                $days = \Carbon\Carbon::now()->diffInDays($driver->license_expiry_date, false);
                                            @endphp
                                            <span class="badge bg-{{ $days <= 7 ? 'danger' : 'warning' }}">
                                                {{ $days }} يوم
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">لا توجد روش تقترب من الانتهاء</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning me-2"></i>
                إجراءات سريعة
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2">
                        <a href="{{ route('transport.vehicles.create') }}" class="btn btn-outline-primary w-100">
                            <i class="bi bi-plus-circle d-block mb-2"></i>
                            إضافة سيارة
                        </a>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('transport.drivers.create') }}" class="btn btn-outline-success w-100">
                            <i class="bi bi-person-plus d-block mb-2"></i>
                            إضافة سائق
                        </a>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('transport.trips.create') }}" class="btn btn-outline-purple w-100" style="color: #9b59b6; border-color: #9b59b6;">
                            <i class="bi bi-signpost-2 d-block mb-2"></i>
                            إنشاء رحلة
                        </a>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('transport.expenses.fuel.create') }}" class="btn btn-outline-warning w-100">
                            <i class="bi bi-fuel-pump d-block mb-2"></i>
                            تسجيل وقود
                        </a>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('transport.driver-accounts.index') }}" class="btn btn-outline-info w-100">
                            <i class="bi bi-wallet2 d-block mb-2"></i>
                            حسابات السائقين
                        </a>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('transport.reports.financial') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-bar-chart d-block mb-2"></i>
                            التقارير
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
