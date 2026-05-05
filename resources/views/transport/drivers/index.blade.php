@extends('transport.layouts.main')

@section('title', 'إدارة السائقين')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-badge me-2"></i>إدارة السائقين</h2>
    <a href="{{ route('transport.drivers.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i> إضافة سائق
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="بحث بالاسم أو الهاتف..." value="{{ request('search') }}">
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

<!-- Drivers Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>رقم الهاتف</th>
                        <th>رقم الرخصة</th>
                        <th>تاريخ انتهاء الرخصة</th>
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
                            <td>{{ $driver->license_number }}</td>
                            <td>
                                @if($driver->license_expiry_date)
                                    @php
                                        $days = \Carbon\Carbon::now()->diffInDays($driver->license_expiry_date, false);
                                    @endphp
                                    {{ $driver->license_expiry_date->format('Y-m-d') }}
                                    @if($days <= 30)
                                        <span class="badge bg-{{ $days <= 7 ? 'danger' : 'warning' }}">متبقي {{ $days }} يوم</span>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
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
                            <td class="action-btns">
                                <a href="{{ route('transport.drivers.show', $driver->id) }}" class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('transport.drivers.edit', $driver->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="{{ route('transport.driver-accounts.show', $driver->id) }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-wallet2"></i>
                                </a>
                                <a href="{{ route('transport.drivers.alerts', $driver->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-exclamation-triangle"></i>
                                </a>
                                <form action="{{ route('transport.drivers.destroy', $driver->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا السائق؟')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-person-badge d-block mb-2" style="font-size: 2rem;"></i>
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
