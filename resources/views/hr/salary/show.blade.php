@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تفاصيل الراتب</h3>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>الموظف:</strong> {{ $salary->employee?->name ?? '—' }}</p>
            <p><strong>الراتب الأساسي:</strong> {{ number_format($salary->base_salary, 2) }}</p>
            <p><strong>نسبة العمولة:</strong> {{ $salary->commission_rate }}%</p>
            <p><strong>نوع العمولة:</strong> {{ $salary->commission_type }}</p>
            <p><strong>تاريخ السريان:</strong> {{ optional($salary->effective_date)->format('Y-m-d') }}</p>
            <p><strong>ملاحظات:</strong> {{ $salary->notes ?? '—' }}</p>
        </div>
    </div>

    <a href="{{ route('hr.salaries.index') }}" class="btn btn-secondary">عودة</a>
    @can('hr-manage')
        <a href="{{ route('hr.salaries.edit', $salary) }}" class="btn btn-warning">تعديل</a>
    @endcan
</div>
@endsection
