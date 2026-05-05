@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3>كشف حساب الموظف</h3>
                    <p>الموظف: {{ $employee->name }}</p>
                    <p>الشهر: {{ $validated['month'] }} / {{ $validated['year'] }}</p>
                </div>
                <div>
                    <button onclick="window.print();" class="btn btn-primary">طباعة</button>
                    <a href="{{ route('hr.accounts.index', ['employee_id' => $employee->id, 'month' => $validated['month'], 'year' => $validated['year']]) }}" class="btn btn-secondary">عودة</a>
                </div>
            </div>

            <h5>تفاصيل الراتب</h5>
            <table class="table table-bordered mb-4">
                <tbody>
                    <tr><th>الراتب الأساسي</th><td>{{ number_format($statement['base_salary'], 2) }}</td></tr>
                    <tr><th>أيام الشهر</th><td>{{ $statement['days_in_month'] }}</td></tr>
                    <tr><th>أيام حضور</th><td>{{ $statement['present_days'] }}</td></tr>
                    <tr><th>أيام غياب</th><td>{{ $statement['absent_days'] }}</td></tr>
                    <tr><th>الأجر اليومي</th><td>{{ number_format($statement['daily_salary'], 2) }}</td></tr>
                    <tr><th>راتب الحضور</th><td>{{ number_format($statement['attendance_salary'], 2) }}</td></tr>
                    <tr><th>إجمالي السلف</th><td>{{ number_format($statement['total_advances'], 2) }}</td></tr>
                    <tr><th>صافي الراتب</th><td>{{ number_format($statement['net_salary'], 2) }}</td></tr>
                    <tr><th>الرصيد الحالي</th><td>{{ number_format($statement['current_balance'], 2) }}</td></tr>
                </tbody>
            </table>

            <h5>سجل المعاملات</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>النوع</th>
                        <th>المبلغ</th>
                        <th>الشهر/السنة</th>
                        <th>الملاحظات</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->type == 'settlement' ? 'تسوية' : 'قبض' }}</td>
                            <td>{{ number_format($transaction->amount, 2) }}</td>
                            <td>{{ $transaction->month ? $transaction->month . '/' . $transaction->year : '—' }}</td>
                            <td>{{ $transaction->notes }}</td>
                            <td>{{ $transaction->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">لا توجد معاملات</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
