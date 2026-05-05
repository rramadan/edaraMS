@extends('transport.layouts.main')

@section('title', 'تقرير الرحلات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-signpost-2 me-2"></i>تقرير الرحلات</h2>
    <a href="{{ route('transport.dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-2">
                <select name="branch_id" class="form-select">
                    <option value="">كل الفروع</option>
                    @if(isset($trips) && $trips->count() > 0)
                        @foreach($trips->pluck('branch')->filter()->unique('id') as $branch)
                            <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-2">
                <select name="vehicle_id" class="form-select">
                    <option value="">كل السيارات</option>
                    @if(isset($trips) && $trips->count() > 0)
                        @foreach($trips->pluck('vehicle')->filter()->unique('id') as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->plate_number }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-2">
                <select name="driver_id" class="form-select">
                    <option value="">كل السائقين</option>
                    @if(isset($trips) && $trips->count() > 0)
                        @foreach($trips->pluck('driver')->filter()->unique('id') as $driver)
                            <option value="{{ $driver->id }}" {{ request('driver_id') == $driver->id ? 'selected' : '' }}>
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">كل الحالات</option>
                    <option value="مكتملة" {{ request('status') == 'مكتملة' ? 'selected' : '' }}>مكتملة</option>
                    <option value="قيد التنفيذ" {{ request('status') == 'قيد التنفيذ' ? 'selected' : '' }}>قيد التنفيذ</option>
                    <option value="ملغاة" {{ request('status') == 'ملغاة' ? 'selected' : '' }}>ملغاة</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="من تاريخ">
            </div>
            <div class="col-md-2">
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="إلى تاريخ">
            </div>
            <div class="col-md-12">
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
                <h5 class="card-title">عدد الرحلات</h5>
                <h2>{{ isset($trips) ? $trips->count() : 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">إجمالي النقل</h5>
                <h2>{{ number_format(isset($totalNolon) ? $totalNolon : 0, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">إجمالي المسافة</h5>
                <h2>{{ number_format(isset($totalDistance) ? $totalDistance : 0) }} كم</h2>
            </div>
        </div>
    </div>
</div>

<!-- Trips Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>رقم الرحلة</th>
                        <th>التاريخ</th>
                        <th>السيارة</th>
                        <th>السائق</th>
                        <th>من</th>
                        <th>إلى</th>
                        <th>المسافة</th>
                        <th>التكلفة</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trips ?? [] as $trip)
                        <tr>
                            <td><strong>#{{ $trip->id }}</strong></td>
                            <td>{{ $trip->start_date }}</td>
                            <td>{{ $trip->vehicle->plate_number ?? '-' }}</td>
                            <td>{{ $trip->driver->name ?? '-' }}</td>
                            <td>{{ $trip->from_location ?? '-' }}</td>
                            <td>{{ $trip->to_location ?? '-' }}</td>
                            <td>{{ number_format($trip->distance_km ?? 0) }} كم</td>
                            <td>{{ number_format($trip->trip_cost ?? 0, 2) }}</td>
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
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-signpost-2 d-block mb-2" style="font-size: 2rem;"></i>
                                لا توجد بيانات
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if(isset($trips) && $trips->count() > 0)
                <tfoot class="table-secondary">
                    <tr>
                        <th colspan="6">الإجمالي</th>
                        <th>{{ number_format($trips->sum('distance_km'), 2) }} كم</th>
                        <th>{{ number_format($trips->sum('trip_cost'), 2) }}</th>
                        <th></th>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
