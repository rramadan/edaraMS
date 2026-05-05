@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>سلفي</h3>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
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
                <td>{{ number_format($adv->amount,2) }}</td>
                <td>{{ $adv->status }}</td>
                <td>{{ optional($adv->request_date)->format('Y-m-d') }}</td>
                <td>
                    <a href="{{ route('hr.advances.show', $adv) }}" class="btn btn-sm btn-info">عرض</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $advances->links() }}
</div>
@endsection
