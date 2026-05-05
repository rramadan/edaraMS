@extends('layouts.app')

@section('title', 'إضافة سجل حضور')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="fas fa-plus-circle"></i> إضافة سجل حضور جديد</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('hr.attendance.store') }}" method="POST">
                @csrf

                <div class="row">
                    <!-- اختيار الموظف -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">الموظف</label>
                        <select name="employee_id" class="form-control @error('employee_id') is-invalid @enderror" required>
                            <option value="">اختر الموظف...</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                            @endforeach
                        </select>
                        @error('employee_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- تاريخ الحضور -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">تاريخ الحضور</label>
                        <input type="date" name="attendance_date" class="form-control @error('attendance_date') is-invalid @enderror" value="{{ old('attendance_date', date('Y-m-d')) }}" required>
                        @error('attendance_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- وقت الدخول -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">وقت الدخول (اختياري)</label>
                        <input type="text" name="check_in" class="form-control @error('check_in') is-invalid @enderror" value="{{ old('check_in') }}" placeholder="مثال: {{ date('Y-m-d H:i') }}">
                        @error('check_in') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- وقت الخروج -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">وقت الخروج (اختياري)</label>
                        <input type="text" name="check_out" class="form-control @error('check_out') is-invalid @enderror" value="{{ old('check_out') }}" placeholder="مثال: {{ date('Y-m-d H:i') }}">
                        @error('check_out') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_late" value="1" id="is_late" {{ old('is_late') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_late">تسجيل كتأخير</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_absent" value="1" id="is_absent" {{ old('is_absent') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_absent">تسجيل كغياب</label>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">ملاحظات</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                </div>

                <div class="d-flex gap-2 border-top pt-3">
                    <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save"></i> حفظ السجل</button>
                    <a href="{{ route('hr.attendance.index') }}" class="btn btn-secondary px-4">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection