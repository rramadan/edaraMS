@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <form action="{{ route('inventories.update', $inventory) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="h4 mb-0 text-primary"><i class="fas fa-edit mr-2"></i>تعديل بيانات المنتج</h3>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">
                        <i class="fas fa-save mr-1"></i> حفظ التغييرات
                    </button>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row">
                    {{-- العمود الأول: البيانات الأساسية والتسعير --}}
                    <div class="col-lg-8">
                        {{-- كرت البيانات الأساسية --}}
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white font-weight-bold">
                                <i class="fas fa-info-circle text-muted mr-1"></i> البيانات الأساسية
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="product_name" class="font-weight-bold">اسم المنتج <span class="text-danger">*</span></label>
                                    <input type="text" name="product_name" class="form-control" value="{{ old('product_name', $inventory->product_name) }}" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="category_id">التصنيف <span class="text-danger">*</span></label>
                                            <select name="category_id" class="form-control" required>
                                                <option value="">اختر تصنيف</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id', $inventory->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="barcode">باركود</label>
                                            <input type="text" name="barcode" class="form-control" value="{{ old('barcode', $inventory->barcode) }}" placeholder="أو امسح الرمز ضوئياً">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="description">الوصف</label>
                                    <textarea name="description" class="form-control" rows="3">{{ old('description', $inventory->description) }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- كرت التسعير والمخزون --}}
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white font-weight-bold">
                                <i class="fas fa-coins text-muted mr-1"></i> التسعير والمخزون
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="purchase_price">سعر الشراء <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="number" step="0.01" name="purchase_price" class="form-control" value="{{ old('purchase_price', $inventory->purchase_price) }}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="selling_price">سعر البيع <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" name="selling_price" class="form-control font-weight-bold text-success" value="{{ old('selling_price', $inventory->selling_price) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wholesale_price">سعر الجملة</label>
                                            <input type="number" step="0.01" name="wholesale_price" class="form-control" value="{{ old('wholesale_price', $inventory->wholesale_price) }}">
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="quantity">الكمية الحالية <span class="text-danger">*</span></label>
                                            <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $inventory->quantity) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="low_stock_alert">تنبيه عند انخفاض الكمية لـ <span class="text-danger">*</span></label>
                                            <input type="number" name="low_stock_alert" class="form-control border-warning" value="{{ old('low_stock_alert', $inventory->low_stock_alert) }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- العمود الثاني: الإعدادات والوسائط --}}
                    <div class="col-lg-4">
                        {{-- كرت الصورة --}}
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white font-weight-bold text-center">صورة المنتج</div>
                            <div class="card-body text-center">
                                <div id="image-preview" class="mb-3 rounded border bg-light d-flex align-items-center justify-content-center" style="height: 200px; overflow: hidden;">
                                    @if($inventory->image)
                                        <img src="{{ asset('storage/' . $inventory->image) }}" style="max-width: 200px; max-height: 200px;" alt="Product Image">
                                    @else
                                        <span class="text-muted">لا توجد صورة</span>
                                    @endif
                                </div>
                                <div class="custom-file text-left">
                                    <input type="file" name="image" class="custom-file-input" id="image" accept="image/*">
                                    <label class="custom-file-label" for="image">اختر ملفاً لتغيير الصورة</label>
                                </div>
                            </div>
                        </div>

                        {{-- كرت التوفر والإعدادات --}}
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white font-weight-bold">الإعدادات</div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="unit">وحدة القياس <span class="text-danger">*</span></label>
                                    <select name="unit" id="unit-input" class="form-control shadow-none" required>
                                        <option value="">اختر وحدة</option>
                                        @foreach($units as $unit)
                                            <option value="{{ $unit->name }}" {{ old('unit', $inventory->unit) == $unit->name ? 'selected' : '' }}>{{ $unit->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="branch_id">الفرع <span class="text-danger">*</span></label>
                                    <select name="branch_id" class="form-control shadow-none" required>
                                        <option value="" disabled selected>اختر فرع</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ old('branch_id', $inventory->branch_id) == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="custom-control custom-switch mb-2">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" class="custom-control-input" id="is_active" value="1" {{ old('is_active', $inventory->is_active) ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold" for="is_active">المنتج نشط</label>
                                </div>

                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" name="is_shared" class="custom-control-input" id="is_shared" {{ old('is_shared', $inventory->is_shared) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_shared">مشترك بين الفروع</label>
                                </div>

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="hidden" name="has_expiry" value="0">
                                    <input type="checkbox" name="has_expiry" class="custom-control-input" id="has_expiry" value="1" {{ old('has_expiry', $inventory->has_expiry) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="has_expiry">يحتوي على صلاحية</label>
                                </div>

                                <div class="form-group border-top pt-3 mt-3">
                                    <label class="d-block">البيع عبر الإنترنت</label>
                                    <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                        <label class="btn btn-outline-success btn-sm flex-fill {{ old('is_online', $inventory->is_online) == '1' ? 'active' : '' }}">
                                            <input type="radio" name="is_online" value="1" id="is_online_yes" {{ old('is_online', $inventory->is_online) == '1' ? 'checked' : '' }}> متاح
                                        </label>
                                        <label class="btn btn-outline-secondary btn-sm flex-fill {{ old('is_online', $inventory->is_online) == '0' ? 'active' : '' }}">
                                            <input type="radio" name="is_online" value="0" id="is_online_no" {{ old('is_online', $inventory->is_online) == '0' ? 'checked' : '' }}> غير متاح
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @include('inventories.partials.units-manager')

                <div class="text-center pb-5 mt-2">
                    <button type="submit" class="btn btn-primary btn-lg px-5 shadow">
                        <i class="fas fa-sync-alt mr-2"></i> تحديث بيانات المنتج
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('image-preview');
        preview.innerHTML = '';

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.maxWidth = '200px';
                img.style.maxHeight = '200px';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
