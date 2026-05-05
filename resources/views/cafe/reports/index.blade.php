@extends('layouts.app')

@section('title', 'تقارير الكافيه')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h4 class="mb-0">تقارير الكافيه</h4>
                        </div>
                        <div class="col-md-4">
                            <input type="date" class="form-control" id="reportDate" value="{{ $date }}">
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-primary" onclick="loadReport()">
                                <i class="fas fa-search"></i> بحث
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5>إجمالي المبيعات</h5>
                                    <h3>{{ number_format($totalSales, 2) }} ج.م</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5>عدد الطلبات</h5>
                                    <h3>{{ $totalOrders }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5>متوسط الطلب</h5>
                                    <h3>{{ number_format($averageOrder, 2) }} ج.م</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5>التاريخ</h5>
                                    <h6>{{ $date }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Top Products -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>أفضل المنتجات مبيعاً</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>المنتج</th>
                                                <th>الكمية</th>
                                                <th>المبيعات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($topProducts as $index => $item)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $item->product->product_name ?? '-' }}</td>
                                                <td>{{ $item->total_qty }}</td>
                                                <td>{{ number_format($item->total_sales, 2) }} ج.م</td>
                                            </tr>
                                            @empty>
                                                <td colspan="4" class="text-center
                                            <tr">لا توجد بيانات</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Orders -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>الطلبات الأخيرة</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>رقم الطلب</th>
                                                <th>الطاولة</th>
                                                <th>الحالة</th>
                                                <th>الإجمالي</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($orders->take(10) as $order)
                                            <tr>
                                                <td>{{ $order->order_number }}</td>
                                                <td>{{ $order->table->table_number ?? '-' }}</td>
                                                <td>
                                                    @switch($order->status)
                                                        @case('pending')
                                                            <span class="badge bg-warning">قيد الانتظار</span>
                                                            @break
                                                        @case('preparing')
                                                            <span class="badge bg-info">قيد التحضير</span>
                                                            @break
                                                        @case('completed')
                                                            <span class="badge bg-success">مكتمل</span>
                                                            @break
                                                        @case('cancelled')
                                                            <span class="badge bg-danger">ملغي</span>
                                                            @break
                                                        @default
                                                            <span class="badge bg-secondary">{{ $order->status }}</span>
                                                    @endswitch
                                                </td>
                                                <td>{{ number_format($order->total, 2) }} ج.م</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="text-center">لا توجد طلبات</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function loadReport() {
    const date = document.getElementById('reportDate').value;
    window.location.href = '{{ route("cafe.reports") }}?date=' + date;
}
</script>
@endpush
@endsection

