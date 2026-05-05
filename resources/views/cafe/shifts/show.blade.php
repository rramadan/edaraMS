@extends('layouts.app')

@section('title', 'تفاصيل الشيفت - الكافيه')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="mb-0">تفاصيل الشيفت #{{ $shift->id }}</h4>
                            <p class="mb-0 text-muted">
                                التاريخ: {{ $shift->created_at->format('Y-m-d') }}
                            </p>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('cafe.shifts') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> العودة للشيفتات
                            </a>
                            @if($shift->status === 'open')
                            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#closeShiftModal">
                                <i class="fas fa-stop"></i> إغلاق الشيفت
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shift Info & Financial Summary -->
            <div class="row mb-4">
                <!-- Shift Details -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-info-circle"></i> معلومات الشيفت</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th>الكاشير:</th>
                                    <td>{{ $shift->user->name ?? 'غير معروف' }}</td>
                                </tr>
                                <tr>
                                    <th>الحالة:</th>
                                    <td>
                                        @if($shift->status === 'open')
                                        <span class="badge bg-success">مفتوح</span>
                                        @else
                                        <span class="badge bg-secondary">مغلق</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>وقت البدء:</th>
                                    <td>{{ $shift->start_time ? $shift->start_time->format('H:i:s') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>وقت الانتهاء:</th>
                                    <td>{{ $shift->end_time ? $shift->end_time->format('H:i:s') : '-' }}</td>
                                </tr>
                                @if($shift->notes)
                                <tr>
                                    <th>ملاحظات:</th>
                                    <td>{{ $shift->notes }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Financial Summary -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-coins"></i> الملخص المالي</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr class="table-primary">
                                    <th>مبلغ البداية:</th>
                                    <td class="text-end">{{ number_format($shift->start_cash, 2) }} ج.م</td>
                                </tr>
                                <tr>
                                    <th>إجمالي المبيعات:</th>
                                    <td class="text-end text-success">+ {{ number_format($shift->total_sales ?? 0, 2) }} ج.م</td>
                                </tr>
                                <tr>
                                    <th>إجمالي المصروفات:</th>
                                    <td class="text-end text-danger">- {{ number_format($shift->total_expenses ?? 0, 2) }} ج.م</td>
                                </tr>
                                <tr>
                                    <th>إجمالي المردودات:</th>
                                    <td class="text-end text-info">+ {{ number_format($shift->total_returns ?? 0, 2) }} ج.م</td>
                                </tr>
                                <tr class="table-warning">
                                    <th>المبلغ المتوقع:</th>
                                    <td class="text-end"><strong>{{ number_format($shift->expected_cash ?? ($shift->start_cash + ($shift->total_sales ?? 0) - ($shift->total_expenses ?? 0) + ($shift->total_returns ?? 0)), 2) }} ج.م</strong></td>
                                </tr>
                                @if($shift->status === 'closed')
                                <tr>
                                    <th>المبلغ الفعلي:</th>
                                    <td class="text-end">{{ number_format($shift->end_cash, 2) }} ج.م</td>
                                </tr>
                                <tr class="{{ $shift->difference >= 0 ? 'table-success' : 'table-danger' }}">
                                    <th>الفرق:</th>
                                    <td class="text-end">
                                        <strong>
                                            {{ $shift->difference >= 0 ? '+' : '' }}{{ number_format($shift->difference, 2) }} ج.م
                                        </strong>
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orders -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> الطلبات</h5>
                                </div>
                                <div class="col-md-6 text-end">
                                    <span class="badge bg-primary fs-6">
                                        إجمالي الطلبات: {{ $shift->orders->count() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($shift->orders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>رقم الطلب</th>
                                            <th>الوقت</th>
                                            <th>الطاولة</th>
                                            <th>الحالة</th>
                                            <th>المبلغ</th>
                                            <th>طريقة الدفع</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($shift->orders as $order)
                                        <tr>
                                            <td>{{ $order->id }}</td>
                                            <td>{{ $order->order_number ?? $order->id }}</td>
                                            <td>{{ $order->created_at->format('H:i:s') }}</td>
                                            <td>{{ $order->table->table_name ?? '-' }}</td>
                                            <td>
                                                @if($order->status === 'completed')
                                                <span class="badge bg-success">مكتمل</span>
                                                @elseif($order->status === 'pending')
                                                <span class="badge bg-warning">قيد الانتظار</span>
                                                @elseif($order->status === 'cancelled')
                                                <span class="badge bg-danger">ملغي</span>
                                                @else
                                                <span class="badge bg-info">{{ $order->status }}</span>
                                                @endif
                                            </td>
                                            <td>{{ number_format($order->total, 2) }} ج.م</td>
                                            <td>{{ $order->payment_method ?? '-' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-success">
                                            <th colspan="5" class="text-end">إجمالي المبيعات:</th>
                                            <th colspan="2">{{ number_format($shift->orders->sum('total'), 2) }} ج.م</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            @else
                            <p class="text-center text-muted mb-0">لا توجد طلبات في هذا الشيفت</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Expenses -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0"><i class="fas fa-money-bill-wave"></i> المصروفات والمردودات</h5>
                                </div>
                                <div class="col-md-6 text-end">
                                    <span class="badge bg-danger fs-6">
                                        المصروفات: {{ number_format($shift->expenses->where('type', 'expense')->sum('amount'), 2) }} ج.م
                                    </span>
                                    <span class="badge bg-info fs-6">
                                        المردودات: {{ number_format($shift->expenses->where('type', 'return')->sum('amount'), 2) }} ج.م
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($shift->expenses->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>الوقت</th>
                                            <th>النوع</th>
                                            <th>المبلغ</th>
                                            <th>الوصف</th>
                                            <th>المسجل</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($shift->expenses as $expense)
                                        <tr>
                                            <td>{{ $expense->id }}</td>
                                            <td>{{ $expense->created_at->format('H:i:s') }}</td>
                                            <td>
                                                @if($expense->type === 'expense')
                                                <span class="badge bg-danger">مصروف</span>
                                                @else
                                                <span class="badge bg-info">مردود</span>
                                                @endif
                                            </td>
                                            <td>{{ number_format($expense->amount, 2) }} ج.م</td>
                                            <td>{{ $expense->description ?? '-' }}</td>
                                            <td>{{ $expense->user->name ?? 'غير معروف' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <p class="text-center text-muted mb-0">لا توجد مصروفات في هذا الشيفت</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Close Shift Modal -->
@if($shift->status === 'open')
<div class="modal fade" id="closeShiftModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('cafe.shifts.close') }}" method="POST">
                @csrf
                <input type="hidden" name="shift_id" value="{{ $shift->id }}">
                <div class="modal-header">
                    <h5 class="modal-title">إغلاق الشيفت</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>المبلغ في الخزنة</label>
                        <input type="number" class="form-control" name="end_cash" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label>ملاحظات</label>
                        <textarea class="form-control" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn btn-danger">تأكيد الإغلاق</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

