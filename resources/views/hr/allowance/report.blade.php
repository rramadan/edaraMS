@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تقرير العهد (النشطة)</h3>

    <p>إجمالي العناصر النشطة: {{ $summary['total_items'] ?? 0 }}</p>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>الموظف</th>
                <th>النوع</th>
                <th>الوصف</th>
                <th>تاريخ الإصدار</th>
            </tr>
        </thead>
        <tbody>
            @foreach($allowances as $a)
            <tr>
                <td>{{ $a->id }}</td>
                <td>{{ $a->employee?->name ?? '—' }}</td>
                <td>{{ $a->item_type }}</td>
                <td>{{ Str::limit($a->description,60) }}</td>
                <td>{{ optional($a->issued_date)->format('Y-m-d') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $allowances->links() }}
</div>
@endsection
