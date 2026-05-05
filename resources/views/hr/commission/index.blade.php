@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>العمولات</h3>
            @can('hr-manage')
            <a href="{{ route('hr.commissions.create') }}" class="btn btn-primary">حساب عمولة</a>
        @endcan
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>الموظف</th>
                <th>الشهر</th>
                <th>المبيعات</th>
                <th>العمولة</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($commissions as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->employee?->name ?? '—' }}</td>
                <td>{{ $c->month }}/{{ $c->year }}</td>
                <td>{{ number_format($c->total_sales,2) }}</td>
                <td>{{ number_format($c->commission_amount,2) }}</td>
                <td>
                    <a href="{{ route('hr.commissions.show', $c) }}" class="btn btn-sm btn-info">عرض</a>
                    @can('hr-manage')
                        <a href="{{ route('hr.commissions.edit', $c) }}" class="btn btn-sm btn-warning">تعديل</a>
                    @endcan
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $commissions->links() }}
</div>
@endsection
