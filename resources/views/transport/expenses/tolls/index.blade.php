@extends('transport.layouts.main')

@section('title', 'إدارة الكارتات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-credit-card me-2"></i>إدارة الكارتات</h2>
    <a href="{{ route('transport.expenses.tolls.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> إضافة كارتة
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

<!-- Toll Cards Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>التاريخ</th>
                        <th>رقم اللوحة</th>
                        <th>الموقع</th>
                        <th>المبلغ</th>
                        <th>الصورة</th>
                        <th>ملاحظات</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tollCards as $card)
                        <tr>
                            <td>{{ $card->transaction_date }}</td>
                            <td><strong>{{ $card->vehicle->plate_number ?? '-' }}</strong></td>
                            <td>{{ $card->location }}</td>
                            <td><strong>{{ number_format($card->amount, 2) }}</strong></td>
                            <td>
                                @if($card->image)
                                    <a href="{{ asset('storage/' . $card->image) }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="bi bi-image"></i>
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $card->notes ?? '-' }}</td>
                            <td class="action-btns">
                                <form action="{{ route('transport.expenses.tolls.destroy', $card->id) }}" method="POST" class="d-inline">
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
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-credit-card d-block mb-2" style="font-size: 2rem;"></i>
                                لا توجد سجلات كارتات
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $tollCards->links() }}
    </div>
</div>
@endsection
