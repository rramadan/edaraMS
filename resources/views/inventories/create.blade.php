@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <form action="{{ route('inventories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="h4 mb-0 text-primary"><i class="fas fa-plus-circle mr-2"></i>إضافة منتج جديد</h3>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">
                        <i class="fas fa-save mr-1"></i> حفظ المنتج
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
                                    <input type="text" name="product_name" class="form-control" value="{{ old('product_name') }}" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="category_id">التصنيف <span class="text-danger">*</span></label>
                                            <select name="category_id" class="form-control" required>
                                                <option value="">اختر تصنيف</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="barcode">باركود</label>
                                            <input type="text" name="barcode" class="form-control" value="{{ old('barcode') }}" placeholder="أو امسح الرمز ضوئياً">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="description">الوصف</label>
                                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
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
                                            <input type="number" step="0.01" name="purchase_price" id="purchase-price-input" class="form-control" value="{{ old('purchase_price') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="selling_price">سعر البيع <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" name="selling_price" id="selling-price-input" class="form-control font-weight-bold text-success" value="{{ old('selling_price') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="wholesale_price">سعر الجملة</label>
                                            <input type="number" step="0.01" name="wholesale_price" id="wholesale-price-input" class="form-control" value="{{ old('wholesale_price') }}">
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="quantity">الكمية الحالية <span class="text-danger">*</span></label>
                                            <input type="number" name="quantity" class="form-control" value="{{ old('quantity') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="low_stock_alert">تنبيه عند انخفاض الكمية لـ <span class="text-danger">*</span></label>
                                            <input type="number" name="low_stock_alert" class="form-control border-warning" value="{{ old('low_stock_alert') }}" required>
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
                                    <span class="text-muted">لا توجد صورة</span>
                                </div>
                                <div class="custom-file text-left">
                                    <input type="file" name="image" class="custom-file-input" id="image" accept="image/*">
                                    <label class="custom-file-label" for="image">اختر ملفاً</label>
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
                                            <option value="{{ $unit->name }}" {{ old('unit') == $unit->name ? 'selected' : '' }}>{{ $unit->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="branch_id">الفرع <span class="text-danger">*</span></label>
                                    <select name="branch_id" class="form-control shadow-none" required>
                                        <option value="" disabled >اختر فرع</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ (old('branch_id') ?? session('branch_id')) == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="custom-control custom-switch mb-2">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" class="custom-control-input" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold" for="is_active">المنتج نشط</label>
                                </div>

                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" name="is_shared" class="custom-control-input" id="is_shared" {{ old('is_shared') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_shared">مشترك بين الفروع</label>
                                </div>

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="hidden" name="has_expiry" value="0">
                                    <input type="checkbox" name="has_expiry" class="custom-control-input" id="has_expiry" value="1" {{ old('has_expiry') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="has_expiry">يحتوي على صلاحية</label>
                                </div>

                                <div class="form-group border-top pt-3 mt-3">
                                    <label class="d-block">البيع عبر الإنترنت</label>
                                    <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                        <label class="btn btn-outline-success btn-sm flex-fill {{ old('is_online') == '1' ? 'active' : '' }}">
                                            <input type="radio" name="is_online" value="1" id="is_online_yes" {{ old('is_online') == '1' ? 'checked' : '' }}> متاح
                                        </label>
                                        <label class="btn btn-outline-secondary btn-sm flex-fill {{ old('is_online', '0') == '0' ? 'active' : '' }}">
                                            <input type="radio" name="is_online" value="0" id="is_online_no" {{ old('is_online', '0') == '0' ? 'checked' : '' }}> غير متاح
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
                        <i class="fas fa-plus mr-2"></i> إضافة المنتج للمخزون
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
