@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تصدير كروت الرواتب</h3>
    <p>تحميل مجموعة كروت الرواتب المحددة.</p>

    <ul class="list-group">
        @foreach($payslips as $p)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $p->employee?->name ?? '—' }} — {{ $p->month }}/{{ $p->year }}
                <a href="{{ route('hr.payslips.print', $p) }}" class="btn btn-sm btn-primary">طباعة</a>
            </li>
        @endforeach
    </ul>
</div>
@endsection
