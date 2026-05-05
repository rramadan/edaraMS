@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>كشف حساب الموظف</h3>
        <div>
            <a href="{{ route('hr.accounts.payment') }}" class="btn btn-success">قبض</a>
            <a href="{{ route('hr.accounts.transactions') }}" class="btn btn-secondary">سجل المعاملات</a>
        </div>
    </div>

    @include('partials.alerts')

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('hr.accounts.index') }}" method="GET" class="row gy-2 gx-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">الموظف</label>
                    <select name="employee_id" class="form-control">
                        <option value="">اختر موظف</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ optional($selectedEmployee)->id == $employee->id ? 'selected' : '' }}>
                                {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">الشهر</label>
                    <select name="month" class="form-control">
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">السنة</label>
                    <input type="number" name="year" value="{{ $year }}" class="form-control" min="2020">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">عرض الكشف</button>
                </div>
            </form>
        </div>
    </div>

    @if($selectedEmployee && $statement)
        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5>ملخص الحساب: {{ $selectedEmployee->name }}</h5>
                        <p>الشهر: {{ $month }} / {{ $year }}</p>
                        <p>الرصيد الحالي: {{ number_format($statement['current_balance'], 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-header">تفاصيل الراتب</div>
                    <div class="card-body">
                        <table class="table table-borderless table-sm">
                            <tr><th>الراتب الأساسي</th><td>{{ number_format($statement['base_salary'], 2) }}</td></tr>
                            <tr><th>أيام الشهر</th><td>{{ $statement['days_in_month'] }}</td></tr>
                            <tr><th>أيام حضور</th><td>{{ $statement['present_days'] }}</td></tr>
                            <tr><th>أيام غياب</th><td>{{ $statement['absent_days'] }}</td></tr>
                            <tr><th>الأجر اليومي</th><td>{{ number_format($statement['daily_salary'], 2) }}</td></tr>
                            <tr><th>راتب الحضور</th><td>{{ number_format($statement['attendance_salary'], 2) }}</td></tr>
                            <tr><th>إجمالي السلف</th><td>{{ number_format($statement['total_advances'], 2) }}</td></tr>
                            <tr><th>صافي الراتب</th><td>{{ number_format($statement['net_salary'], 2) }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-header">السلف المتوافق عليها</div>
                    <div class="card-body">
                        @if($approvedAdvances && count($approvedAdvances) > 0)
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>المبلغ</th>
                                            <th>القسط الشهري</th>
                                            <th>الأقساط</th>
                                            <th>السبب</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($approvedAdvances as $advance)
                                            <tr>
                                                <td>{{ number_format($advance['amount'], 2) }}</td>
                                                <td>{{ number_format($advance['monthly_deduction'], 2) }}</td>
                                                <td>{{ $advance['installments'] }}</td>
                                                <td>{{ $advance['reason'] ?? 'غير محدد' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">لا توجد سلف متوافق عليها لهذا الشهر</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('hr.accounts.settle') }}" method="POST" class="mb-3">
                            @csrf
                            <input type="hidden" name="employee_id" value="{{ $selectedEmployee->id }}">
                            <input type="hidden" name="month" value="{{ $month }}">
                            <input type="hidden" name="year" value="{{ $year }}">
                            <button type="submit" class="btn btn-warning w-100">تسوية الحساب</button>
                        </form>
                        <a href="{{ route('hr.accounts.payment', ['employee_id' => $selectedEmployee->id]) }}" class="btn btn-success w-100 mb-2">قبض لموظف</a>
                        <a href="{{ route('hr.accounts.print', ['employee_id' => $selectedEmployee->id, 'month' => $month, 'year' => $year]) }}" target="_blank" class="btn btn-secondary w-100">طباعة كشف الحساب</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
