@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تعديل كارت الراتب</h3>

    <form action="{{ route('hr.payslips.update', $payslip) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>الراتب الأساسي</label>
            <input name="basic_salary" class="form-control" value="{{ old('basic_salary', $payslip->basic_salary) }}" required />
        </div>

        <div class="row">
            <div class="col-md-3 mb-3">
                <label>الإضافات</label>
                <input name="additions" class="form-control" value="{{ old('additions', $payslip->additions) }}" />
            </div>
            <div class="col-md-3 mb-3">
                <label>الخصومات</label>
                <input name="deductions" class="form-control" value="{{ old('deductions', $payslip->deductions) }}" />
            </div>
            <div class="col-md-3 mb-3">
                <label>العمولات</label>
                <input name="commissions" class="form-control" value="{{ old('commissions', $payslip->commissions) }}" />
            </div>
            <div class="col-md-3 mb-3">
                <label>الخصومات من السلف</label>
                <input name="advances_deducted" class="form-control" value="{{ old('advances_deducted', $payslip->advances_deducted) }}" />
            </div>
        </div>

        <div class="mb-3">
            <label>ملاحظات</label>
            <textarea name="notes" class="form-control">{{ old('notes', $payslip->notes) }}</textarea>
        </div>

        <button class="btn btn-primary">حفظ</button>
        <a href="{{ route('hr.payslips.show', $payslip) }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
