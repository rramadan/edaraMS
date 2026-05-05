@extends('layouts.app')

@section('title', 'تقرير المرتجعات')

@section('content')
<div class="container-fluid py-5" dir="rtl">
    <!-- Header -->
    <div class="row align-items-center mb-5">
        <div class="col-md-8">
            <h1 class="h2 fw-bold text-dark mb-2">تقرير المرتجعات</h1>
            <p class="text-muted mb-0">عرض تفصيلي لجميع عمليات المرتجعات مع إحصائيات شاملة</p>
        </div>
        <div class="col-md-4 text-end">

        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-5">
        <div class="card-header bg-light py-3">
            <h6 class="mb-0 fw-bold">فلاتر البحث</h6>
        </div>
        <div class="card-body">
            <form method="GET" id="filterForm">
                <div class="row g-3 align-items-start">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">النطاق الزمني</label>
                        <div class="btn-group w-100" role="group">
                            <button type="button" onclick="setDateRange('today')" class="btn btn-outline-primary active">اليوم</button>
                            <button type="button" onclick="setDateRange('week')" class="btn btn-outline-primary">الأسبوع</button>
                            <button type="button" onclick="setDateRange('month')" class="btn btn-outline-primary">الشهر</button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted">من تاريخ</label>
                        <input type="date" name="start_date" id="start_date" value="{{ request('start_date', $startDate->format('Y-m-d')) }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted">إلى تاريخ</label>
                        <input type="date" name="end_date" id="end_date" value="{{ request('end_date', $endDate->format('Y-m-d')) }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted">العميل</label>
                        <select name="customer_id" class="form-select form-select-sm">
                            <option value="">جميع العملاء</option>
                            @foreach($customers->take(50) as $customer)
                                <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted">تجاه المرتجعات الشهرية</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="ignore_monthly" id="ignore_monthly" {{ $ignoreMonthly ? 'checked' : '' }}>
                            <label class="form-check-label small" for="ignore_monthly">
                                استبعاد الشهرية
                            </label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i>فلترة
                        </button>
                        <a href="{{ route('reports.returns') }}" class="btn btn-outline-secondary w-100 mt-2 btn-sm">مسح</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-undo fa-3x text-danger mb-3"></i>
                    <h3 class="fw-bold text-dark">{{ number_format($totalReturns, 0) }} ج.م</h3>
                    <p class="text-muted mb-1">إجمالي المرتجعات</p>
                    <small class="badge bg-danger">القيمة الكلية</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-file-invoice fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold text-dark">{{ $returns->total() }}</h3>
                    <p class="text-muted mb-1">عدد الفواتير</p>
                    <small class="badge bg-primary">المرتجعات</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-calculator fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold text-dark">{{ number_format($avgReturn ?? 0, 0) }} ج.م</h3>
                    <p class="text-muted mb-1">متوسط المرتجع</p>
                    <small class="badge bg-success">لكل فاتورة</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-user-times fa-3x text-warning mb-3"></i>
                    <h3 class="fw-bold text-dark">{{ $topCustomerName ?? '---' }}</h3>
                    <p class="text-muted mb-1">الأكثر مرتجعاً</p>
                    <small class="badge bg-warning">العميل</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Reasons Distribution Summary --}}
    @if(isset($reasonsDistribution) && $reasonsDistribution->count() > 0)
    <div class="row g-4 mb-5">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-gradient-info text-white">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-chart-pie me-2"></i>توزيع أسباب المرتجعات
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>السبب</th>
                                    <th class="text-center">عدد المرتجعات</th>
                                    <th class="text-center">القيمة</th>
                                    <th class="text-center">النسبة %</th>
                                </tr>
                            </thead>
                            <tbody>
@foreach($reasonsDistribution->take(10) as $reason)
                                <tr>
                                    <td>
                                        <strong>{{ $reason->label ?? ($reason['label'] ?? 'غير محدد') }}</strong>
                                        @if(($reason->label ?? $reason['label']) == 'غير محدد')
                                            <span class="badge bg-warning ms-2">غير محدد</span>
                                        @endif
                                    </td>
                                    <td class="text-center fw-bold">{{ $reason->count ?? ($reason['count'] ?? 0) }}</td>
                                    <td class="text-center text-danger fw-bold">{{ number_format($reason->total ?? ($reason['total'] ?? 0), 0) }} ج.م</td>
                                    <td class="text-center">
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar {{ (($reason->label ?? $reason['label']) == 'غير محدد') ? 'bg-warning' : 'bg-info' }}"
                                                 role="progressbar" 
                                                 style="width: {{ $totalReturns > 0 ? (($reason->total ?? $reason['total'] ?? 0) / $totalReturns * 100) : 0 }}%"
                                                 aria-valuenow="{{ $totalReturns > 0 ? (($reason->total ?? $reason['total'] ?? 0) / $totalReturns * 100) : 0 }}" 
                                                 aria-valuemin="0" aria-valuemax="100">
                                                {{ $totalReturns > 0 ? number_format((($reason->total ?? $reason['total'] ?? 0) / $totalReturns * 100), 1) : 0 }}%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @include('reports.partials.returns-charts')

    <div class="row g-5">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center bg-light">
                    <h6 class="mb-0 fw-bold">سجل المرتجعات</h6>
                    <div>
                        <a href="{{ route('reports.returns.export-excel', request()->query()) }}" class="btn btn-success btn-sm me-1">
                            <i class="fas fa-file-excel"></i>
                        </a>
                        <a href="{{ route('reports.returns.export-pdf', request()->query()) }}" class="btn btn-danger btn-sm">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>الرقم / التاريخ</th>
                                    <th>العميل</th>
                                    <th class="text-center">المبلغ</th>
                                    <th>السبب</th>
                                    <th class="text-center">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($returns as $return)
                                    <tr>
                                        <td>
                                            <strong>#{{ $return->id }}</strong><br>
                                            <small class="text-muted">{{ $return->created_at->format('Y/m/d H:i') }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ $return->customer->name ?? 'عميل نقدي' }}</strong><br>
                                            <small>{{ $return->customer->phone ?? '---' }}</small>
                                        </td>
                                        <td class="text-center fw-bold text-danger">
                                            {{ number_format($return->total_return_amount, 2) }} ج.م
                                        </td>
                                        <td>
                                            <small class="text-truncate d-block" style="max-width: 200px;" title="{{ $return->reason }}">
                                                {{ $return->reason ?: 'غير محدد' }}
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('sales-returns.show', $return->id) }}" class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">لا توجد بيانات</h5>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($returns->hasPages())
                    <div class="card-footer bg-light py-3">
                        {{ $returns->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow h-100">
                <div class="card-header bg-light">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-trophy text-warning me-2"></i>الأكثر إرجاعاً
                    </h6>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($topCustomers->take(8) as $customer)
                        <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div>
                                <div class="fw-bold small">{{ $customer->customer->name }}</div>
                                <small class="text-muted">{{ $customer->return_count }} مرتجع</small>
                            </div>
                            <div class="text-danger fw-bold">
                                {{ number_format($customer->total_returns, 0) }} ج.م
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            لا توجد بيانات
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function setDateRange(range) {
    const today = new Date().toISOString().split('T')[0];
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    
    let start = new Date();
    if (range === 'today') start.setHours(0,0,0,0);
    else if (range === 'week') start.setDate(start.getDate() - 6);
    else if (range === 'month') start.setDate(1); // Set to start of current month
    
    startInput.value = start.toISOString().split('T')[0];
    endInput.value = today;

    // Update active button state
    const buttons = document.querySelectorAll('.btn-group .btn');
    buttons.forEach(btn => btn.classList.remove('active'));
    if (event && event.currentTarget) {
        event.currentTarget.classList.add('active');
    }
}
</script>
@endsection
