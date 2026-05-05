@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">التقرير الشامل - جميع التقارير في لوحة واحدة</h1>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>التقارير
        </a>
    </div>

    {{-- Unified Filter --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">من تاريخ</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control" max="{{ now()->format('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">إلى تاريخ</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control" max="{{ now()->format('Y-m-d') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-2"></i>فلترة
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('reports.comprehensive.export-excel', request()->query()) }}" class="btn btn-success w-100">
                        <i class="fas fa-file-excel me-2"></i>Excel
                    </a>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('reports.comprehensive') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-redo me-2"></i>إعادة تحميل
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Period Info --}}
    <div class="alert alert-info">
        <i class="fas fa-calendar-alt me-2"></i>
        الفترة: {{ $startDate->format('Y-m-d') }} إلى {{ $endDate->format('Y-m-d') }}
        <span class="badge bg-primary ms-3">{{ $salesCount ?? 0 }} فاتورة</span>
    </div>

    {{-- Hero Stats --}}
    <div class="row g-3 mb-5">
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 border-start border-primary border-5 shadow">
                <div class="card-body text-center">
                    <i class="fas fa-coins fa-2x text-primary mb-2"></i>
                    <h3 class="text-primary mb-1">{{ number_format($totalSales ?? 0, 2) }}</h3>
                    <p class="mb-0">إجمالي المبيعات</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 border-start border-success border-5 shadow">
                <div class="card-body text-center">
                    <i class="fas fa-file-invoice fa-2x text-success mb-2"></i>
                    <h3 class="text-success mb-1">{{ $salesCount ?? 0 }}</h3>
                    <p class="mb-0">عدد الفواتير</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 border-start border-warning border-5 shadow">
                <div class="card-body text-center">
                    <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                    <h3 class="text-warning mb-1">{{ $unpaidCount ?? 0 }}</h3>
                    <p class="mb-0">غير مدفوعة</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 border-start border-info border-5 shadow">
                <div class="card-body text-center">
                    <i class="fas fa-warehouse fa-2x text-info mb-2"></i>
                    <h3 class="text-info mb-1">{{ number_format($totalInventoryValue ?? 0, 0) }}</h3>
                    <p class="mb-0">قيمة المخزون</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 border-start border-danger border-5 shadow">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-2x text-danger mb-2"></i>
                    <h3 class="text-danger mb-1">{{ number_format($totalCustomerDebt ?? 0, 0) }}</h3>
                    <p class="mb-0">مديونية العملاء</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 border-start border-secondary border-5 shadow">
                <div class="card-body text-center">
                    <i class="fas fa-wallet fa-2x text-secondary mb-2"></i>
                    <h3 class="{{ ($netCash ?? 0) >= 0 ? 'text-success' : 'text-danger' }} mb-1">
                        {{ number_format($netCash ?? 0, 0) }}
                    </h3>
                    <p class="mb-0">رصيد الصندوق</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row mb-5">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>اتجاه المبيعات اليومي</h5>
                </div>
                <div class="card-body p-0">
                    <canvas id="salesTrend" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>أفضل التصنيفات</h5>
                </div>
                <div class="card-body p-0">
                    <canvas id="categoriesChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Detailed Metrics --}}
    <div class="row g-4 mb-5">
        {{-- Top Customers --}}
        <div class="col-lg-3 col-md-6">
            <div class="card h-100 shadow">
                <div class="card-header bg-gradient-primary text-dark">
                    <i class="fas fa-user-tie me-2"></i>أفضل 5 عملاء
                </div>
                <div class="card-body">
                    @forelse($topCustomers as $customer)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span>{{ Str::limit($customer->customer->name ?? '', 20) }}</span>
                            <span class="fw-bold text-success">{{ number_format($customer->total_sales ?? 0, 0) }}</span>
                        </div>
                    @empty
                        <p class="text-muted text-center">لا توجد بيانات</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Inventory Status --}}
        <div class="col-lg-3 col-md-6">
            <div class="card h-100 shadow">
                <div class="card-header bg-gradient-warning text-dark">
                    <i class="fas fa-boxes me-2"></i>حالة المخزون
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span>منخفض</span>
                        <span class="text-warning fw-bold">{{ $lowStockCount ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span>نفد</span>
                        <span class="text-danger fw-bold">{{ $outOfStockCount ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span>إجمالي العناصر</span>
                        <span class="text-info">{{ $totalItems ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Top Supplier --}}
        <div class="col-lg-3 col-md-6">
            <div class="card h-100 shadow">
                <div class="card-header bg-gradient-info text-dark">
                    <i class="fas fa-truck me-2"></i>أكبر مورد
                </div>
                <div class="card-body text-center">
                    @if($topSupplierQuery)
                        <h6 class="mb-2">{{ $topSupplierQuery->supplier->name ?? '' }}</h6>
                        <h5 class="text-info mb-0">{{ number_format($topSupplierQuery->total ?? 0, 0) }}</h5>
                    @else
                        <p class="text-muted mb-0">لا توجد بيانات</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Other Stats --}}
        <div class="col-lg-3 col-md-6">
            <div class="card h-100 shadow">
                <div class="card-header bg-gradient-secondary text-dark">
                    <i class="fas fa-chart-bar me-2"></i>إحصائيات أخرى
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span>المصروفات</span>
                        <span class="text-danger">{{ number_format($totalExpenses ?? 0, 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span>المرتجعات</span>
                        <span class="text-warning">{{ number_format($totalReturns ?? 0, 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span>الرواتب</span>
                        <span class="text-primary">{{ number_format($totalSalaries ?? 0, 0) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Links to Individual Reports --}}
    <div class="card shadow">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>الانتقال للتقرير التفصيلي (بنفس الفلترة)</h5>
        </div>
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="{{ route('reports.invoices', request()->query()) }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-file-invoice-dollar me-1"></i>الفواتير
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="{{ route('reports.sales', request()->query()) }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-chart-line me-1"></i>المبيعات
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="{{ route('reports.inventory', request()->query()) }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-warehouse me-1"></i>المخزون
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="{{ route('reports.expenses', request()->query()) }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-money-bill-wave me-1"></i>المصروفات
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="{{ route('reports.purchases', request()->query()) }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-shopping-cart me-1"></i>المشتريات
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="{{ route('reports.customers', request()->query()) }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-users me-1"></i>العملاء
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sales Trend Chart
    const salesTrendCtx = document.getElementById('salesTrend')?.getContext('2d');
    if (salesTrendCtx) {
        new Chart(salesTrendCtx, {
            type: 'line',
            data: {
                labels: @json($salesTrend->pluck('date')->toArray() ?? []),
                datasets: [{
                    label: 'المبيعات اليومية',
                    data: @json($salesTrend->pluck('daily_total')->toArray() ?? []),
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' }
                }
            }
        });
    }

    // Top Categories Chart
    const categoriesCtx = document.getElementById('categoriesChart')?.getContext('2d');
    if (categoriesCtx) {
        new Chart(categoriesCtx, {
            type: 'doughnut',
            data: {
                labels: @json($topCategories->pluck('inventory.category.name')->filter()->toArray() ?? []),
                datasets: [{
                    data: @json($topCategories->pluck('category_total')->toArray() ?? []),
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
</script>
@endpush
