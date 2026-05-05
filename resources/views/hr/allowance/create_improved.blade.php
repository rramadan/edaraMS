@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-2">
                <i class="fas fa-plus-circle"></i> تسجيل عهدة جديدة
            </h2>
            <p class="text-muted">ملء النموذج أدناه لإضافة عهدة جديدة</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('hr.allowances.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> العودة
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> فشل التحقق من البيانات:
            <ul class="mb-0 ms-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('hr.allowances.store') }}" method="POST" novalidate>
                        @csrf

                        <!-- Employee Selection -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-user"></i> اختر الموظف
                                <span class="text-danger">*</span>
                            </label>
                            <select name="employee_id" class="form-select form-select-lg @error('employee_id') is-invalid @enderror">
                                <option value="">-- اختر الموظف --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }} @if($emp->department) ({{ $emp->department }}) @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Item Type -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-list"></i> نوع العنصر
                                <span class="text-danger">*</span>
                            </label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="item_type" id="type_cash" value="cash" {{ old('item_type') === 'cash' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="type_cash">
                                            <i class="fas fa-money-bill text-success"></i> نقد
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="item_type" id="type_device" value="device" {{ old('item_type') === 'device' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="type_device">
                                            <i class="fas fa-laptop text-info"></i> جهاز
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="item_type" id="type_inventory" value="inventory" {{ old('item_type') === 'inventory' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="type_inventory">
                                            <i class="fas fa-boxes text-warning"></i> مخزون
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="item_type" id="type_other" value="other" {{ old('item_type') === 'other' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="type_other">
                                            <i class="fas fa-tag text-secondary"></i> أخرى
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('item_type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-align-left"></i> الوصف
                                <span class="text-danger">*</span>
                            </label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="أدخل وصف العهدة بالتفصيل...">{{ old('description') }}</textarea>
                            <small class="form-text text-muted">أدخل تفاصيل العهدة مثل: الموديل، الحالة، المواصفات، إلخ</small>
                            @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Amount (for cash only) -->
                        <div class="mb-4" id="amountSection" style="display: none;">
                            <label class="form-label fw-bold">
                                <i class="fas fa-coins"></i> المبلغ (ريال سعودي)
                            </label>
                            <div class="input-group">
                                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" step="0.01" min="0" placeholder="0.00" value="{{ old('amount') }}">
                                <span class="input-group-text">ر.س</span>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Issued Date -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-calendar"></i> تاريخ الإصدار
                                <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="issued_date" class="form-control @error('issued_date') is-invalid @enderror" value="{{ old('issued_date', now()->format('Y-m-d')) }}">
                            @error('issued_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-sticky-note"></i> ملاحظات إضافية
                            </label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="ملاحظات إضافية...">{{ old('notes') }}</textarea>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                <i class="fas fa-save"></i> تسجيل العهدة
                            </button>
                            <a href="{{ route('hr.allowances.index') }}" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-times"></i> إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body">
                    <h6 class="card-title mb-3">
                        <i class="fas fa-lightbulb text-warning"></i> تلميحات مفيدة
                    </h6>
                    <div class="list-unstyled">
                        <div class="mb-3">
                            <strong>أنواع العهد:</strong>
                            <ul class="small mt-2">
                                <li><i class="fas fa-money-bill text-success"></i> <strong>نقد:</strong> السلف والمتوجبات النقدية</li>
                                <li><i class="fas fa-laptop text-info"></i> <strong>أجهزة:</strong> أجهزة الحاسوب والهواتف</li>
                                <li><i class="fas fa-boxes text-warning"></i> <strong>مخزون:</strong> المواد والمستلزمات</li>
                                <li><i class="fas fa-tag text-secondary"></i> <strong>أخرى:</strong> أشياء أخرى</li>
                            </ul>
                        </div>
                        <hr>
                        <div>
                            <strong>معلومات مهمة:</strong>
                            <ul class="small mt-2">
                                <li>تأكد من اختيار الموظف الصحيح</li>
                                <li>أكتب وصفاً واضحاً وشاملاً</li>
                                <li>للنقد، أدخل المبلغ بدقة</li>
                                <li>يمكن التعديل لاحقاً إذا لزم الحال</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Show/hide amount field based on item type
    document.querySelectorAll('input[name="item_type"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const amountSection = document.getElementById('amountSection');
            amountSection.style.display = this.value === 'cash' ? 'block' : 'none';
        });
    });

    // Trigger change event on page load
    const checkedRadio = document.querySelector('input[name="item_type"]:checked');
    if (checkedRadio) {
        checkedRadio.dispatchEvent(new Event('change'));
    }
</script>
@endsection
