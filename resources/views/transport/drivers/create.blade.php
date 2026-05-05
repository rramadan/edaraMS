@extends('transport.layouts.main')

@section('title', 'إضافة سائق جديد')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-badge me-2"></i>إضافة سائق جديد</h2>
    <a href="{{ route('transport.drivers.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right me-1"></i> العودة للقائمة
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('transport.drivers.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row g-3">
                <!-- Name -->
                <div class="col-md-6">
                    <label class="form-label">الاسم <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Phone Number -->
                <div class="col-md-6">
                    <label class="form-label">رقم الهاتف <span class="text-danger">*</span></label>
                    <input type="text" name="phone_number" class="form-control" required value="{{ old('phone_number') }}">
                    @error('phone_number')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- License Number -->
                <div class="col-md-6">
                    <label class="form-label">رقم الرخصة <span class="text-danger">*</span></label>
                    <input type="text" name="license_number" class="form-control" required value="{{ old('license_number') }}">
                    @error('license_number')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- License Type -->
                <div class="col-md-6">
                    <label class="form-label">نوع الرخصة</label>
                    <input type="text" name="license_type" class="form-control" value="{{ old('license_type') }}">
                </div>

                <!-- License Expiry Date -->
                <div class="col-md-6">
                    <label class="form-label">تاريخ انتهاء الرخصة</label>
                    <input type="date" name="license_expiry_date" class="form-control" value="{{ old('license_expiry_date') }}">
                </div>

                <!-- License Image -->
                <div class="col-md-6">
                    <label class="form-label">صورة الرخصة</label>
                    <input type="file" name="license_image" class="form-control" accept="image/*">
                </div>

                <!-- Salary -->
                <div class="col-md-6">
                    <label class="form-label">الراتب الأساسي</label>
                    <input type="number" name="salary" class="form-control" value="{{ old('salary') }}" step="0.01">
                </div>

                <!-- Commission Rate -->
                <div class="col-md-6">
                    <label class="form-label">نسبة العمولة من صافي الربح (%)</label>
                    <input type="number" name="commission_rate" class="form-control" value="{{ old('commission_rate') }}" step="0.01" min="0" max="100">
                    <small class="text-muted">，例如：10 表示获得 10% 的净利润</small>
                </div>

                <!-- Branch -->
                <div class="col-md-6">
                    <label class="form-label">الفرع</label>
                    <select name="branch_id" class="form-select">
                        <option value="">اختر الفرع</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status -->
                <div class="col-md-6">
                    <label class="form-label">الحالة <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="نشط" {{ old('status') == 'نشط' ? 'selected' : '' }}>نشط</option>
                        <option value="غير نشط" {{ old('status') == 'غير نشط' ? 'selected' : '' }}>غير نشط</option>
                        <option value="في إجازة" {{ old('status') == 'في إجازة' ? 'selected' : '' }}>في إجازة</option>
                        <option value="موقوف" {{ old('status') == 'موقوف' ? 'selected' : '' }}>موقوف</option>
                    </select>
                </div>

                <!-- Address -->
                <div class="col-12">
                    <label class="form-label">العنوان</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                </div>

                <!-- Notes -->
                <div class="col-12">
                    <label class="form-label">ملاحظات</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                </div>

                <!-- Submit -->
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> حفظ
                    </button>
                    <a href="{{ route('transport.drivers.index') }}" class="btn btn-secondary me-2">
                        إلغاء
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
