@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تسجيل/حساب عمولة</h3>

    <form action="{{ route('hr.commissions.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>الموظف</label>
            <select name="employee_id" class="form-control">
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>الشهر</label>
                <input name="month" class="form-control" />
            </div>
            <div class="col-md-4 mb-3">
                <label>السنة</label>
                <input name="year" class="form-control" />
            </div>
            <div class="col-md-4 mb-3">
                <label>إجمالي المبيعات</label>
                <input name="total_sales" class="form-control" value="0" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>نوع الحساب</label>
                <select name="calculation_type" class="form-control">
                    <option value="sales_based">على المبيعات</option>
                    <option value="invoices_based">حسب الفواتير</option>
                    <option value="fixed_rate">معدل ثابت</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label>نسبة/قيمة العمولة</label>
                <input name="commission_rate" class="form-control" value="0" />
            </div>
            <div class="col-md-4 mb-3">
                <label>عدد الفواتير</label>
                <input name="number_of_invoices" class="form-control" value="0" />
            </div>
        </div>

        <div class="mb-3">
            <label>مكافأة إضافية (اختياري)</label>
            <input name="bonus_amount" class="form-control" value="0" />
        </div>

        <div class="mb-3">
            <label>ملاحظات</label>
            <textarea name="notes" class="form-control">{{ old('notes') }}</textarea>
        </div>

        <button class="btn btn-primary">حفظ</button>
        <a href="{{ route('hr.commissions.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
