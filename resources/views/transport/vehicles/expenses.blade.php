@extends('transport.layouts.main')

@section('title', 'مصروفات السيارة')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-cash-stack me-2"></i>مصروفات السيارة: {{ $vehicle->plate_number }}</h2>
    <div>
        <a href="{{ route('transport.vehicles.show', $vehicle->id) }}" class="btn btn-primary">
            <i class="bi bi-arrow-right me-1"></i> العودة للتفاصيل
        </a>
        <a href="{{ route('transport.vehicles.index') }}" class="btn btn-secondary">
            <i class="bi bi-list me-1"></i> قائمة السيارات
        </a>
    </div>
</div>

<!-- Vehicle Info -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-car-front me-2"></i>معلومات السيارة
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <strong>رقم اللوحة:</strong> {{ $vehicle->plate_number }}
                    </div>
                    <div class="col-md-3">
                        <strong>النوع:</strong> {{ $vehicle->type }}
                    </div>
                    <div class="col-md-3">
                        <strong>الموديل:</strong> {{ $vehicle->model ?? '-' }}
                    </div>
                    <div class="col-md-3">
                        <strong>الحالة:</strong> 
                        @if($vehicle->status == 'نشطة')
                            <span class="badge bg-success">نشطة</span>
                        @elseif($vehicle->status == 'صيانة')
                            <span class="badge bg-warning">صيانة</span>
                        @else
                            <span class="badge bg-secondary">موقوفة</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Expenses Summary -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-graph-up me-2"></i>ملخص المصروفات
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="p-3 bg-primary bg-opacity-10 rounded">
                            <div class="text-muted small">إجمالي الوقود</div>
                            <div class="h4 text-primary">{{ number_format($fuelTotal, 2) }} ج.م</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="p-3 bg-warning bg-opacity-10 rounded">
                            <div class="text-muted small">إجمالي الكارتات</div>
                            <div class="h4 text-warning">{{ number_format($tollsTotal, 2) }} ج.م</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="p-3 bg-danger bg-opacity-10 rounded">
                            <div class="text-muted small">إجمالي الغرامات</div>
                            <div class="h4 text-danger">{{ number_format($finesTotal, 2) }} ج.م</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="p-3 bg-info bg-opacity-10 rounded">
                            <div class="text-muted small">إجمالي الصيانة</div>
                            <div class="h4 text-info">{{ number_format($maintenanceTotal, 2) }} ج.م</div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="text-center">
                    <div class="text-muted small">إجمالي المصروفات</div>
                    <div class="h3 text-danger">{{ number_format($totalExpenses, 2) }} ج.م</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Fuel Records -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-fuel-pump me-2"></i>سجل الوقود
        </div>
        <a href="{{ route('transport.expenses.fuel.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus me-1"></i> إضافة وقود
        </a>
    </div>
    <div class="card-body">
        @if($vehicle->fuelRecords->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>الكمية (لتر)</th>
                            <th>سعر اللتر</th>
                            <th>التكلفة الإجمالية</th>
                            <th>كيلومترات</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicle->fuelRecords as $fuel)
                            <tr>
                                <td>{{ $fuel->fuel_date->format('Y-m-d') }}</td>
                                <td>{{ number_format($fuel->quantity) }}</td>
                                <td>{{ number_format($fuel->price_per_liter, 2) }}</td>
                                <td>{{ number_format($fuel->total_fuel_cost, 2) }}</td>
                                <td>{{ number_format($fuel->odometer_reading) }}</td>
                                <td>{{ $fuel->notes ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center">لا توجد سجلات وقود</p>
        @endif
    </div>
</div>

<!-- Toll Cards -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-credit-card me-2"></i>الكارتات
        </div>
        <a href="{{ route('transport.expenses.tolls.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus me-1"></i> إضافة كارت
        </a>
    </div>
    <div class="card-body">
        @if($vehicle->tollCards->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>المبلغ</th>
                            <th>رقم الكارت</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicle->tollCards as $toll)
                            <tr>
                                <td>{{ $toll->purchase_date->format('Y-m-d') }}</td>
                                <td>{{ number_format($toll->amount, 2) }}</td>
                                <td>{{ $toll->card_number ?? '-' }}</td>
                                <td>{{ $toll->notes ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center">لا توجد كارتات</p>
        @endif
    </div>
</div>

<!-- Fines -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-exclamation-triangle me-2"></i>الغرامات
        </div>
        <a href="{{ route('transport.expenses.fines.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus me-1"></i> إضافة غرامة
        </a>
    </div>
    <div class="card-body">
        @if($vehicle->fines->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>المبلغ</th>
                            <th>السبب</th>
                            <th>الحالة</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicle->fines as $fine)
                            <tr>
                                <td>{{ $fine->fine_date->format('Y-m-d') }}</td>
                                <td>{{ number_format($fine->amount, 2) }}</td>
                                <td>{{ $fine->reason ?? '-' }}</td>
                                <td>
                                    @if($fine->status == 'مدفوعة')
                                        <span class="badge bg-success">مدفوعة</span>
                                    @else
                                        <span class="badge bg-danger">غير مدفوعة</span>
                                    @endif
                                </td>
                                <td>{{ $fine->notes ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center">لا توجد غرامات</p>
        @endif
    </div>
</div>

<!-- Maintenance Records -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-wrench me-2"></i>الصيانة
        </div>
        <a href="{{ route('transport.expenses.maintenance.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus me-1"></i> إضافة صيانة
        </a>
    </div>
    <div class="card-body">
        @if($vehicle->maintenanceRecords->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>الوصف</th>
                            <th>التكلفة</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicle->maintenanceRecords as $maintenance)
                            <tr>
                                <td>{{ $maintenance->maintenance_date->format('Y-m-d') }}</td>
                                <td>{{ $maintenance->maintenance_type }}</td>
                                <td>{{ $maintenance->description }}</td>
                                <td>{{ number_format($maintenance->cost, 2) }}</td>
                                <td>{{ $maintenance->notes ?? '-' }}</td>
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
