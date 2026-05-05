@extends('layouts.app')

@section('title', 'قائمة الحضور')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div>
                <h3 class="mb-2">قائمة الحضور</h3>
                <p class="mb-0 text-secondary">عرض سجلات الحضور مع التصفية حسب الموظف والشهر.</p>
            </div>
            <a href="{{ route('hr.attendance.create') }}" class="btn btn-success mt-3 mt-md-0"><i class="fas fa-plus"></i> إضافة حضور جديد</a>
        </div>

        <div class="card-body">
            <form method="GET" class="mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">الموظف</label>
                        <select name="employee_id" class="form-control form-control-sm">
                            <option value="">عرض الكل</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">الشهر</label>
                        <input type="month" name="month_year" class="form-control form-control-sm" value="{{ request('month') ? (request('year') . '-' . str_pad(request('month'), 2, '0', STR_PAD_LEFT)) : '' }}">
                    </div>

                    <div class="col-md-5 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm px-4">تصفية</button>
                        <a href="{{ route('hr.attendance.index') }}" class="btn btn-outline-secondary btn-sm px-4">إعادة تعيين</a>
                    </div>
                </div>
            </form>

            <div class="row mb-4 text-center">
                <div class="col-sm-4 mb-3 mb-sm-0">
                    <div class="border rounded p-3 bg-light">
                        <h5 class="mb-1">السجلات</h5>
                        <strong>{{ $attendances->total() ?? $attendances->count() }}</strong>
                    </div>
                </div>
                <div class="col-sm-4 mb-3 mb-sm-0">
                    <div class="border rounded p-3 bg-light">
                        <h5 class="mb-1">العرض الحالي</h5>
                        <strong>{{ $attendances->firstItem() ?? 0 }} - {{ $attendances->lastItem() ?? 0 }}</strong>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="border rounded p-3 bg-light">
                        <h5 class="mb-1">الموظف المحدد</h5>
                        <strong>{{ request('employee_id') ? optional($employees->firstWhere('id', request('employee_id')))->name : 'الكل' }}</strong>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">الموظف</th>
                            <th scope="col">التاريخ</th>
                            <th scope="col">دخول</th>
                            <th scope="col">خروج</th>
                            <th scope="col">الحالة</th>
                            <th scope="col">ساعات العمل</th>
                            <th scope="col">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                            <tr>
                                <td>{{ $attendance->id }}</td>
                                <td>{{ $attendance->employee?->name ?? '—' }}</td>
                                <td>{{ optional($attendance->attendance_date)->format('Y-m-d') ?? '—' }}</td>
                                <td>{{ $attendance->check_in ?? '—' }}</td>
                                <td>{{ $attendance->check_out ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ $attendance->is_absent ? 'bg-danger' : 'bg-success' }}">
                                        {{ $attendance->is_absent ? 'غائب' : 'حاضر' }}
                                    </span>
                                </td>
                                <td>{{ $attendance->worked_hours ?? '—' }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('hr.attendance.show', $attendance) }}" class="btn btn-sm btn-info">عرض</a>
                                    @if(auth()->user()->canManageHR())
                                        <a href="{{ route('hr.attendance.edit', $attendance) }}" class="btn btn-sm btn-warning">تعديل</a>
                                        <form action="{{ route('hr.attendance.destroy', $attendance) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">لا توجد سجلات حضور لعرضها.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <small class="text-muted">عرض الصفحة الحالية من سجلات الحضور</small>
            {{ $attendances->links() }}
        </div>
    </div>
</div>
@endsection
