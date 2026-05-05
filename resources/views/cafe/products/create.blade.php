@extends('layouts.app')

@section('title', 'إضافة منتج جديد')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">إضافة منتج جديد للكافيه</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('cafe.products.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">اسم المنتج <span class="text-danger">*</span></label>
                                    <input type="text" name="product_name" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">التصنيف <span class="text-danger">*</span></label>
                                    <select name="category_id" class="form-select" required>
                                        <option value="">اختر التصنيف</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">سعر التكلفة <span class="text-danger">*</span></label>
                                    <input type="number" name="purchase_price" class="form-control" step="0.01" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">سعر البيع <span class="text-danger">*</span></label>
                                    <input type="number" name="selling_price" class="form-control" step="0.01" min="0" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">الكمية <span class="text-danger">*</span></label>
                                    <input type="number" name="quantity" class="form-control" min="0" value="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">الوحدة <span class="text-danger">*</span></label>
                                    <select name="unit" class="form-select" required>
                                        <option value="قطعة">قطعة</option>
                                        <option value="كوب">كوب</option>
                                        <option value="جرام">جرام</option>
                                        <option value="كيلو">كيلو</option>
                                        <option value=" لتر">لتر</option>
                                        <option value="مل">مل</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الباركود (اختياري)</label>
                            <input type="text" name="barcode" class="form-control">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('cafe.products.index') }}" class="btn btn-secondary">رجوع</a>
                            <button type="submit" class="btn btn-primary">حفظ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

