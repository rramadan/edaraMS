@extends("layouts.app")

@section("content")
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>إضافة تحصيل نقدي للمورد: {{ $supplier->name }}</h2>
                <a href="{{ route("suppliers.show", $supplier->id) }}" class="btn btn-secondary">رجوع</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">بيانات التحصيل النقدي</div>
                <div class="card-body">
                    <form action="{{ route("suppliers.add-cash-collection.store", $supplier->id) }}" method="POST">
                        @csrf
                        
                        <div class="form-group mb-3">
                            <label for="amount">المبلغ</label>
                            <input type="number" name="amount" id="amount" class="form-control" step="0.01" min="0.01" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="collection_date">تاريخ التحصيل</label>
                            <input type="date" name="collection_date" id="collection_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="branch_id">الفرع</label>
                            <select name="branch_id" id="branch_id" class="form-control" required>
                                <option value="">اختر الفرع</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="payer_name">اسم المخرج</label>
                            <input type="text" name="payer_name" id="payer_name" class="form-control" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="notes">ملاحظات</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-success">إضافة التحصيل</button>
                        <a href="{{ route("suppliers.show", $supplier->id) }}" class="btn btn-secondary">إلغاء</a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-info">
                <div class="card-header bg-info text-white">معلومات المورد</div>
                <div class="card-body">
                    <p><strong>الاسم:</strong> {{ $supplier->name }}</p>
                    <p><strong>الهاتف:</strong> {{ $supplier->phone ?? "غير متوفر" }}</p>
                    <p><strong>صافي المديونية:</strong> {{ number_format($supplier->balance, 2) }} جنية مصرى</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
