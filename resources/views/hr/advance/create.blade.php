@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>طلب سلفة</h3>

    <form action="{{ route('hr.advances.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>الموظف</label>
            <select name="employee_id" class="form-control" required>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>المبلغ</label>
            <input name="amount" class="form-control" required />
        </div>

        <div class="mb-3">
            <label>عدد الأقساط</label>
            <input name="installments" class="form-control" value="1" required />
        </div>

        <div class="mb-3">
            <label>السبب</label>
            <textarea name="reason" class="form-control" required></textarea>
        </div>

        <button class="btn btn-primary">إرسال</button>
        <a href="{{ route('hr.advances.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
