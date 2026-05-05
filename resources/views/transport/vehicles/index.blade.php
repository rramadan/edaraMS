@extends('transport.layouts.main')

@section('title', 'إدارة السيارات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-car-front me-2"></i>إدارة السيارات</h2>
    <a href="{{ route('transport.vehicles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> إضافة سيارة
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="بحث برقم اللوحة..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="branch_id" class="form-select">
                    <option value="">كل الفروع</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">كل الحالات</option>
                    <option value="نشطة" {{ request('status') == 'نشطة' ? 'selected' : '' }}>نشطة</option>
                    <option value="صيانة" {{ request('status') == 'صيانة' ? 'selected' : '' }}>صيانة</option>
                    <option value="موقوفة" {{ request('status') == 'موقوفة' ? 'selected' : '' }}>موقوفة</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="bi bi-search me-1"></i> بحث
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Vehicles Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>رقم اللوحة</th>
                        <th>النوع</th>
                        <th>الموديل</th>
                        <th>السعة</th>
                        <th>الفرع</th>
                        <th>عداد المسافة</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                        <tr>
                            <td>
                                <strong>{{ $vehicle->plate_number }}</strong>
                            </td>
                            <td>{{ $vehicle->type }}</td>
                            <td>{{ $vehicle->model ?? '-' }}</td>
                            <td>{{ $vehicle->load_capacity ? $vehicle->load_capacity . ' طن' : '-' }}</td>
                            <td>{{ $vehicle->branch->name ?? '-' }}</td>
                            <td>{{ number_format($vehicle->current_km ?? 0) }} كم</td>
                            <td>
                                @if($vehicle->status == 'نشطة')
                                    <span class="badge bg-success">نشطة</span>
                                @elseif($vehicle->status == 'صيانة')
                                    <span class="badge bg-warning">صيانة</span>
                                @else
                                    <span class="badge bg-secondary">موقوفة</span>
                                @endif
                            </td>
                            <td class="action-btns">
                                <a href="{{ route('transport.vehicles.show', $vehicle->id) }}" class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('transport.vehicles.edit', $vehicle->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="{{ route('transport.vehicles.expenses', $vehicle->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-cash-stack"></i>
                                </a>
                                <form action="{{ route('transport.vehicles.destroy', $vehicle->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذه السيارة؟')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-car-front d-block mb-2" style="font-size: 2rem;"></i>
                                لا توجد سيارات مسجلة
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $vehicles->links() }}
    </div>
</div>
@endsection
