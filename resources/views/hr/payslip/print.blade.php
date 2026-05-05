@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card p-3">
        <h4 class="mb-3">مفردات راتب - {{ $payslip->employee?->name ?? '' }}</h4>
        <p>الشهر: {{ $payslip->month }} / {{ $payslip->year }}</p>
        <table class="table table-borderless">
            <tr><td>الراتب الأساسي</td><td>{{ number_format($payslip->basic_salary,2) }}</td></tr>
            <tr><td>الإضافات</td><td>{{ number_format($payslip->additions,2) }}</td></tr>
            <tr><td>الخصومات</td><td>{{ number_format($payslip->deductions,2) }}</td></tr>
            <tr><td>العمولات</td><td>{{ number_format($payslip->commissions,2) }}</td></tr>
            <tr><td>السلف المخصومة</td><td>{{ number_format($payslip->advances_deducted,2) }}</td></tr>
            <tr><th>صافي الراتب</th><th>{{ number_format($payslip->net_salary,2) }}</th></tr>
        </table>
    </div>
    <script>window.print();</script>
</div>
@endsection
