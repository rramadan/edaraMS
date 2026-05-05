@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>طلبات السلف</h3>
        @can('hr-create')
            <a href="{{ route('hr.advances.create') }}" class="btn btn-primary">طلب سلفة</a>
        @endcan
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>الموظف</th>
                <th>المبلغ</th>
                <th>الحالة</th>
                <th>تاريخ الطلب</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($advances as $adv)
            <tr>
                <td>{{ $adv->id }}</td>
                <td>{{ $adv->employee?->name ?? '—' }}</td>
                <td>{{ number_format($adv->amount,2) }}</td>
                <td>{{ $adv->status }}</td>
                <td>{{ optional($adv->request_date)->format('Y-m-d') }}</td>
                <td>
                    <a href="{{ route('hr.advances.show', $adv) }}" class="btn btn-sm btn-info">عرض</a>
                    @can('hr-manage')
                        <a href="{{ route('hr.advances.edit', $adv) }}" class="btn btn-sm btn-warning">تعديل</a>
                    @endcan
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $advances->links() }}
</div>
@endsection
