@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تفاصيل التقييم</h3>

    <div class="card">
        <div class="card-body">
            <p><strong>الموظف:</strong> {{ $performance->employee?->name ?? '—' }}</p>
            <p><strong>الشهر/السنة:</strong> {{ $performance->month }}/{{ $performance->year }}</p>
            <p><strong>النتيجة الكلية:</strong> {{ $performance->overall_score }}</p>
            <p><strong>ملاحظات:</strong> {{ $performance->feedback ?? '—' }}</p>
        </div>
    </div>

    <a href="{{ route('hr.performances.index') }}" class="btn btn-secondary mt-3">عودة</a>
</div>
@endsection
