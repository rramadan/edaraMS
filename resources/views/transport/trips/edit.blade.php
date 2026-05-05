@extends('transport.layouts.main')

@section('title', 'تعديل الرحلة')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-signpost-split me-2"></i>تعديل الرحلة #{{ $trip->id }}</h2>
    <a href="{{ route('transport.trips.show', $trip->id) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right me-1"></i> العودة للتفاصيل
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('transport.trips.update', $trip->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">السيارة <span class="text-danger">*</span></label>
                    <select name="vehicle_id" class="form-select" required>
                        <option value="">اختر السيارة</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ $trip->vehicle_id == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->plate_number }} - {{ $vehicle->type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">السائق <span class="text-danger">*</span></label>
                    <select name="driver_id" class="form-select" required>
                        <option value="">اختر السائق</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}" {{ $trip->driver_id == $driver->id ? 'selected' : '' }}>
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">الفرع</label>
                    <select name="branch_id" class="form-select">
                        <option value="">اختر الفرع</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ $trip->branch_id == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">الحالة</label>
                    <select name="status" class="form-select">
                        <option value="قيد التنفيذ" {{ $trip->status == 'قيد التنفيذ' ? 'selected' : '' }}>قيد التنفيذ</option>
                        <option value="مكتملة" {{ $trip->status == 'مكتملة' ? 'selected' : '' }}>مكتملة</option>
                        <option value="ملغاة" {{ $trip->status == 'ملغاة' ? 'selected' : '' }}>ملغاة</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">تاريخ الخروج <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="start_date" class="form-control" required value="{{ $trip->start_date->format('Y-m-d\TH:i') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">تاريخ العودة</label>
                    <input type="datetime-local" name="end_date" class="form-control" value="{{ $trip->end_date ? $trip->end_date->format('Y-m-d\TH:i') : '' }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">نقطة البداية</label>
                    <input type="text" name="start_point" class="form-control" value="{{ $trip->start_point }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">الوجهة</label>
                    <input type="text" name="destination" class="form-control" value="{{ $trip->destination }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">المسافة (كم)</label>
                    <input type="number" name="distance_km" class="form-control" value="{{ $trip->distance_km }}" step="0.01">
                </div>

                <div class="col-md-6">
                    <label class="form-label">الحمولة</label>
                    <input type="number" name="payload" class="form-control" value="{{ $trip->payload }}" step="0.01">
                </div>

                <div class="col-md-6">
                    <label class="form-label">قيمة النولون <span class="text-danger">*</span></label>
                    <input type="number" name="trip_cost" class="form-control" required value="{{ $trip->trip_cost }}" step="0.01">
                </div>

                <div class="col-md-6">
                    <label class="form-label">نوع الحساب</label>
                    <select name="cost_type" class="form-select">
                        <option value="ثابت" {{ $trip->cost_type == 'ثابت' ? 'selected' : '' }}>مبلغ ثابت</option>
                        <option value="كيلومتر" {{ $trip->cost_type == 'كيلومتر' ? 'selected' : '' }}>حسب الكيلومتر</option>
                        <option value="حمولة" {{ $trip->cost_type == 'حمولة' ? 'selected' : '' }}>حسب الحمولة</option>
                        <option value="اتفاق" {{ $trip->cost_type == 'اتفاق' ? 'selected' : '' }}>حسب الاتفاق</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">ملاحظات</label>
                    <textarea name="notes" class="form-control" rows="3">{{ $trip->notes }}</textarea>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> حفظ التغييرات
                    </button>
                    <a href="{{ route('transport.trips.show', $trip->id) }}" class="btn btn-secondary me-2">
                        إلغاء
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
