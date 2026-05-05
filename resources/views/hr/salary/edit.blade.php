@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تعديل الراتب</h3>

    <form action="{{ route('hr.salaries.update', $salary) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>الراتب الأساسي</label>
            <input type="number" step="0.01" name="base_salary" class="form-control" value="{{ old('base_salary', $salary->base_salary) }}" required />
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>نسبة العمولة</label>
                <input type="number" step="0.01" name="commission_rate" class="form-control" value="{{ old('commission_rate', $salary->commission_rate) }}" required />
            </div>
            <div class="col-md-4 mb-3">
                <label>نوع العمولة</label>
                <select name="commission_type" class="form-control" required>
                    <option value="">-- اختر --</option>
                    <option value="fixed_rate" {{ $salary->commission_type=='fixed_rate' ? 'selected' : '' }}>ثابتة</option>
                    <option value="sales_based" {{ $salary->commission_type=='sales_based' ? 'selected' : '' }}>على المبيعات</option>
                    <option value="invoices_based" {{ $salary->commission_type=='invoices_based' ? 'selected' : '' }}>على الفواتير</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label>تفعيل</label>
                <select name="is_active" class="form-control" required>
                    <option value="">-- اختر --</option>
                    <option value="1" {{ $salary->is_active ? 'selected' : '' }}>نشط</option>
                    <option value="0" {{ !$salary->is_active ? 'selected' : '' }}>غير نشط</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>تاريخ البداية *</label>
                <input type="date" name="effective_date" class="form-control" value="{{ old('effective_date', $salary->effective_date?->format('Y-m-d')) }}" required />
            </div>
            <div class="col-md-6 mb-3">
                <label>تاريخ النهاية</label>
                <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $salary->end_date?->format('Y-m-d')) }}" />
            </div>
        </div>

        <button class="btn btn-primary">حفظ</button>
        <a href="{{ route('hr.salaries.show', $salary) }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
