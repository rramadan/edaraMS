@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>مفردات الراتب</h3>

    <div class="card">
        <div class="card-body">
            <p><strong>الموظف:</strong> {{ $payslip->employee?->name ?? '—' }}</p>
            <p><strong>الشهر/السنة:</strong> {{ $payslip->month }}/{{ $payslip->year }}</p>
            <p><strong>الراتب الأساسي:</strong> {{ number_format($payslip->basic_salary, 2) }}</p>
            <p><strong>الإضافات:</strong> {{ number_format($payslip->additions, 2) }}</p>
            <p><strong>الخصومات:</strong> {{ number_format($payslip->deductions, 2) }}</p>
            <p><strong>أيام الغياب:</strong> {{ $payslip->absent_days }}</p>
            <p><strong>الأجر اليومي:</strong> {{ number_format($payslip->daily_salary, 2) }}</p>
            <p><strong>خصم الغياب:</strong> {{ number_format($payslip->attendance_deduction, 2) }}</p>
            <p><strong>العمولات:</strong> {{ number_format($payslip->commissions, 2) }}</p>
            <p><strong>السلف المخصومة:</strong> {{ number_format($payslip->advances_deducted, 2) }}</p>
            <p><strong>صافي الراتب:</strong> {{ number_format($payslip->net_salary, 2) }}</p>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('hr.payslips.print', $payslip) }}" class="btn btn-primary">طباعة</a>
        <a href="{{ route('hr.payslips.export-pdf', $payslip) }}" class="btn btn-danger">تحميل PDF</a>
        <a href="{{ route('hr.payslips.index') }}" class="btn btn-secondary">عودة</a>
    </div>
</div>
@endsection
