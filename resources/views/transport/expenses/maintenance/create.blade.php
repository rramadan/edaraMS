@extends('transport.layouts.main')

@section('title', 'إضافة صيانة')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-wrench me-2"></i>إضافة صيانة</h2>
    <a href="{{ route('transport.expenses.maintenance.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right me-1"></i> العودة
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('transport.expenses.maintenance.store') }}">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">رقم السيارة <span class="text-danger">*</span></label>
                    <select name="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror" required>
                        <option value="">اختر السيارة</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->plate_number }}
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">نوع الصيانة <span class="text-danger">*</span></label>
                    <select name="maintenance_type" class="form-select @error('maintenance_type') is-invalid @enderror" required>
                        <option value="">اختر نوع الصيانة</option>
                        <option value="تغيير زيت" {{ old('maintenance_type') == 'تغيير زيت' ? 'selected' : '' }}>تغيير زيت</option>
                        <option value="إطارات" {{ old('maintenance_type') == 'إطارات' ? 'selected' : '' }}>إطارات</option>
                        <option value="فرامل" {{ old('maintenance_type') == 'فرامل' ? 'selected' : '' }}>فرامل</option>
                        <option value="بطاريات" {{ old('maintenance_type') == 'بطاريات' ? 'selected' : '' }}>بطاريات</option>
                        <option value="صيانة دورية" {{ old('maintenance_type') == 'صيانة دورية' ? 'selected' : '' }}>صيانة دورية</option>
                        <option value="أخرى" {{ old('maintenance_type') == 'أخرى' ? 'selected' : '' }}>أخرى</option>
                    </select>
                    @error('maintenance_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">الوصف <span class="text-danger">*</span></label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" required>{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">التكلفة <span class="text-danger">*</span></label>
                    <input type="number" name="cost" class="form-control @error('cost') is-invalid @enderror" 
                           step="0.01" min="0" value="{{ old('cost') }}" required>
                    @error('cost')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">قراءة العداد (كم) <span class="text-danger">*</span></label>
                    <input type="number" name="kilometer_reading" class="form-control @error('kilometer_reading') is-invalid @enderror" 
                           min="0" value="{{ old('kilometer_reading') }}" required>
                    @error('kilometer_reading')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">التاريخ <span class="text-danger">*</span></label>
                    <input type="date" name="maintenance_date" class="form-control @error('maintenance_date') is-invalid @enderror" 
                           value="{{ old('maintenance_date', date('Y-m-d')) }}" required>
                    @error('maintenance_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">تاريخ الصيانة القادمة</label>
                    <input type="date" name="next_maintenance_date" class="form-control" value="{{ old('next_maintenance_date') }}">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">قراءة العداد للصيانة القادمة (كم)</label>
                    <input type="number" name="next_maintenance_km" class="form-control" min="0" value="{{ old('next_maintenance_km') }}">
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">اسم الورشة</label>
                    <input type="text" name="garage_name" class="form-control" value="{{ old('garage_name') }}">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">ملاحظات</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
            </div>
            
            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i> حفظ
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
