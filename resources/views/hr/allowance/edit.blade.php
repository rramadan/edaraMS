@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-2">
                <i class="fas fa-edit"></i> تعديل العهدة #{{ $allowance->id }}
            </h2>
            <p class="text-muted">تعديل تفاصيل العهدة (متاح فقط للعهد النشطة)</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('hr.allowances.show', $allowance) }}" class="btn btn-outline-secondary">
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

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0">
                        <span class="badge bg-success float-end">نشطة</span>
                        تعديل العهدة
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('hr.allowances.update', $allowance) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Display Only Fields -->
                        <div class="pb-3 mb-4 border-bottom">
                            <h6 class="fw-bold mb-3">معلومات عامة (غير قابلة للتعديل)</h6>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted small">الموظف</label>
                                    <p class="fs-5 fw-bold">
                                        {{ $allowance->employee?->name ?? 'غير محدد' }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted small">نوع العنصر</label>
                                    <p class="fs-5 fw-bold">
                                        @php
                                            $typeIcons = [
                                                'cash' => ['name' => 'نقد', 'icon' => 'fa-money-bill'],
                                                'device' => ['name' => 'جهاز', 'icon' => 'fa-laptop'],
                                                'inventory' => ['name' => 'مخزون', 'icon' => 'fa-boxes'],
                                                'other' => ['name' => 'أخرى', 'icon' => 'fa-tag']
                                            ];
                                            $type = $typeIcons[$allowance->item_type] ?? ['name' => 'غير معروف', 'icon' => 'fa-question'];
                                        @endphp
                                        <i class="fas {{ $type['icon'] }}"></i> {{ $type['name'] }}
                                    </p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label text-muted small">تاريخ الإصدار</label>
                                    <p class="fs-5">{{ optional($allowance->issued_date)->format('Y-m-d') }}</p>
                                </div>
                                @if($allowance->amount)
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">المبلغ</label>
                                        <p class="fs-5 fw-bold text-success">
                                            {{ Number::currency($allowance->amount, 'SAR', 'ar') }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Editable Fields -->
                        <h6 class="fw-bold mb-3">معلومات قابلة للتعديل</h6>

                        <!-- Item Type -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-list"></i> نوع العنصر
                                <span class="text-danger">*</span>
                            </label>
                            <select name="item_type" class="form-select @error('item_type') is-invalid @enderror" required>
                                <option value="cash" {{ $allowance->item_type === 'cash' ? 'selected' : '' }}>نقد</option>
                                <option value="device" {{ $allowance->item_type === 'device' ? 'selected' : '' }}>جهاز</option>
                                <option value="inventory" {{ $allowance->item_type === 'inventory' ? 'selected' : '' }}>مخزون</option>
                                <option value="other" {{ $allowance->item_type === 'other' ? 'selected' : '' }}>أخرى</option>
                            </select>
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
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" required>{{ old('description', $allowance->description) }}</textarea>
                            <small class="form-text text-muted">وصف تفصيلي للعهدة</small>
                            @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Amount -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-coins"></i> المبلغ (ريال سعودي)
                            </label>
                            <div class="input-group">
                                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" step="0.01" min="0" value="{{ old('amount', $allowance->amount) }}">
                                <span class="input-group-text">ر.س</span>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-sticky-note"></i> ملاحظات إضافية
                            </label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes', $allowance->notes) }}</textarea>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                <i class="fas fa-save"></i> حفظ التغييرات
                            </button>
                            <a href="{{ route('hr.allowances.show', $allowance) }}" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-times"></i> إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title mb-3">
                        <i class="fas fa-info-circle"></i> تنويهات مهمة
                    </h6>
                    <ul class="small list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-check-circle"></i>
                            <strong>لا يمكن تعديل:</strong> الموظف والنوع الأساسي
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-lock"></i>
                            <strong>محمي:</strong> تاريخ الإصدار والمبلغ الأساسي
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-edit"></i>
                            <strong>قابل للتعديل:</strong> الوصف والملاحظات فقط
                        </li>
                        <li>
                            <i class="fas fa-alert-circle"></i>
                            <strong>تحذير:</strong> لا يمكن تعديل عهدة غير نشطة
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Current Info Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-light border-bottom">
                    <h6 class="mb-0">معلومات العهدة</h6>
                </div>
                <div class="card-body small">
                    <p class="mb-2">
                        <strong>معرّف العهدة:</strong><br>
                        <code>#{{ $allowance->id }}</code>
                    </p>
                    <p class="mb-2">
                        <strong>تاريخ الإنشاء:</strong><br>
                        {{ optional($allowance->created_at)->format('Y-m-d H:i') }}
                    </p>
                    <p class="mb-0">
                        <strong>آخر تحديث:</strong><br>
                        {{ optional($allowance->updated_at)->format('Y-m-d H:i') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
