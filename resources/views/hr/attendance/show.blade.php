@extends('layouts.app')

@section('title', 'عرض الحضور')

@section('content')
<div class="container mt-4">
    <h3>عرض سجل الحضور #{{ $attendance->id }}</h3>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>الموظف:</strong> {{ $attendance->employee?->name ?? '—' }}</p>
            <p><strong>التاريخ:</strong> {{ optional($attendance->attendance_date)->format('Y-m-d') ?? '—' }}</p>
            <p><strong>دخول:</strong> {{ $attendance->check_in ?? '—' }}</p>
            <p><strong>خروج:</strong> {{ $attendance->check_out ?? '—' }}</p>
            <p><strong>الحالة:</strong> {{ $attendance->is_absent ? 'غائب' : 'حاضر' }}</p>
            <p><strong>متأخر:</strong> {{ $attendance->is_late ? 'نعم' : 'لا' }}</p>
            <p><strong>ساعات العمل:</strong> {{ $attendance->worked_hours ?? '—' }}</p>
            <p><strong>ملاحظات:</strong> {{ $attendance->notes ?? '—' }}</p>
        </div>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('hr.attendance.index') }}" class="btn btn-secondary">عودة للقائمة</a>
        @if(auth()->user()->canManageHR())
            <a href="{{ route('hr.attendance.edit', $attendance) }}" class="btn btn-warning">تعديل</a>
            <form action="{{ route('hr.attendance.destroy', $attendance) }}" method="POST" onsubmit="return confirm('هل تريد حذف هذا السجل؟')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">حذف</button>
            </form>
        @endif
    </div>
</div>
@endsection
