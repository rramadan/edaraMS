@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تعديل العمولة</h3>

    <form action="{{ route('hr.commissions.update', $commission) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>إجمالي المبيعات</label>
            <input name="total_sales" class="form-control" value="{{ old('total_sales', $commission->total_sales) }}" />
        </div>

        <div class="mb-3">
            <label>ملاحظات</label>
            <textarea name="notes" class="form-control">{{ old('notes', $commission->notes) }}</textarea>
        </div>

        <button class="btn btn-primary">حفظ</button>
        <a href="{{ route('hr.commissions.show', $commission) }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
