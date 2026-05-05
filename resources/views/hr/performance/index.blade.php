@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>تقييمات الأداء</h3>
        @can('hr-manage')
            <a href="{{ route('hr.performances.create') }}" class="btn btn-primary">إنشاء تقييم</a>
        @endcan
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>الموظف</th>
                <th>الشهر</th>
                <th>النتيجة الكلية</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($performances as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->employee?->name ?? '—' }}</td>
                <td>{{ $p->month }}/{{ $p->year }}</td>
                <td>{{ $p->overall_score }}</td>
                <td>
                    <a href="{{ route('hr.performances.show', $p) }}" class="btn btn-sm btn-info">عرض</a>
                    @can('hr-manage')
                        <a href="{{ route('hr.performances.edit', $p) }}" class="btn btn-sm btn-warning">تعديل</a>
                    @endcan
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $performances->links() }}
</div>
@endsection
