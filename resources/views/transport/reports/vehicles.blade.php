@extends('transport.layouts.main')

@section('title', 'تقرير السيارات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-car-front me-2"></i>تقريرCars Report</h2>
    <a href="{{ route('transport.dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
    </a>
</div>

<!-- Reports Navigation -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-light">
            <div class="card-body py-2">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="me-2 fw-bold"><i class="bi bi-file-text me-1"></i> التقارير:</span>
                    <a href="{{ route('transport.reports.vehicles') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-car-front me-1"></i> تقرير السيارات
                    </a>
                    <a href="{{ route('transport.reports.drivers') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-person-badge me-1"></i> تقرير السائقين
                    </a>
                    <a href="{{ route('transport.reports.trips') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-signpost-split me-1"></i> تقرير الرحلات
                    </a>
                    <a href="{{ route('transport.reports.financial') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-cash-stack me-1"></i> التقرير المالي
                    </a>
                    <a href="{{ route('transport.reports.fuel') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-fuel-pump me-1"></i> تقرير الوقود
                    </a>
                    <a href="{{ route('transport.reports.maintenance') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-tools me-1"></i> تقرير الصيانة
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <select name="branch_id" class="form-select">
                    <option value="">كل الفروع</option>
                    @foreach($vehicles->pluck('branch')->filter()->unique('id') as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">كل الحالات</option>
                    <option value="نشطة" {{ request('status') == 'نشطة' ? 'selected' : '' }}>نشطة</option>
                    <option value="صيانة" {{ request('status') == 'صيانة' ? 'selected' : '' }}>صيانة</option>
                    <option value="موقوفة" {{ request('status') == 'موقفوة' ? 'selected' : '' }}>موقوفة</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> بحث
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">إجمالي السيارات</h5>
                <h2>{{ $vehicles->count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">إجمالي النقل</h5>
                <h2>{{ number_format($vehicles->sum('totalNolon'), 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">إجمالي الوقود</h5>
                <h2>{{ number_format($vehicles->sum('totalFuel'), 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">صافي الربح</h5>
                <h2>{{ number_format($vehicles->sum('netProfit'), 2) }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Vehicles Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>رقم اللوحة</th>
                        <th>النوع</th>
                        <th>الفرع</th>
                        <th>الحالة</th>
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
                    @forelse($vehicles as $vehicle)
                        <tr>
                            <td><strong>{{ $vehicle->plate_number }}</strong></td>
                            <td>{{ $vehicle->type }}</td>
                            <td>{{ $vehicle->branch->name ?? '-' }}</td>
                            <td>
                                @if($vehicle->status == 'نشطة')
                                    <span class="badge bg-success">نشطة</span>
                                @elseif($vehicle->status == 'صيانة')
                                    <span class="badge bg-warning">صيانة</span>
                                @else
                                    <span class="badge bg-secondary">موقوفة</span>
                                @endif
                            </td>
                            <td>{{ $vehicle->totalTrips }}</td>
                            <td>{{ number_format($vehicle->totalNolon, 2) }}</td>
                            <td>{{ number_format($vehicle->totalFuel, 2) }}</td>
                            <td>{{ number_format($vehicle->totalTolls, 2) }}</td>
                            <td>{{ number_format($vehicle->totalFines, 2) }}</td>
                            <td>{{ number_format($vehicle->totalMaintenance, 2) }}</td>
                            <td>
                                @if($vehicle->netProfit >= 0)
                                    <span class="text-success">{{ number_format($vehicle->netProfit, 2) }}</span>
                                @else
                                    <span class="text-danger">{{ number_format($vehicle->netProfit, 2) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                <i class="bi bi-car-front d-block mb-2" style="font-size: 2rem;"></i>
                                لا توجد بيانات
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-secondary">
                    <tr>
                        <th colspan="4">الإجمالي</th>
                        <th>{{ $vehicles->sum('totalTrips') }}</th>
                        <th>{{ number_format($vehicles->sum('totalNolon'), 2) }}</th>
                        <th>{{ number_format($vehicles->sum('totalFuel'), 2) }}</th>
                        <th>{{ number_format($vehicles->sum('totalTolls'), 2) }}</th>
                        <th>{{ number_format($vehicles->sum('totalFines'), 2) }}</th>
                        <th>{{ number_format($vehicles->sum('totalMaintenance'), 2) }}</th>
                        <th>{{ number_format($vehicles->sum('netProfit'), 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
