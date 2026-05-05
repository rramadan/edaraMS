@extends('layouts.app')

@section('title', 'تقرير الحضور الشهري')

@section('content')
<div class="container mt-4">
    <h3>تقرير الحضور لشهر {{ $month }} / {{ $year }}</h3>

    <div class="mb-3">
        <strong>إجمالي الأيام:</strong> {{ $summary['total_days'] }}
        &nbsp;|&nbsp; <strong>حاضر:</strong> {{ $summary['present_days'] }}
        &nbsp;|&nbsp; <strong>غائب:</strong> {{ $summary['absent_days'] }}
        &nbsp;|&nbsp; <strong>متأخر:</strong> {{ $summary['late_days'] }}
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>الموظف</th>
                <th>تاريخ</th>
                <th>دخول</th>
                <th>خروج</th>
                <th>ساعات العمل</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $a)
            <tr>
                <td>{{ $a->id }}</td>
                <td>{{ $a->employee?->name ?? '—' }}</td>
                <td>{{ $a->attendance_date->format('Y-m-d') }}</td>
                <td>{{ $a->check_in ?? '—' }}</td>
                <td>{{ $a->check_out ?? '—' }}</td>
                <td>{{ $a->worked_hours ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
