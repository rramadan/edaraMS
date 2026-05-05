@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تقرير الأداء - حسابي</h3>

    <p>متوسط التقييم: {{ number_format($averageScore ?? 0, 2) }}</p>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>الشهر</th>
                <th>السنة</th>
                <th>النتيجة الكلية</th>
                <th>ملاحظات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($performances as $p)
            <tr>
                <td>{{ $p->month }}</td>
                <td>{{ $p->year }}</td>
                <td>{{ $p->overall_score }}</td>
                <td>{{ $p->feedback ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $performances->links() }}
</div>
@endsection
