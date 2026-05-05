@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تفاصيل العمولة</h3>

    <div class="card">
        <div class="card-body">
            <p><strong>الموظف:</strong> {{ $commission->employee?->name ?? '—' }}</p>
            <p><strong>الشهر/السنة:</strong> {{ $commission->month }}/{{ $commission->year }}</p>
            <p><strong>إجمالي المبيعات:</strong> {{ number_format($commission->total_sales,2) }}</p>
            <p><strong>قيمة العمولة:</strong> {{ number_format($commission->commission_amount,2) }}</p>
            <p><strong>ملاحظات:</strong> {{ $commission->notes ?? '—' }}</p>
        </div>
    </div>

    <a href="{{ route('hr.commissions.index') }}" class="btn btn-secondary mt-3">عودة</a>
</div>
@endsection
