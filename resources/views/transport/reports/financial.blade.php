@extends('transport.layouts.main')

@section('title', 'التقرير المالي')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-cash-stack me-2"></i>التقرير المالي</h2>
    <a href="{{ route('transport.dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
    </a>
</div>

<!-- Date Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">من تاريخ</label>
                <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">إلى تاريخ</label>
                <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> بحث
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-2">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">إجمالي النقل</h5>
                <h4>{{ number_format($totalNolon, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h5 class="card-title">الوقود</h5>
                <h4>{{ number_format($totalFuel, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-info text-dark">
            <div class="card-body">
                <h5 class="card-title">الطوابع</h5>
                <h4>{{ number_format($totalTolls, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h5 class="card-title">الغرامات</h5>
                <h4>{{ number_format($totalFines, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <h5 class="card-title">الصيانة</h5>
                <h4>{{ number_format($totalMaintenance, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">صافي الربح</h5>
                <h4>{{ number_format($netProfit, 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- By Vehicle Table -->
<div class="card">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="bi bi-car-front me-2"></i>التفصيل حسب السيارة</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>رقم اللوحة</th>
                        <th>نوع السيارة</th>
                        <th>عدد الرحلات</th>
                        <th>النقل</th>
                        <th>الوقود</th>
                        <th>الطوابع</th>
                        <th>الغرامات</th>
                        <th>الصيانة</th>
                        <th>صافي الربح</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($byVehicle as $item)
                        <tr>
                            <td><strong>{{ $item['vehicle']->plate_number }}</strong></td>
                            <td>{{ $item['vehicle']->type }}</td>
                            <td>{{ $item['trips_count'] }}</td>
                            <td>{{ number_format($item['nolon'], 2) }}</td>
                            <td>{{ number_format($item['fuel'], 2) }}</td>
                            <td>{{ number_format($item['tolls'], 2) }}</td>
                            <td>{{ number_format($item['fines'], 2) }}</td>
                            <td>{{ number_format($item['maintenance'], 2) }}</td>
                            <td>
                                @php
                                    $vehicleProfit = $item['nolon'] - $item['fuel'] - $item['tolls'] - $item['fines'] - $item['maintenance'];
                                @endphp
                                @if($vehicleProfit >= 0)
                                    <span class="text-success">{{ number_format($vehicleProfit, 2) }}</span>
                                @else
                                    <span class="text-danger">{{ number_format($vehicleProfit, 2) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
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
