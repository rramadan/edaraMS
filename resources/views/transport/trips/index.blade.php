@extends('transport.layouts.main')

@section('title', 'إدارة الرحلات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-signpost-split me-2"></i>إدارة الرحلات</h2>
    <a href="{{ route('transport.trips.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> إنشاء رحلة
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-2">
                <select name="vehicle_id" class="form-select">
                    <option value="">كل السيارات</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                            {{ $vehicle->plate_number }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="driver_id" class="form-select">
                    <option value="">كل السائقين</option>
                    @foreach($drivers as $driver)
                        <option value="{{ $driver->id }}" {{ request('driver_id') == $driver->id ? 'selected' : '' }}>
                            {{ $driver->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">كل الحالات</option>
                    <option value="قيد التنفيذ" {{ request('status') == 'قيد التنفيذ' ? 'selected' : '' }}>قيد التنفيذ</option>
                    <option value="مكتملة" {{ request('status') == 'مكتملة' ? 'selected' : '' }}>مكتملة</option>
                    <option value="ملغاة" {{ request('status') == 'ملغاة' ? 'selected' : '' }}>ملغاة</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="من تاريخ">
            </div>
            <div class="col-md-2">
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="إلى تاريخ">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="bi bi-search me-1"></i> بحث
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Trips Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>رقم الرحلة</th>
                        <th>التاريخ</th>
                        <th>السيارة</th>
                        <th>السائق</th>
                        <th>من</th>
                        <th>إلى</th>
                        <th>النولون</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trips as $trip)
                        <tr>
                            <td><strong>#{{ $trip->id }}</strong></td>
                            <td>{{ $trip->start_date->format('Y-m-d') }}</td>
                            <td>{{ $trip->vehicle->plate_number ?? '-' }}</td>
                            <td>{{ $trip->driver->name ?? '-' }}</td>
                            <td>{{ $trip->start_point ?? '-' }}</td>
                            <td>{{ $trip->destination ?? '-' }}</td>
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
                            <td class="action-btns">
                                <a href="{{ route('transport.trips.show', $trip->id) }}" class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('transport.trips.edit', $trip->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('transport.trips.destroy', $trip->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذه الرحلة؟')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-signpost-split d-block mb-2" style="font-size: 2rem;"></i>
                                لا توجد رحلات
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $trips->links() }}
    </div>
</div>
@endsection
