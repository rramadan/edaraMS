@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>تسجيل عملية قبض</h3>
        <a href="{{ route('hr.accounts.index') }}" class="btn btn-secondary">رجوع لكشف الحساب</a>
    </div>

    @include('partials.alerts')

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('hr.accounts.store-payment') }}">
                @csrf
                <div class="row gy-3">
                    <div class="col-md-6">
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
                    <div class="col-md-6">
                        <label class="form-label">المبلغ</label>
                        <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                    </div>
                    @if($selectedEmployee)
                        <div class="col-12">
                            <div class="alert alert-info">
                                رصيد الموظف الحالي: {{ number_format($selectedEmployee->currentBalance(), 2) }}
                            </div>
                        </div>
                    @endif
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">حفظ القبض</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
