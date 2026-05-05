@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>سجل المعاملات</h3>
        <a href="{{ route('hr.accounts.index') }}" class="btn btn-secondary">رجوع لكشف الحساب</a>
    </div>

    @include('partials.alerts')

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('hr.accounts.transactions') }}" class="row gy-2 gx-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">الموظف</label>
                    <select name="employee_id" class="form-control">
                        <option value="">الكل</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ ($filters['employee_id'] ?? '') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">النوع</label>
                    <select name="type" class="form-control">
                        <option value="">الكل</option>
                        <option value="settlement" {{ ($filters['type'] ?? '') == 'settlement' ? 'selected' : '' }}>تسوية</option>
                        <option value="payment" {{ ($filters['type'] ?? '') == 'payment' ? 'selected' : '' }}>قبض</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">من تاريخ</label>
                    <input type="date" name="from_date" value="{{ $filters['from_date'] ?? '' }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">إلى تاريخ</label>
                    <input type="date" name="to_date" value="{{ $filters['to_date'] ?? '' }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">تصفية</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>الموظف</th>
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
                            <td>{{ $transaction->employee?->name ?? '—' }}</td>
                            <td>{{ $transaction->type == 'settlement' ? 'تسوية' : 'قبض' }}</td>
                            <td>{{ number_format($transaction->amount, 2) }}</td>
                            <td>{{ $transaction->month ? $transaction->month . '/' . $transaction->year : '—' }}</td>
                            <td>{{ $transaction->notes }}</td>
                            <td>{{ $transaction->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">لا توجد معاملات</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
