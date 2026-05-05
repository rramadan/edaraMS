@extends('transport.layouts.main')

@section('title', 'إدارة الوقود')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-fuel-pump me-2"></i>إدارة الوقود</h2>
    <a href="{{ route('transport.expenses.fuel.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> إضافة وقود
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
                <input type="date" name="date_from" class="form-control" placeholder="من تاريخ" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-3">
                <input type="date" name="date_to" class="form-control" placeholder="إلى تاريخ" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="bi bi-search me-1"></i> بحث
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Fuel Records Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>التاريخ</th>
                        <th>رقم اللوحة</th>
                        <th>الكمية (لتر)</th>
                        <th>سعر اللتر</th>
                        <th>المبلغ الإجمالي</th>
                        <th>قراءة العداد</th>
                        <th>محطة الوقود</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fuelRecords as $record)
                        <tr>
                            <td>{{ $record->fuel_date }}</td>
                            <td><strong>{{ $record->vehicle->plate_number ?? '-' }}</strong></td>
                            <td>{{ number_format($record->liters, 2) }}</td>
                            <td>{{ number_format($record->price_per_liter, 2) }}</td>
                            <td><strong>{{ number_format($record->total_amount, 2) }}</strong></td>
                            <td>{{ number_format($record->kilometer_reading) }} كم</td>
                            <td>{{ $record->fuel_station ?? '-' }}</td>
                            <td class="action-btns">
                                <form action="{{ route('transport.expenses.fuel.destroy', $record->id) }}" method="POST" class="d-inline">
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
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-fuel-pump d-block mb-2" style="font-size: 2rem;"></i>
                                لا توجد سجلات وقود
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $fuelRecords->links() }}
    </div>
</div>
@endsection
