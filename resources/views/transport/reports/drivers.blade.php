@extends('transport.layouts.main')

@section('title', 'تقرير السائقين')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people me-2"></i>تقرير السائقين</h2>
    <a href="{{ route('transport.dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <select name="branch_id" class="form-select">
                    <option value="">كل الفروع</option>
                    @foreach($drivers->pluck('branch')->filter()->unique('id') as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">كل الحالات</option>
                    <option value="نشط" {{ request('status') == 'نشط' ? 'selected' : '' }}>نشط</option>
                    <option value="غير نشط" {{ request('status') == 'غير نشط' ? 'selected' : '' }}>غير نشط</option>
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
                <h5 class="card-title">إجمالي السائقين</h5>
                <h2>{{ $drivers->count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">إجمالي النقل</h5>
                <h2>{{ number_format($drivers->sum('totalNolon'), 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h5 class="card-title">إجمالي الغرامات</h5>
                <h2>{{ number_format($drivers->sum('totalFines'), 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">إجمالي العهدة</h5>
                <h2>{{ number_format($drivers->sum('totalCustody'), 2) }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Drivers Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>الاسم</th>
                        <th>رقم الهاتف</th>
                        <th>الفرع</th>
                        <th>الحالة</th>
                        <th>عدد الرحلات</th>
                        <th>إجمالي النقل</th>
                        <th>الغرامات</th>
                        <th>العهدة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $driver)
                        <tr>
                            <td><strong>{{ $driver->name }}</strong></td>
                            <td>{{ $driver->phone ?? '-' }}</td>
                            <td>{{ $driver->branch->name ?? '-' }}</td>
                            <td>
                                @if($driver->status == 'نشط')
                                    <span class="badge bg-success">نشط</span>
                                @else
                                    <span class="badge bg-secondary">غير نشط</span>
                                @endif
                            </td>
                            <td>{{ $driver->totalTrips }}</td>
                            <td>{{ number_format($driver->totalNolon, 2) }}</td>
                            <td>{{ number_format($driver->totalFines, 2) }}</td>
                            <td>{{ number_format($driver->totalCustody, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-people d-block mb-2" style="font-size: 2rem;"></i>
                                لا توجد بيانات
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-secondary">
                    <tr>
                        <th colspan="4">الإجمالي</th>
                        <th>{{ $drivers->sum('totalTrips') }}</th>
                        <th>{{ number_format($drivers->sum('totalNolon'), 2) }}</th>
                        <th>{{ number_format($drivers->sum('totalFines'), 2) }}</th>
                        <th>{{ number_format($drivers->sum('totalCustody'), 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
