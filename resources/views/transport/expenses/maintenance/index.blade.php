@extends('transport.layouts.main')

@section('title', 'إدارة الصيانة')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-wrench me-2"></i>إدارة الصيانة</h2>
    <a href="{{ route('transport.expenses.maintenance.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> إضافة صيانة
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <select name="vehicle_id" class="form-select">
                    <option value="">كل السيارات</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                            {{ $vehicle->plate_number }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="maintenance_type" class="form-select">
                    <option value="">كل الأنواع</option>
                    <option value="تغيير زيت" {{ request('maintenance_type') == 'تغيير زيت' ? 'selected' : '' }}>تغيير زيت</option>
                    <option value="إطارات" {{ request('maintenance_type') == 'إطارات' ? 'selected' : '' }}>إطارات</option>
                    <option value="فرامل" {{ request('maintenance_type') == 'فرامل' ? 'selected' : '' }}>فرامل</option>
                    <option value="بطاريات" {{ request('maintenance_type') == 'بطاريات' ? 'selected' : '' }}>بطاريات</option>
                    <option value="صيانة دورية" {{ request('maintenance_type') == 'صيانة دورية' ? 'selected' : '' }}>صيانة دورية</option>
                    <option value="أخرى" {{ request('maintenance_type') == 'أخرى' ? 'selected' : '' }}>أخرى</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date_from" class="form-control" placeholder="من تاريخ" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="date_to" class="form-control" placeholder="إلى تاريخ" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="bi bi-search me-1"></i> بحث
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Maintenance Records Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>التاريخ</th>
                        <th>رقم اللوحة</th>
                        <th>نوع الصيانة</th>
                        <th>الوصف</th>
                        <th>التكلفة</th>
                        <th>قراءة العداد</th>
                        <th>الورشة</th>
                        <th>الصيانة القادمة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($maintenanceRecords as $record)
                        <tr>
                            <td>{{ $record->maintenance_date }}</td>
                            <td><strong>{{ $record->vehicle->plate_number ?? '-' }}</strong></td>
                            <td>{{ $record->maintenance_type }}</td>
                            <td>{{ Str::limit($record->description, 30) }}</td>
                            <td><strong>{{ number_format($record->cost, 2) }}</strong></td>
                            <td>{{ number_format($record->kilometer_reading) }} كم</td>
                            <td>{{ $record->garage_name ?? '-' }}</td>
                            <td>
                                @if($record->next_maintenance_date)
                                    {{ $record->next_maintenance_date->format('Y-m-d') }}
                                @elseif($record->next_maintenance_km)
                                    {{ number_format($record->next_maintenance_km) }} كم
                                @else
                                    -
                                @endif
                            </td>
                            <td class="action-btns">
                                <form action="{{ route('transport.expenses.maintenance.destroy', $record->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا السجل؟')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-wrench d-block mb-2" style="font-size: 2rem;"></i>
                                لا توجد سجلات صيانة
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $maintenanceRecords->links() }}
    </div>
</div>
@endsection
