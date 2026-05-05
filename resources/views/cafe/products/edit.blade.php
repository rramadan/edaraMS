@extends('layouts.app')

@section('title', 'تعديل منتج')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">تعديل منتج الكافيه</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('cafe.products.update', $product->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">اسم المنتج <span class="text-danger">*</span></label>
                                    <input type="text" name="product_name" class="form-control" value="{{ $product->product_name }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">التصنيف <span class="text-danger">*</span></label>
                                    <select name="category_id" class="form-select" required>
                                        <option value="">اختر التصنيف</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">سعر التكلفة <span class="text-danger">*</span></label>
                                    <input type="number" name="purchase_price" class="form-control" step="0.01" min="0" value="{{ $product->purchase_price }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">سعر البيع <span class="text-danger">*</span></label>
                                    <input type="number" name="selling_price" class="form-control" step="0.01" min="0" value="{{ $product->selling_price }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">الكمية <span class="text-danger">*</span></label>
                                    <input type="number" name="quantity" class="form-control" min="0" value="{{ $product->quantity }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">الوحدة <span class="text-danger">*</span></label>
                                    <select name="unit" class="form-select" required>
                                        <option value="قطعة" {{ $product->unit == 'قطعة' ? 'selected' : '' }}>قطعة</option>
                                        <option value="كوب" {{ $product->unit == 'كوب' ? 'selected' : '' }}>كوب</option>
                                        <option value="جرام" {{ $product->unit == 'جرام' ? 'selected' : '' }}>جرام</option>
                                        <option value="كيلو" {{ $product->unit == 'كيلو' ? 'selected' : '' }}>كيلو</option>
                                        <option value="لتر" {{ $product->unit == 'لتر' ? 'selected' : '' }}>لتر</option>
                                        <option value="مل" {{ $product->unit == 'مل' ? 'selected' : '' }}>مل</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الباركود (اختياري)</label>
                            <input type="text" name="barcode" class="form-control" value="{{ $product->barcode }}">
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" {{ $product->is_active ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive">نشط</label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('cafe.products.index') }}" class="btn btn-secondary">رجوع</a>
                            <button type="submit" class="btn btn-primary">تحديث</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

