@extends('transport.layouts.main')

@section('title', 'إنشاء رحلة جديدة')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-signpost-split me-2"></i>إنشاء رحلة جديدة</h2>
    <a href="{{ route('transport.trips.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right me-1"></i> العودة للقائمة
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('transport.trips.store') }}" method="POST">
            @csrf
            
            <div class="row g-3">
                <!-- Vehicle -->
                <div class="col-md-6">
                    <label class="form-label">السيارة <span class="text-danger">*</span></label>
                    <select name="vehicle_id" class="form-select" required>
                        <option value="">اختر السيارة</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}">{{ $vehicle->plate_number }} - {{ $vehicle->type }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Driver -->
                <div class="col-md-6">
                    <label class="form-label">السائق <span class="text-danger">*</span></label>
                    <select name="driver_id" class="form-select" required>
                        <option value="">اختر السائق</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Branch -->
                <div class="col-md-6">
                    <label class="form-label">الفرع</label>
                    <select name="branch_id" class="form-select">
                        <option value="">اختر الفرع</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status -->
                <div class="col-md-6">
                    <label class="form-label">الحالة</label>
                    <select name="status" class="form-select">
                        <option value="قيد التنفيذ">قيد التنفيذ</option>
                        <option value="مكتملة">مكتملة</option>
                        <option value="ملغاة">ملغاة</option>
                    </select>
                </div>

                <!-- Start Date -->
                <div class="col-md-6">
                    <label class="form-label">تاريخ الخروج <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="start_date" class="form-control" required>
                </div>

                <!-- End Date -->
                <div class="col-md-6">
                    <label class="form-label">تاريخ العودة</label>
                    <input type="datetime-local" name="end_date" class="form-control">
                </div>

                <!-- Start Point -->
                <div class="col-md-6">
                    <label class="form-label">نقطة البداية</label>
                    <input type="text" name="start_point" class="form-control">
                </div>

                <!-- Destination -->
                <div class="col-md-6">
                    <label class="form-label">الوجهة</label>
                    <input type="text" name="destination" class="form-control">
                </div>

                <!-- Distance -->
                <div class="col-md-6">
                    <label class="form-label">المسافة (كم)</label>
                    <input type="number" name="distance_km" class="form-control" step="0.01">
                </div>

                <!-- Payload -->
                <div class="col-md-6">
                    <label class="form-label">الحمولة</label>
                    <input type="number" name="payload" class="form-control" step="0.01">
                </div>

                <!-- Trip Cost -->
                <div class="col-md-6">
                    <label class="form-label">قيمة النولون <span class="text-danger">*</span></label>
                    <input type="number" name="trip_cost" class="form-control" required step="0.01">
                </div>

                <!-- Cost Type -->
                <div class="col-md-6">
                    <label class="form-label">نوع الحساب</label>
                    <select name="cost_type" class="form-select">
                        <option value="ثابت">مبلغ ثابت</option>
                        <option value="كيلومتر">حسب الكيلومتر</option>
                        <option value="حمولة">حسب الحمولة</option>
                        <option value="اتفاق">حسب الاتفاق</option>
                    </select>
                </div>

                <!-- Notes -->
                <div class="col-12">
                    <label class="form-label">ملاحظات</label>
                    <textarea name="notes" class="form-control" rows="3"></textarea>
                </div>

                <div class="col-12"><hr></div>

                <!-- Initial Fuel Fields -->
                <div class="col-12">
                    <h5 class="text-danger"><i class="bi bi-fuel-pump me-2"></i>⛽ الوقود الأولي (اختياري)</h5>
                </div>

                <div class="col-md-3">
                    <label class="form-label">كمية الوقود (لتر)</label>
                    <input type="number" name="initial_fuel_quantity" class="form-control" step="0.01" min="0" placeholder="عدد اللترات">
                </div>

                <div class="col-md-3">
                    <label class="form-label">سعر اللتر</label>
                    <input type="number" name="initial_fuel_price" class="form-control" step="0.01" min="0" placeholder="سعر اللتر">
                </div>

                <div class="col-md-3">
                    <label class="form-label">الإجمالي</label>
                    <input type="number" name="initial_fuel_amount" class="form-control" step="0.01" min="0" placeholder="الإجمالي">
                </div>

                <div class="col-md-3">
                    <label class="form-label">عداد القراءة</label>
                    <input type="number" name="initial_odometer" class="form-control" placeholder="قراءة العداد">
                </div>

                <div class="col-md-6">
                    <label class="form-label">محطة الوقود</label>
                    <input type="text" name="initial_fuel_station" class="form-control" placeholder="اسم محطة الوقود">
                </div>

                <div class="col-md-6">
                    <label class="form-label">تاريخ التعبئة</label>
                    <input type="date" name="initial_fuel_date" class="form-control" value="{{ date('Y-m-d') }}">
                </div>

                <div class="col-12"><hr></div>

                <!-- Driver Custody Fields -->
                <div class="col-12">
                    <h5 class="text-warning"><i class="bi bi-cash me-2"></i>💰 بيانات عهدة السائق (اختياري)</h5>
                </div>

                <div class="col-md-6">
                    <label class="form-label">مبلغ العهدة المسلّم للسائق</label>
                    <input type="number" name="custody_amount" class="form-control" step="0.01" min="0" placeholder="أدخل مبلغ العهدة">
                </div>

                <div class="col-md-6">
                    <label class="form-label">تاريخ تسليم العهدة</label>
                    <input type="date" name="custody_date" class="form-control" value="{{ date('Y-m-d') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">طريقة التسليم</label>
                    <select name="delivery_method" class="form-select">
                        <option value="كاش">كاش</option>
                        <option value="تحويل">تحويل</option>
                        <option value="خزنة">خزنة</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">اسم المستلم</label>
                    <input type="text" name="recipient_name" class="form-control" placeholder="اسم الشخص المستلم">
                </div>

                <div class="col-12">
                    <label class="form-label">ملاحظات العهدة</label>
                    <textarea name="custody_notes" class="form-control" rows="2"></textarea>
                </div>

                <!-- Submit -->
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> إنشاء الرحلة
                    </button>
                    <a href="{{ route('transport.trips.index') }}" class="btn btn-secondary me-2">
                        إلغاء
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
