@extends('transport.layouts.main')

@section('title', 'تقرير الصيانة')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-tools me-2"></i>تقرير الصيانة</h2>
    <a href="{{ route('transport.dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <select name="vehicle_id" class="form-select">
                    <option value="">كل السيارات</option>
                    @if(isset($maintenanceRecords) && $maintenanceRecords->count() > 0)
                        @foreach($maintenanceRecords->pluck('vehicle')->filter()->unique('id') as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->plate_number }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-3">
                <select name="maintenance_type" class="form-select">
                    <option value="">كل أنواع الصيانة</option>
                    <option value="صيانة دورية" {{ request('maintenance_type') == 'صيانة دورية' ? 'selected' : '' }}>صيانة دورية</option>
                    <option value="إصلاح طارئ" {{ request('maintenance_type') == 'إصلاح طارئ' ? 'selected' : '' }}>إصلاح طارئ</option>
                    <option value="تغيير قطع غيار" {{ request('maintenance_type') == 'تغيير قطع غيار' ? 'selected' : '' }}>تغيير قطع غيار</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="من تاريخ">
            </div>
            <div class="col-md-2">
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="إلى تاريخ">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> بحث
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">إجمالي تكاليف الصيانة</h5>
                <h2>{{ number_format(isset($totalCost) ? $totalCost : 0, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-info text-dark">
            <div class="card-body">
                <h5 class="card-title">عدد عمليات الصيانة</h5>
                <h2>{{ isset($maintenanceRecords) ? $maintenanceRecords->count() : 0 }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- By Type -->
@if(isset($byType) && $byType->count() > 0)
<div class="card mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>التفصيل حسب النوع</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>نوع الصيانة</th>
                        <th>عدد العمليات</th>
                        <th>إجمالي التكلفة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($byType as $item)
                        <tr>
                            <td>{{ $item['type'] }}</td>
                            <td>{{ $item['count'] }}</td>
                            <td>{{ number_format($item['total_cost'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- Maintenance Records Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>التاريخ</th>
                        <th>السيارة</th>
                        <th>نوع الصيانة</th>
                        <th>الوصف</th>
                        <th>التكلفة</th>
                        <th>تاريخ الصيانة القادمة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($maintenanceRecords ?? [] as $record)
                        <tr>
                            <td>{{ $record->maintenance_date }}</td>
                            <td>{{ $record->vehicle->plate_number ?? '-' }}</td>
                            <td>{{ $record->maintenance_type }}</td>
                            <td>{{ $record->description ?? '-' }}</td>
                            <td>{{ number_format($record->cost, 2) }}</td>
                            <td>
                                @if($record->next_maintenance_date)
                                    {{ $record->next_maintenance_date }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-tools d-block mb-2" style="font-size: 2rem;"></i>
                                لا توجد بيانات
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
