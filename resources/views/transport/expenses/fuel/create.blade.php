@extends('transport.layouts.main')

@section('title', 'إضافة وقود')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-fuel-pump me-2"></i>إضافة وقود</h2>
    <a href="{{ route('transport.expenses.fuel.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right me-1"></i> العودة
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('transport.expenses.fuel.store') }}">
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
                    <label class="form-label">رقم الرحلة</label>
                    <select name="trip_id" class="form-select @error('trip_id') is-invalid @enderror">
                        <option value="">اختر الرحلة (اختياري)</option>
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">الكمية (لتر) <span class="text-danger">*</span></label>
                    <input type="number" name="liters" class="form-control @error('liters') is-invalid @enderror" 
                           step="0.01" min="0" value="{{ old('liters') }}" required>
                    @error('liters')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">سعر اللتر <span class="text-danger">*</span></label>
                    <input type="number" name="price_per_liter" class="form-control @error('price_per_liter') is-invalid @enderror" 
                           step="0.01" min="0" value="{{ old('price_per_liter') }}" required>
                    @error('price_per_liter')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">المبلغ الإجمالي <span class="text-danger">*</span></label>
                    <input type="number" name="total_amount" class="form-control @error('total_amount') is-invalid @enderror" 
                           step="0.01" min="0" value="{{ old('total_amount') }}" required>
                    @error('total_amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row mb-3">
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
                    <input type="date" name="fuel_date" class="form-control @error('fuel_date') is-invalid @enderror" 
                           value="{{ old('fuel_date', date('Y-m-d')) }}" required>
                    @error('fuel_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">محطة الوقود</label>
                    <input type="text" name="fuel_station" class="form-control" value="{{ old('fuel_station') }}">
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
