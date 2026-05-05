@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تقرير العمولات - حسابي</h3>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>الشهر</th>
                <th>السنة</th>
                <th>المبيعات</th>
                <th>قيمة العمولة</th>
            </tr>
        </thead>
        <tbody>
            @foreach($commissions as $c)
            <tr>
                <td>{{ $c->month }}</td>
                <td>{{ $c->year }}</td>
                <td>{{ number_format($c->total_sales,2) }}</td>
                <td>{{ number_format($c->commission_amount,2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $commissions->links() }}
</div>
@endsection
