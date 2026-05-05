@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>إنشاء راتب جديد</h3>

    <form action="{{ route('hr.salaries.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>الموظف</label>
            <select name="employee_id" class="form-control" required>
                <option value="">اختر الموظف</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>الراتب الأساسي</label>
                <input name="base_salary" class="form-control" required />
            </div>
            <div class="col-md-4 mb-3">
                <label>نسبة العمولة</label>
                <input name="commission_rate" class="form-control" value="0" />
            </div>
            <div class="col-md-4 mb-3">
                <label>نوع العمولة</label>
                <select name="commission_type" class="form-control">
                    <option value="fixed_rate">ثابتة</option>
                    <option value="sales_based">على المبيعات</option>
                    <option value="invoices_based">على الفواتير</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label>تاريخ بدء السريان</label>
            <input type="date" name="effective_date" class="form-control" required />
        </div>

        <button class="btn btn-primary">حفظ</button>
        <a href="{{ route('hr.salaries.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
