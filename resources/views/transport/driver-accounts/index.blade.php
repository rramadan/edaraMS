@extends('transport.layouts.main')

@section('title', 'حسابات السائقين')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-wallet2 me-2"></i>حسابات السائقين</h2>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="بحث بالاسم أو رقم الهاتف..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">كل الحالات</option>
                    <option value="نشط" {{ request('status') == 'نشط' ? 'selected' : '' }}>نشط</option>
                    <option value="غير نشط" {{ request('status') == 'غير نشط' ? 'selected' : '' }}>غير نشط</option>
                    <option value="في إجازة" {{ request('status') == 'في إجازة' ? 'selected' : '' }}>في إجازة</option>
                    <option value="موقوف" {{ request('status') == 'موقوف' ? 'selected' : '' }}>موقوف</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="bi bi-search me-1"></i> بحث
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Drivers Accounts Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>السائق</th>
                        <th>رقم الهاتف</th>
                        <th>رقم الرخصة</th>
                        <th>نسبة العمولة</th>
                        <th>الفرع</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $driver)
                        <tr>
                            <td>
                                <strong>{{ $driver->name }}</strong>
                            </td>
                            <td>{{ $driver->phone_number }}</td>
                            <td>{{ $driver->license_number ?? '-' }}</td>
                            <td>{{ $driver->commission_rate ? $driver->commission_rate . '%' : '-' }}</td>
                            <td>{{ $driver->branch->name ?? '-' }}</td>
                            <td>
                                @if($driver->status == 'نشط')
                                    <span class="badge bg-success">نشط</span>
                                @elseif($driver->status == 'في إجازة')
                                    <span class="badge bg-info">في إجازة</span>
                                @elseif($driver->status == 'موقوف')
                                    <span class="badge bg-danger">موقوف</span>
                                @else
                                    <span class="badge bg-secondary">غير نشط</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('transport.driver-accounts.show', $driver->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-wallet2 me-1"></i> عرض الحساب
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-wallet2 d-block mb-2" style="font-size: 2rem;"></i>
                                لا يوجد سائقين مسجلين
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $drivers->links() }}
    </div>
</div>
@endsection
