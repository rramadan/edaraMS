@extends('layouts.app')

@section('title', 'تعديل الحضور')

@section('content')
<div class="container mt-4">
    <h3>تعديل سجل الحضور #{{ $attendance->id }}</h3>

    <form action="{{ route('hr.attendance.update', $attendance) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">الموظف</label>
            <select name="employee_id" class="form-control">
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ old('employee_id', $attendance->employee_id) == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">تاريخ الحضور</label>
            <input type="date" name="attendance_date" class="form-control" value="{{ old('attendance_date', optional($attendance->attendance_date)->format('Y-m-d')) }}">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">دخول (n" class="form-control" value="{{ old('check_in', $attendance->check_in) }}" placeholder="2026-02-16 07:33">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">خروج (اختياري)</label>
                <input type="text" name="check_out" class="form-control" value="{{ old('check_out', $attendance->check_out) }}" placeholder="2026-02-16 15:30">
            </div>
        </div>

        <div class="form-check mb-3">
            <input type="hidden" name="is_late" value="0">
            <input class="form-check-input" type="checkbox" name="is_late" value="1" id="is_late" {{ old('is_late', $attendance->is_late) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_late">متأخر</label>
        </div>

        <div class="form-check mb-3">
            <input type="hidden" name="is_absent" value="0">
            <input class="form-check-input" type="checkbox" name="is_absent" value="1" id="is_absent" {{ old('is_absent', $attendance->is_absent) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_absent">غائب</label>
        </div>

        <div class="mb-3">
            <label class="form-label">ملاحظات</label>
            <textarea name="notes" class="form-control" rows="4">{{ old('notes', $attendance->notes) }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary">حفظ التغييرات</button>
            <a href="{{ route('hr.attendance.show', $attendance) }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
