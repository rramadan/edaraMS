@extends('layouts.app')

@section('title', 'إعدادات الكافيه')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">إعدادات الكافيه</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('cafe.settings.update') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <!-- Tax & Service Settings -->
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">الضرائب والرسوم</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label>نسبة ضريبة القيمة المضافة (%)</label>
                                            <input type="number" class="form-control" name="tax_percentage" 
                                                   value="{{ $settings->tax_percentage }}" step="0.1" min="0" max="100">
                                        </div>
                                        <div class="mb-3">
                                            <label>نسبة خدمة (%)</label>
                                            <input type="number" class="form-control" name="service_charge_percentage" 
                                                   value="{{ $settings->service_charge_percentage }}" step="0.1" min="0" max="100">
                                        </div>
                                        <div class="mb-3">
                                            <label>الخصم التلقائي (%)</label>
                                            <input type="number" class="form-control" name="auto_discount" 
                                                   value="{{ $settings->auto_discount }}" step="0.1" min="0" max="100">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Printer Settings -->
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header bg-info text-white">
                                        <h5 class="mb-0">إعدادات الطابعات</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label>طابعة المطبخ</label>
                                            <input type="text" class="form-control" name="kitchen_printer" 
                                                   value="{{ $settings->kitchen_printer }}" placeholder="اسم الطابعة">
                                        </div>
                                        <div class="mb-3">
                                            <label>طابعة البار</label>
                                            <input type="text" class="form-control" name="bar_printer" 
                                                   value="{{ $settings->bar_printer }}" placeholder="اسم الطابعة">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Happy Hour Settings -->
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header bg-warning text-white">
                                        <h5 class="mb-0">ساعة Happy Hour</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6 mb-3">
                                                <label>وقت البدء</label>
                                                <input type="time" class="form-control" name="happy_hour_start" 
                                                       value="{{ $settings->happy_hour_start }}">
                                            </div>
                                            <div class="col-6 mb-3">
                                                <label>وقت الانتهاء</label>
                                                <input type="time" class="form-control" name="happy_hour_end" 
                                                       value="{{ $settings->happy_hour_end }}">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label>نسبة الخصم</label>
                                            <input type="number" class="form-control" name="happy_hour_discount" 
                                                   value="{{ $settings->happy_hour_discount }}" step="0.1" min="0" max="100">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Settings -->
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header bg-success text-white">
                                        <h5 class="mb-0">إعدادات الطلبات</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label>الرقم الابتدائي للطلبات</label>
                                            <input type="number" class="form-control" name="order_start_number" 
                                                   value="{{ $settings->order_start_number ?? 1 }}">
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="auto_print_kitchen" 
                                                   {{ $settings->auto_print_kitchen ? 'checked' : '' }}>
                                            <label class="form-check-label">طباعة تلقائية للمطبخ</label>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="auto_print_bar" 
                                                   {{ $settings->auto_print_bar ? 'checked' : '' }}>
                                            <label class="form-check-label">طباعة تلقائية للبار</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> حفظ الإعدادات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

