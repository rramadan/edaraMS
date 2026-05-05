@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تعديل طلب السلفة</h3>

    <form action="{{ route('hr.advances.update', $advance) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>المبلغ</label>
            <input name="amount" class="form-control" value="{{ old('amount', $advance->amount) }}" required />
        </div>

        <div class="mb-3">
            <label>الأقساط</label>
            <input name="installments" class="form-control" value="{{ old('installments', $advance->installments) }}" required />
        </div>

        <div class="mb-3">
            <label>السبب</label>
            <textarea name="reason" class="form-control">{{ old('reason', $advance->reason) }}</textarea>
        </div>

        <button class="btn btn-primary">حفظ</button>
        <a href="{{ route('hr.advances.show', $advance) }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
