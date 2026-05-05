@extends('transport.layouts.main')

@section('title', 'حساب السائق')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-wallet2 me-2"></i>حساب السائق: {{ $driver->name }}</h2>
    <div>
        <a href="{{ route('transport.drivers.show', $driver->id) }}" class="btn btn-info text-white">
            <i class="bi bi-person me-1"></i> بيانات السائق
        </a>
        <a href="{{ route('transport.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-right me-1"></i> العودة للوحة
        </a>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small">إجمالي النولون</div>
                        <div class="h4">{{ number_format($totalNolon, 2) }}</div>
                    </div>
                    <i class="bi bi-cash-stack" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small">إجمالي المصاريف</div>
                        <div class="h4">{{ number_format($totalExpenses, 2) }}</div>
                    </div>
                    <i class="bi bi-receipt" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small">صافي الربح</div>
                        <div class="h4">{{ number_format($totalNetProfit ?? ($totalNolon - $totalExpenses), 2) }}</div>
                    </div>
                    <i class="bi bi-graph-up-arrow" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small">نصيب بعد الخصم</div>
                        <div class="h4">{{ number_format($totalNetDriverShare, 2) }}</div>
                    </div>
                    <i class="bi bi-person-badge" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <!-- Driver Info -->
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-exclamation-triangle me-2"></i>معلومات السائق
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <td><strong>نسبة العمولة:</strong></td>
                        <td>{{ $driver->commission_rate ?? 0 }}%</td>
                    </tr>
                    <tr>
                        <td><strong>الراتب:</strong></td>
                        <td>{{ number_format($driver->salary ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <td><strong>عدد الرحلات:</strong></td>
                        <td>{{ $tripsData->count() ?? 0 }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <!-- Salary / Payment Actions -->
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-cash-coin me-2"></i>الراتب
            </div>
            <div class="card-body text-center">
                <h3 class="text-primary mb-3">{{ number_format($driver->salary ?? 0, 2) }}</h3>
                <div class="d-grid gap-2">
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal">
                        <i class="bi bi-plus-circle me-1"></i> تسجيل استلام
                    </button>
                    <a href="{{ route('transport.driver-accounts.receive', $driver->id) }}" class="btn btn-outline-primary">
                        <i class="bi bi-list-check me-1"></i> جدول الاستلام
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Main Column: Trips Table -->
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-signpost-split me-2"></i>تفاصيل الرحلات
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>رقم الرحلة</th>
                        <th>التاريخ</th>
                        <th>السيارة</th>
                        <th>النولون</th>
                        <th>الوقود</th>
                        <th>الكارتات</th>
                        <th>الغرامات</th>
                        <th>أخرى</th>
                        <th>إجمالي المصروفات</th>
                        <!--<th>صافي الرحلة</th>-->
                        <th>نصيب السائق</th>
                        <th>نصيب بعد الخصم</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tripsData as $data)
                        @php $trip = $data['trip']; @endphp
                        <tr>
                            <td><a href="{{ route('transport.trips.show', $trip->id) }}">#{{ $trip->id }}</a></td>
                            <td>{{ $trip->start_date->format('Y-m-d') }}</td>
                            <td>{{ $trip->vehicle->plate_number ?? '-' }}</td>
                            <td>{{ number_format($trip->trip_cost, 2) }}</td>
                            <td class="text-danger">- {{ number_format($data['fuel'], 2) }}</td>
                            <td class="text-danger">- {{ number_format($data['tolls'], 2) }}</td>
                            <td class="text-danger">- {{ number_format($data['fines'], 2) }}</td>
                            <td class="text-danger">- {{ number_format($data['other_expenses'], 2) }}</td>
                            <td class="text-danger">- {{ number_format($data['total_expenses'], 2) }}</td>
                            <!--<td class="{{ $data['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                                <strong>{{ number_format($data['net_profit'], 2) }}</strong>
                            </td>-->
                            <td class="text-primary"><strong>{{ number_format($data['driver_share'], 2) }}</strong></td>
                            <td class="text-info"><strong>{{ number_format($data['net_driver_share'] ?? 0, 2) }}</strong></td>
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
                    @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted py-4">
                                لا توجد رحلات
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="table-secondary">
                        <td colspan="3"><strong>الإجمالي</strong></td>
                        <td><strong>{{ number_format($totalNolon, 2) }}</strong></td>
                        <td class="text-danger"><strong>- {{ number_format($totalFuel, 2) }}</strong></td>
                        <td class="text-danger"><strong>- {{ number_format($totalTolls, 2) }}</strong></td>
                        <td class="text-danger"><strong>- {{ number_format($totalFines, 2) }}</strong></td>
                        <td class="text-danger"><strong>- {{ number_format($totalOtherExpenses, 2) }}</strong></td>
                        <td class="text-danger"><strong>- {{ number_format($totalExpenses, 2) }}</strong></td>
                        <!--<td class="{{ ($totalNolon - $totalExpenses) >= 0 ? 'text-success' : 'text-danger' }}">
                            <strong>{{ number_format($totalNolon - $totalExpenses, 2) }}</strong>
                        </td>-->
                        <td class="text-primary"><strong>{{ number_format($totalDriverShare, 2) }}</strong></td>
                        <td class="text-info"><strong>{{ number_format($totalNetDriverShare, 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تسجيل استلام</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('transport.driver-accounts.payment', $driver->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">المبلغ</label>
                        <input type="number" name="amount" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">التاريخ</label>
                        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">حفظ</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
