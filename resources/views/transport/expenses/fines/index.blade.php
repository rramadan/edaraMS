@extends('transport.layouts.main')

@section('title', 'إدارة الغرامات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-exclamation-triangle me-2"></i>إدارة الغرامات</h2>
    <a href="{{ route('transport.expenses.fines.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> إضافة غرامة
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
                <select name="is_paid" class="form-select">
                    <option value="">كل الحالات</option>
                    <option value="0" {{ request('is_paid') === '0' ? 'selected' : '' }}>غير مدفوعة</option>
                    <option value="1" {{ request('is_paid') === '1' ? 'selected' : '' }}>مدفوعة</option>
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

<!-- Fines Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>التاريخ</th>
                        <th>رقم اللوحة</th>
                        <th>السائق</th>
                        <th>نوع المخالفة</th>
                        <th>رقم المخالفة</th>
                        <th>المبلغ</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fines as $fine)
                        <tr>
                            <td>{{ $fine->fine_date }}</td>
                            <td><strong>{{ $fine->vehicle->plate_number ?? '-' }}</strong></td>
                            <td>{{ $fine->driver->name ?? '-' }}</td>
                            <td>{{ $fine->fine_type }}</td>
                            <td>{{ $fine->fine_number ?? '-' }}</td>
                            <td><strong>{{ number_format($fine->amount, 2) }}</strong></td>
                            <td>
                                @if($fine->is_paid)
                                    <span class="badge bg-success">مدفوعة</span>
                                @else
                                    <span class="badge bg-danger">غير مدفوعة</span>
                                @endif
                            </td>
                            <td class="action-btns">
                                @if(!$fine->is_paid)
                                    <form action="{{ route('transport.expenses.fines.pay', $fine->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('هل تم سداد هذه الغرامة؟')">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('transport.expenses.fines.destroy', $fine->id) }}" method="POST" class="d-inline">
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
                                <i class="bi bi-exclamation-triangle d-block mb-2" style="font-size: 2rem;"></i>
                                لا توجد سجلات غرامات
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $fines->links() }}
    </div>
</div>
@endsection
