@extends('transport.layouts.main')

@section('title', 'تفاصيل السيارة')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-car-front me-2"></i>تفاصيل السيارة: {{ $vehicle->plate_number }}</h2>
    <div>
        <a href="{{ route('transport.vehicles.edit', $vehicle->id) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> تعديل
        </a>
        <a href="{{ route('transport.vehicles.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-right me-1"></i> العودة للقائمة
        </a>
    </div>
</div>

<!-- Vehicle Info -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>معلومات السيارة
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>رقم اللوحة:</strong></td>
                        <td>{{ $vehicle->plate_number }}</td>
                    </tr>
                    <tr>
                        <td><strong>النوع:</strong></td>
                        <td>{{ $vehicle->type }}</td>
                    </tr>
                    <tr>
                        <td><strong>الموديل:</strong></td>
                        <td>{{ $vehicle->model ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>السنة:</strong></td>
                        <td>{{ $vehicle->year ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>رقم الشاسيه:</strong></td>
                        <td>{{ $vehicle->chassis_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>السعة:</strong></td>
                        <td>{{ $vehicle->load_capacity ? $vehicle->load_capacity . ' طن' : '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>الفرع:</strong></td>
                        <td>{{ $vehicle->branch->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>الحالة:</strong></td>
                        <td>
                            @if($vehicle->status == 'نشطة')
                                <span class="badge bg-success">نشطة</span>
                            @elseif($vehicle->status == 'صيانة')
                                <span class="badge bg-warning">صيانة</span>
                            @else
                                <span class="badge bg-secondary">موقوفة</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>عداد المسافة:</strong></td>
                        <td>{{ number_format($vehicle->current_km ?? 0) }} كم</td>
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
                            <div class="text-muted small">إجمالي الوقود</div>
                            <div class="h5 text-danger">- {{ number_format($totalFuel, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-warning bg-opacity-10 rounded">
                            <div class="text-muted small">إجمالي الكارتات</div>
                            <div class="h5 text-warning">- {{ number_format($totalTolls, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-danger bg-opacity-10 rounded">
                            <div class="text-muted small">إجمالي الغرامات</div>
                            <div class="h5 text-danger">- {{ number_format($totalFines, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-info bg-opacity-10 rounded">
                            <div class="text-muted small">إجمالي الصيانة</div>
                            <div class="h5 text-info">- {{ number_format($totalMaintenance, 2) }}</div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="text-center">
                    <div class="text-muted small">صافي الربح</div>
                    <div class="h3 {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ number_format($netProfit, 2) }} ج.م
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Trips -->
<div class="card mb-4">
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
                            <th>السائق</th>
                            <th>النولون</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTrips as $trip)
                            <tr>
                                <td>{{ $trip->id }}</td>
                                <td>{{ $trip->start_date->format('Y-m-d') }}</td>
                                <td>{{ $trip->driver->name ?? '-' }}</td>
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

<!-- Recent Maintenance -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-wrench me-2"></i>الصيانة الأخيرة
    </div>
    <div class="card-body">
        @if($recentMaintenance->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>الوصف</th>
                            <th>التكلفة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentMaintenance as $maintenance)
                            <tr>
                                <td>{{ $maintenance->maintenance_date->format('Y-m-d') }}</td>
                                <td>{{ $maintenance->maintenance_type }}</td>
                                <td>{{ $maintenance->description }}</td>
                                <td>{{ number_format($maintenance->cost, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center">لا توجد صيانة</p>
        @endif
    </div>
</div>
@endsection
