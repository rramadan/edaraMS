@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>عهدتي</h3>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>النوع</th>
                <th>الوصف</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            @foreach($allowances as $a)
            <tr>
                <td>{{ $a->id }}</td>
                <td>{{ $a->item_type }}</td>
                <td>{{ Str::limit($a->description, 60) }}</td>
                <td>{{ $a->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $allowances->links() }}
</div>
@endsection
