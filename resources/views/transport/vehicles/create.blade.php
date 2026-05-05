@extends('transport.layouts.main')

@section('title', 'إضافة سيارة جديدة')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-car-front me-2"></i>إضافة سيارة جديدة</h2>
    <a href="{{ route('transport.vehicles.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right me-1"></i> العودة للقائمة
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('transport.vehicles.store') }}" method="POST">
            @csrf
            
            <div class="row g-3">
                <!-- Plate Number -->
                <div class="col-md-6">
                    <label class="form-label">رقم اللوحة <span class="text-danger">*</span></label>
                    <input type="text" name="plate_number" class="form-control" required value="{{ old('plate_number') }}">
                    @error('plate_number')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Type -->
                <div class="col-md-6">
                    <label class="form-label">نوع السيارة <span class="text-danger">*</span></label>
                    <input type="text" name="type" class="form-control" required value="{{ old('type') }}" placeholder="，例如：卡车、大巴">
                    @error('type')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Model -->
                <div class="col-md-4">
                    <label class="form-label">الموديل</label>
                    <input type="text" name="model" class="form-control" value="{{ old('model') }}">
                </div>

                <!-- Year -->
                <div class="col-md-4">
                    <label class="form-label">السنة</label>
                    <input type="number" name="year" class="form-control" value="{{ old('year') }}" min="1900" max="2100">
                </div>

                <!-- Chassis Number -->
                <div class="col-md-4">
                    <label class="form-label">رقم الشاسيه</label>
                    <input type="text" name="chassis_number" class="form-control" value="{{ old('chassis_number') }}">
                </div>

                <!-- Load Capacity -->
                <div class="col-md-6">
                    <label class="form-label">السعة (طن)</label>
                    <input type="number" name="load_capacity" class="form-control" value="{{ old('load_capacity') }}" step="0.01">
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
                        <option value="نشطة" {{ old('status') == 'نشطة' ? 'selected' : '' }}>نشطة</option>
                        <option value="صيانة" {{ old('status') == 'صيانة' ? 'selected' : '' }}>صيانة</option>
                        <option value="موقوفة" {{ old('status') == 'موقوفة' ? 'selected' : '' }}>موقوفة</option>
                    </select>
                </div>

                <!-- Current KM -->
                <div class="col-md-6">
                    <label class="form-label">عداد المسافة الحالي (كم)</label>
                    <input type="number" name="current_km" class="form-control" value="{{ old('current_km', 0) }}">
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
                    <a href="{{ route('transport.vehicles.index') }}" class="btn btn-secondary me-2">
                        إلغاء
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
