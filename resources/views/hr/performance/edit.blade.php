@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تعديل تقييم الأداء</h3>

    <form action="{{ route('hr.performances.update', $performance) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>إجمالي المبيعات</label>
            <input name="total_sales" class="form-control" value="{{ old('total_sales', $performance->total_sales) }}" />
        </div>

        <div class="mb-3">
            <label>ملاحظات</label>
            <textarea name="feedback" class="form-control">{{ old('feedback', $performance->feedback) }}</textarea>
        </div>

        <button class="btn btn-primary">حفظ</button>
        <a href="{{ route('hr.performances.show', $performance) }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
