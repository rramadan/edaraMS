@extends('transport.layouts.main')

@section('title', 'تقرير الوقود')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-fuel-pump me-2"></i>تقرير الوقود</h2>
    <a href="{{ route('transport.dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <select name="vehicle_id" class="form-select">
                    <option value="">كل السيارات</option>
                    @if(isset($fuelRecords) && $fuelRecords->count() > 0)
                        @foreach($fuelRecords->pluck('vehicle')->filter()->unique('id') as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->plate_number }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="من تاريخ">
            </div>
            <div class="col-md-3">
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
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">إجمالي اللترات</h5>
                <h2>{{ number_format(isset($totalLiters) ? $totalLiters : 0, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h5 class="card-title">إجمالي المبلغ</h5>
                <h2>{{ number_format(isset($totalAmount) ? $totalAmount : 0, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-dark">
            <div class="card-body">
                <h5 class="card-title">عدد التعبئات</h5>
                <h2>{{ isset($fuelRecords) ? $fuelRecords->count() : 0 }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- By Vehicle -->
@if(isset($byVehicle) && $byVehicle->count() > 0)
<div class="card mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="bi bi-car-front me-2"></i>التفصيل حسب السيارة</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>رقم اللوحة</th>
                        <th>نوع السيارة</th>
                        <th>عدد التعبئات</th>
                        <th>إجمالي اللترات</th>
                        <th>إجمالي المبلغ</th>
                        <th>متوسط السعر/لتر</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($byVehicle as $item)
                        <tr>
                            <td><strong>{{ $item['vehicle']->plate_number }}</strong></td>
                            <td>{{ $item['vehicle']->type }}</td>
                            <td>{{ $item['fill_count'] }}</td>
                            <td>{{ number_format($item['total_liters'], 2) }}</td>
                            <td>{{ number_format($item['total_amount'], 2) }}</td>
                            <td>{{ number_format($item['avg_price_per_liter'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- Fuel Records Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>التاريخ</th>
                        <th>السيارة</th>
                        <th>كمية الوقود</th>
                        <th>سعر اللتر</th>
                        <th>المبلغ الإجمالي</th>
                        <th>كيلومترات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fuelRecords ?? [] as $record)
                        <tr>
                            <td>{{ $record->fuel_date }}</td>
                            <td>{{ $record->vehicle->plate_number ?? '-' }}</td>
                            <td>{{ number_format($record->liters, 2) }} لتر</td>
                            <td>{{ number_format($record->price_per_liter, 2) }}</td>
                            <td>{{ number_format($record->total_fuel_cost, 2) }}</td>
                            <td>{{ number_format($record->km_reading ?? 0) }} كم</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-fuel-pump d-block mb-2" style="font-size: 2rem;"></i>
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
