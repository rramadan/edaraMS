@extends('transport.layouts.main')

@section('title', 'تفاصيل الرحلة')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-signpost-split me-2"></i>تفاصيل الرحلة #{{ $trip->id }}</h2>
    <div>
        <a href="{{ route('transport.trips.edit', $trip->id) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> تعديل
        </a>
        <a href="{{ route('transport.trips.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-right me-1"></i> العودة للقائمة
        </a>
    </div>
</div>

<!-- Trip Info -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>معلومات الرحلة
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>رقم الرحلة:</strong></td>
                        <td>#{{ $trip->id }}</td>
                    </tr>
                    <tr>
                        <td><strong>السيارة:</strong></td>
                        <td>{{ $trip->vehicle->plate_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>السائق:</strong></td>
                        <td>{{ $trip->driver->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>تاريخ الخروج:</strong></td>
                        <td>{{ $trip->start_date->format('Y-m-d H:i') }}</td>
                    </tr>
                    <tr>
                        <td><strong>تاريخ العودة:</strong></td>
                        <td>{{ $trip->end_date ? $trip->end_date->format('Y-m-d H:i') : '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>من:</strong></td>
                        <td>{{ $trip->start_point ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>إلى:</strong></td>
                        <td>{{ $trip->destination ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>المسافة:</strong></td>
                        <td>{{ $trip->distance_km ? $trip->distance_km . ' كم' : '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>الحالة:</strong></td>
                        <td>
                            @if($trip->status == 'مكتملة')
                                <span class="badge bg-success">مكتملة</span>
                            @elseif($trip->status == 'قيد التنفيذ')
                                <span class="badge bg-warning">قيد التنفيذ</span>
                            @else
                                <span class="badge bg-secondary">ملغاة</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Financial Summary - Driver Account Calculation -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-calculator me-2"></i>حساب الرحلة (صافي السائق)
            </div>
            <div class="card-body">
                <!-- Main Calculation -->
                <div class="text-center mb-4">
                    <div class="h4 text-success">{{ number_format($trip->trip_cost, 2) }}</div>
                    <div class="text-muted">إجمالي النولون</div>
                </div>
                
                <hr>
                
                <!-- Expenses Breakdown -->
                <div class="mb-2 d-flex justify-content-between">
                    <span><i class="bi bi-fuel-pump me-1 text-danger"></i> الوقود:</span>
                    <span class="text-danger">- {{ number_format($totalFuel, 2) }}</span>
                </div>
                <div class="mb-2 d-flex justify-content-between">
                    <span><i class="bi bi-credit-card me-1 text-warning"></i> الكارتات:</span>
                    <span class="text-danger">- {{ number_format($totalTolls, 2) }}</span>
                </div>
                <div class="mb-2 d-flex justify-content-between">
                    <span><i class="bi bi-exclamation-triangle me-1 text-danger"></i> الغرامات:</span>
                    <span class="text-danger">- {{ number_format($totalFines, 2) }}</span>
                </div>
                <div class="mb-2 d-flex justify-content-between">
                    <span><i class="bi bi-receipt me-1 text-info"></i> مصروفات أخرى:</span>
                    <span class="text-danger">- {{ number_format($totalTripExpenses, 2) }}</span>
                </div>
                
                <hr>
                
                <div class="mb-2 d-flex justify-content-between">
                    <span><strong>إجمالي المصروفات:</strong></span>
                    <span class="text-danger">- {{ number_format($totalExpenses, 2) }}</span>
                </div>
                
                <hr>
                
                <div class="text-center mb-3">
                    <div class="h4 {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ number_format($netProfit, 2) }}
                    </div>
                    <div class="text-muted">صافي ربح الرحلة</div>
                </div>
                
                <!-- Driver Share -->
                @if($trip->driver && $trip->driver->commission_rate > 0)
                    <hr>
                    <div class="mb-2 d-flex justify-content-between">
                        <span><i class="bi bi-percent me-1"></i> نسبة السائق:</span>
                        <span>{{ $trip->driver->commission_rate }}%</span>
                    </div>
                    <div class="text-center">
                        <div class="h3 text-primary">{{ number_format($driverShare, 2) }}</div>
                        <div class="text-muted">مستحق السائق</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Driver Custody Comparison Table -->
<div class="card mb-4">
    <div class="card-header bg-warning">
        <i class="bi bi-cash me-2"></i>💰 مقارنة عهدة السائق
    </div>
    <div class="card-body">
        @php
            $totalCustody = $trip->driverCustodies->where('type', 'استلام')->sum('amount');
            $totalCustodyExpenses = $trip->tripExpenses->sum('amount');
            $remainingBalance = $totalCustody - $totalCustodyExpenses;
            
            if ($remainingBalance > 0) {
                $custodyStatus = 'فائض';
                $statusClass = 'text-success';
            } elseif ($remainingBalance < 0) {
                $custodyStatus = 'عجز';
                $statusClass = 'text-danger';
            } else {
                $custodyStatus = 'متسوية';
                $statusClass = 'text-primary';
            }
        @endphp
        
        <table class="table table-bordered">
            <thead>
                <tr class="table-warning">
                    <th>مبلغ العهدة</th>
                    <th>إجمالي المصروفات</th>
                    <th>الرصيد المتبقي</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">{{ number_format($totalCustody, 2) }}</td>
                    <td class="text-center text-danger">- {{ number_format($totalCustodyExpenses, 2) }}</td>
                    <td class="text-center {{ $statusClass }}">{{ number_format($remainingBalance, 2) }}</td>
                    <td class="text-center">
                        <span class="badge bg-{{ $remainingBalance > 0 ? 'success' : ($remainingBalance < 0 ? 'danger' : 'primary') }}">
                            {{ $custodyStatus }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
        
        @if($trip->driverCustodies->count() > 0)
            <h6 class="mt-3">تفاصيل العهدة:</h6>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>التاريخ</th>
                        <th>النوع</th>
                        <th>المبلغ</th>
                        <th>المتبقي</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($trip->driverCustodies as $custody)
                        <tr>
                            <td>{{ $custody->custody_date->format('Y-m-d') }}</td>
                            <td>
                                @if($custody->type == 'استلام')
                                    <span class="badge bg-success">استلام</span>
                                @elseif($custody->type == 'تسوية')
                                    <span class="badge bg-info">تسوية</span>
                                @else
                                    <span class="badge bg-warning">{{ $custody->type }}</span>
                                @endif
                            </td>
                            <td>{{ number_format($custody->amount, 2) }}</td>
                            <td>{{ number_format($custody->remaining_amount, 2) }}</td>
                            <td>
                                @if($custody->status == 'مفتوح')
                                    <span class="badge bg-warning">مفتوح</span>
                                @else
                                    <span class="badge bg-secondary">مغلق</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<!-- Add Expenses Forms -->
<div class="row mb-4">
    <!-- Add Fuel -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-fuel-pump me-2"></i>إضافة وقود
            </div>
            <div class="card-body">
                <form action="{{ route('transport.trips.add-fuel', $trip->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">عدد اللترات</label>
                        <input type="number" name="fuel_quantity" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">سعر اللتر</label>
                        <input type="number" name="fuel_price_per_liter" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">الإجمالي</label>
                        <input type="number" name="total_fuel_cost" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">عداد القراءة</label>
                        <input type="number" name="odometer_reading" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">التاريخ</label>
                        <input type="date" name="fuel_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <button type="submit" class="btn btn-sm btn-danger w-100">إضافة</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Add Toll -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-credit-card me-2"></i>إضافة كارتة
            </div>
            <div class="card-body">
                <form action="{{ route('transport.trips.add-toll', $trip->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">المبلغ</label>
                        <input type="number" name="amount" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">الموقع</label>
                        <input type="text" name="location" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">التاريخ</label>
                        <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <button type="submit" class="btn btn-sm btn-warning w-100">إضافة</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Add Fine -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-exclamation-triangle me-2"></i>إضافة غرامة
            </div>
            <div class="card-body">
                <form action="{{ route('transport.trips.add-fine', $trip->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">نوع المخالفة</label>
                        <input type="text" name="fine_type" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">القيمة</label>
                        <input type="number" name="amount" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">رقم المخالفة</label>
                        <input type="text" name="fine_number" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">التاريخ</label>
                        <input type="date" name="fine_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <button type="submit" class="btn btn-sm btn-danger w-100">إضافة</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Add Custody -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-header bg-warning">
                <i class="bi bi-cash me-2"></i>إضافة عهدة
            </div>
            <div class="card-body">
                <form action="{{ route('transport.trips.add-custody', $trip->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">مبلغ العهدة</label>
                        <input type="number" name="custody_amount" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">التاريخ</label>
                        <input type="date" name="custody_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">طريقة التسليم</label>
                        <select name="delivery_method" class="form-select">
                            <option value="كاش">كاش</option>
                            <option value="تحويل">تحويل</option>
                            <option value="خزنة">خزنة</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">ملاحظات</label>
                        <input type="text" name="custody_notes" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-sm btn-warning w-100">إضافة عهدة</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Expense from Custody -->
@php
    $openCustodies = $trip->driverCustodies->where('status', 'مفتوح');
@endphp

@if($openCustodies->count() > 0)
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card border-warning">
            <div class="card-header bg-warning">
                <i class="bi bi-cart-minus me-2"></i>إضافة مصروف من العهدة
            </div>
            <div class="card-body">
                <form action="{{ route('transport.trips.add-expense-from-custody', $trip->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">اختر العهدة</label>
                        <select name="custody_id" class="form-select" required>
                            @foreach($openCustodies as $custody)
                                <option value="{{ $custody->id }}">
                                    عهدة #{{ $custody->id }} - {{ number_format($custody->remaining_amount, 2) }} متبقي
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">نوع المصروف</label>
                        <select name="expense_type" class="form-select" required>
                            <option value="وقود">وقود (جاز)</option>
                            <option value="كارتة">كارتات</option>
                            <option value="غرامة">غرامات</option>
                            <option value="صيانة">صيانة</option>
                            <option value="مصروفات أخرى">مصروفات أخرى</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">المبلغ</label>
                        <input type="number" name="amount" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">التاريخ</label>
                        <input type="date" name="expense_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">ملاحظات</label>
                        <input type="text" name="description" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-warning w-100">تسجيل المصروف من العهدة</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Trip Expenses List -->
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-list-ul me-2"></i>تفاصيل مصروفات الرحلة
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>نوع المصروف</th>
                        <th>القيمة</th>
                        <th>التاريخ</th>
                        <th>الوصف</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trip->fuelRecords as $fuel)
                        <tr>
                            <td><span class="badge bg-danger">وقود</span></td>
                            <td>{{ number_format($fuel->total_fuel_cost, 2) }}</td>
                            <td>{{ $fuel->fuel_date ?? '-' }}</td>
                            <td>{{ $fuel->fuel_quantity }} لتر × {{ $fuel->fuel_price_per_liter }}</td>
                        </tr>
                    @empty
                    @endforelse
                    
                    @forelse($trip->tollCards as $toll)
                        <tr>
                            <td><span class="badge bg-warning">كارتة</span></td>
                            <td>{{ number_format($toll->amount, 2) }}</td>
                            <td>{{ $toll->transaction_date ?? '-' }}</td>
                            <td>{{ $toll->location ?? '-' }}</td>
                        </tr>
                    @empty
                    @endforelse
                    
                    @forelse($trip->fines as $fine)
                        <tr>
                            <td><span class="badge bg-danger">غرامة</span></td>
                            <td>{{ number_format($fine->amount, 2) }}</td>
                            <td>{{ $fine->fine_date ?? '-' }}</td>
                            <td>{{ $fine->fine_type }} ({{ $fine->fine_number }})</td>
                        </tr>
                    @empty
                    @endforelse
                    
                    @forelse($trip->tripExpenses as $expense)
                        <tr>
                            <td><span class="badge bg-info">{{ $expense->expense_type }}</span></td>
                            <td>{{ number_format($expense->amount, 2) }}</td>
                            <td>{{ $expense->expense_date ?? '-' }}</td>
                            <td>{{ $expense->description ?? '-' }}</td>
                        </tr>
                    @empty
                    @endforelse
                    
                    @if($trip->fuelRecords->count() == 0 && $trip->tollCards->count() == 0 && $trip->fines->count() == 0 && $trip->tripExpenses->count() == 0)
                        <tr>
                            <td colspan="4" class="text-center text-muted">لا توجد مصروفات</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Custody Settlement Section -->
@if($trip->status != 'مكتملة' && $openCustodies->count() > 0)
<div class="card mb-4 border-success">
    <div class="card-header bg-success text-white">
        <i class="bi bi-check-circle me-2"></i>تسوية عهدة السائق
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <strong>الرصيد المتبقي من العهدة:</strong> {{ number_format($remainingBalance, 2) }}
            @if($remainingBalance > 0)
                <span class="badge bg-success">فائض</span>
            @elseif($remainingBalance < 0)
                <span class="badge bg-danger">عجز</span>
            @else
                <span class="badge bg-primary">متساوي</span>
            @endif
        </div>
        
        <form action="{{ route('transport.trips.settle-custody', $trip->id) }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">نوع التسوية</label>
                    <select name="settlement_type" class="form-select" required>
                        @if($remainingBalance > 0)
                            <option value="فائض">فائض - يرجع السائق المبلغ</option>
                        @elseif($remainingBalance < 0)
                            <option value="عجز">عجز - على السائق</option>
                        @endif
                        <option value="تسوية">تسوية كاملة</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">المبلغ</label>
                    <input type="number" name="settlement_amount" class="form-control" step="0.01" value="{{ abs($remainingBalance) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">ملاحظات</label>
                    <input type="text" name="settlement_notes" class="form-control" placeholder="ملاحظات التسوية">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check me-1"></i>تسوية العهدة
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Complete Trip -->
@if($trip->status != 'مكتملة')
<div class="card mb-4">
    <div class="card-header bg-success text-white">
        <i class="bi bi-check-circle me-2"></i>إنهاء الرحلة
    </div>
    <div class="card-body">
        <form action="{{ route('transport.trips.complete', $trip->id) }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label class="form-label">تاريخ العودة</label>
                <input type="datetime-local" name="end_date" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">عداد المسافة النهائي</label>
                <input type="number" name="end_odometer" class="form-control" placeholder="عداد القراءة الحالي">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-check me-1"></i> إنهاء الرحلة
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Trip Settlement Section (تسوية الرحلة) - Shows when trip is completed but not settled -->
@if($trip->status == 'مكتملة' && $trip->settlement_status != 'مُسوى')
<div class="card mb-4 border-primary">
    <div class="card-header bg-primary text-white">
        <i class="bi bi-calculator me-2"></i>💰 تسوية الرحلة وحساب السائق
    </div>
    <div class="card-body">
        <!-- Settlement Summary Table -->
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th colspan="2" class="text-center">جدول تسوية الرحلة</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>إجمالي النولون</strong></td>
                        <td class="text-center">{{ number_format($trip->trip_cost, 2) }}</td>
                    </tr>
                    <tr>
                        <td><strong>مبلغ العهدة</strong></td>
                        <td class="text-center">{{ number_format($trip->advance_amount ?? 0, 2) }}</td>
                    </tr>
                    <tr class="table-primary">
                        <td><strong>الإجمالي المؤقت (نولون + عهدة)</strong></td>
                        <td class="text-center"><strong>{{ number_format($trip->trip_cost + ($trip->advance_amount ?? 0), 2) }}</strong></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-center bg-light"><strong>بعد استلام المتبقي من السائق</strong></td>
                    </tr>
                    <tr>
                        <td><strong>المبلغ المتبقي الذي أعاده السائق</strong></td>
                        <td class="text-center">- <span id="display-returned">{{ number_format(0, 2) }}</span></td>
                    </tr>
                    <tr class="table-secondary">
                        <td><strong>المتبقي بعد الخصم</strong></td>
                        <td class="text-center"><span id="display-after-return">{{ number_format($trip->trip_cost + ($trip->advance_amount ?? 0), 2) }}</span></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-center bg-light"><strong>المصروفات</strong></td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-fuel-pump me-1 text-danger"></i> مصروفات الجاز (الفعلي)</td>
                        <td class="text-center">- <span id="display-fuel">{{ number_format($totalFuel, 2) }}</span></td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-credit-card me-1 text-warning"></i> الكارتات</td>
                        <td class="text-center">- <span id="display-toll">{{ number_format(0, 2) }}</span></td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-exclamation-triangle me-1 text-danger"></i> الغرامات</td>
                        <td class="text-center">- <span id="display-fine">{{ number_format(0, 2) }}</span></td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-wrench me-1 text-info"></i> الصيانة</td>
                        <td class="text-center">- <span id="display-maintenance">{{ number_format(0, 2) }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>إجمالي المصروفات</strong></td>
                        <td class="text-center">- <span id="display-total-expenses">{{ number_format(0, 2) }}</span></td>
                    </tr>
                    <tr class="table-warning">
                        <td><strong>الناتج النهائي</strong></td>
                        <td class="text-center"><strong id="display-result">{{ number_format($trip->trip_cost + ($trip->advance_amount ?? 0), 2) }}</strong></td>
                    </tr>
                    <tr id="debt-row" style="display: none;">
                        <td><strong class="text-danger">مديونية على السائق</strong></td>
                        <td class="text-center"><strong class="text-danger" id="display-debt">{{ number_format(0, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Settlement Form -->
        <form action="{{ route('transport.trips.settle', $trip->id) }}" method="POST" id="settlement-form">
            @csrf
            <div class="row g-3">
                <div class="col-md-12">
                    <h5 class="mb-3"><i class="bi bi-pencil-square me-2"></i>بيانات التسوية</h5>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">المبلغ المتبقي الذي أعاده السائق <span class="text-danger">*</span></label>
                    <input type="number" name="returned_amount" id="returned_amount" class="form-control" step="0.01" min="0" value="0" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">مصروفات الجاز (الوقود) <span class="text-info">(الإجمالي: {{ number_format($totalFuel, 2) }})</span></label>
                    <input type="number" name="fuel_expense" id="fuel_expense" class="form-control settlement-input" step="0.01" min="0" value="{{ $totalFuel }}">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">مصروفات الكارتات</label>
                    <input type="number" name="toll_expense" id="toll_expense" class="form-control settlement-input" step="0.01" min="0" value="0">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">مصروفات الغرامات</label>
                    <input type="number" name="fine_expense" id="fine_expense" class="form-control settlement-input" step="0.01" min="0" value="0">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">مصروفات الصيانة</label>
                    <input type="number" name="maintenance_expense" id="maintenance_expense" class="form-control settlement-input" step="0.01" min="0" value="0">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">ملاحظات</label>
                    <input type="text" name="settlement_notes" class="form-control" placeholder="ملاحظات التسوية">
                </div>
                
                <!-- Driver Share Summary -->
                @if($trip->driver && $trip->driver->commission_rate > 0)
                <div class="col-12 mt-3">
                    <div class="alert alert-info">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>نسبة السائق:</strong> {{ $trip->driver->commission_rate }}%
                            </div>
                            <div class="col-md-4">
                                <strong>إجمالي مستحق السائق:</strong> <span id="driver-gross-share">{{ number_format($trip->driver_gross_share, 2) }}</span>
                            </div>
                            <div class="col-md-4">
                                <strong>صافي المستحق بعد الخصم:</strong> <span id="driver-net-share" class="text-success">{{ number_format($trip->trip_cost * ($trip->driver->commission_rate / 100), 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-check-circle me-1"></i> تسوية الرحلة
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript for Settlement Calculation -->
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tripCost = {{ $trip->trip_cost }};
    const advanceAmount = {{ $trip->advance_amount ?? 0 }};
    const commissionRate = {{ $trip->driver->commission_rate ?? 0 }};
    const actualFuel = {{ $totalFuel }}; // Actual fuel from FuelRecords database
    
    const returnedInput = document.getElementById('returned_amount');
    const fuelInput = document.getElementById('fuel_expense');
    const tollInput = document.getElementById('toll_expense');
    const fineInput = document.getElementById('fine_expense');
    const maintenanceInput = document.getElementById('maintenance_expense');
    
    const inputs = [returnedInput, fuelInput, tollInput, fineInput, maintenanceInput];
    
    function calculateSettlement() {
        const returned = parseFloat(returnedInput.value) || 0;
        const fuel = parseFloat(fuelInput.value) || 0;
        const toll = parseFloat(tollInput.value) || 0;
        const fine = parseFloat(fineInput.value) || 0;
        const maintenance = parseFloat(maintenanceInput.value) || 0;
        
        // Step 1: Total = Nolon + Advance
        const step1 = tripCost + advanceAmount;
        
        // Step 2: After return
        const step2 = step1 - returned;
        
        // Step 3: After expenses
        const totalExpenses = fuel + toll + fine + maintenance;
        const result = step2 - totalExpenses;
        
        // Driver share calculation: (Nolon - Actual Fuel) × Commission Rate
        // Use actual fuel from database, not form input
        const grossShare = (tripCost - actualFuel) * (commissionRate / 100);
        let debt = result > 0 ? result : 0;
        let netShare = grossShare - debt;
        if (netShare < 0) netShare = 0;
        
        // Update display
        document.getElementById('display-returned').textContent = returned.toFixed(2);
        document.getElementById('display-after-return').textContent = step2.toFixed(2);
        // Show actual fuel from database
        document.getElementById('display-fuel').textContent = actualFuel.toFixed(2);
        document.getElementById('display-toll').textContent = toll.toFixed(2);
        document.getElementById('display-fine').textContent = fine.toFixed(2);
        document.getElementById('display-maintenance').textContent = maintenance.toFixed(2);
        document.getElementById('display-total-expenses').textContent = totalExpenses.toFixed(2);
        
        const resultElement = document.getElementById('display-result');
        resultElement.textContent = result.toFixed(2);
        
        // Color coding
        if (result > 0) {
            resultElement.className = 'text-danger';
            document.getElementById('debt-row').style.display = 'table-row';
            document.getElementById('display-debt').textContent = result.toFixed(2);
        } else if (result < 0) {
            resultElement.className = 'text-success';
            document.getElementById('debt-row').style.display = 'none';
        } else {
            resultElement.className = '';
            document.getElementById('debt-row').style.display = 'none';
        }
        
        // Update driver share
        document.getElementById('driver-gross-share').textContent = grossShare.toFixed(2);
        document.getElementById('driver-net-share').textContent = netShare.toFixed(2);
    }
    
    inputs.forEach(input => {
        input.addEventListener('input', calculateSettlement);
    });
    
    // Initial calculation
    calculateSettlement();
});
</script>
@endsection
@elseif($trip->settlement_status == 'مُسوى')
<!-- Already Settled Trip - Show Final Summary -->
<div class="card mb-4 border-{{ $trip->settlement_result > 0 ? 'danger' : ($trip->settlement_result < 0 ? 'success' : 'primary') }}">
    <div class="card-header bg-{{ $trip->settlement_result > 0 ? 'danger' : ($trip->settlement_result < 0 ? 'success' : 'primary') }} text-white">
        <i class="bi bi-check-circle me-2"></i>✅ تم تسوية الرحلة
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr class="table-{{ $trip->settlement_result > 0 ? 'danger' : ($trip->settlement_result < 0 ? 'success' : 'primary') }}">
                        <th colspan="2" class="text-center">ملخص التسوية النهائي</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>إجمالي النولون</td>
                        <td class="text-center">{{ number_format($trip->trip_cost, 2) }}</td>
                    </tr>
                    <tr>
                        <td>مبلغ العهدة</td>
                        <td class="text-center">{{ number_format($trip->advance_amount ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <td>المبلغ المتبقي من السائق</td>
                        <td class="text-center">{{ number_format($trip->returned_amount ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <td>مصروفات الجاز</td>
                        <td class="text-center">- {{ number_format($trip->fuel_expense ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <td>مصروفات الكارتات</td>
                        <td class="text-center">- {{ number_format($trip->toll_expense ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <td>مصروفات الغرامات</td>
                        <td class="text-center">- {{ number_format($trip->fine_expense ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <td>مصروفات الصيانة</td>
                        <td class="text-center">- {{ number_format($trip->maintenance_expense ?? 0, 2) }}</td>
                    </tr>
                    <tr class="table-warning">
                        <td><strong>الناتج النهائي</strong></td>
                        <td class="text-center">
                            <strong>{{ number_format($trip->settlement_result ?? 0, 2) }}</strong>
                            @if($trip->settlement_result > 0)
                                <span class="badge bg-danger">مديونية</span>
                            @elseif($trip->settlement_result < 0)
                                <span class="badge bg-success">لا يوجد مديونية</span>
                            @else
                                <span class="badge bg-primary">متزن</span>
                            @endif
                        </td>
                    </tr>
                    @if($trip->driver && $trip->driver->commission_rate > 0)
                    <tr>
                        <td>نسبة السائق</td>
                        <td class="text-center">{{ $trip->driver->commission_rate }}%</td>
                    </tr>
                    <tr>
                        <td>إجمالي مستحق السائق</td>
                        <td class="text-center">{{ number_format($trip->driver_gross_share, 2) }}</td>
                    </tr>
                    @if($trip->driver_debt > 0)
                    <tr>
                        <td class="text-danger">المديونية المخصومة</td>
                        <td class="text-center text-danger">- {{ number_format($trip->driver_debt, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="table-success">
                        <td><strong>صافي مستحق السائق</strong></td>
                        <td class="text-center"><strong>{{ number_format($trip->net_driver_share ?? 0, 2) }}</strong></td>
                    </tr>
                    @endif
                    @if($trip->settled_at)
                    <tr>
                        <td>تاريخ التسوية</td>
                        <td class="text-center">{{ $trip->settled_at->format('Y-m-d H:i') }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection
