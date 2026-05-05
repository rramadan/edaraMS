@extends('layouts.app')

@section('title', '📊 تقرير المصروفات حسب الفرع')

@section('content')
<div class="container">
    <div class="row justify-content-center mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1">
                        <i class="bi bi-building-fill text-warning me-2"></i>
                        تقرير المصروفات حسب الفرع
                    </h2>
                    <p class="text-muted mb-0">توزيع المصروفات التشغيلية حسب الفروع</p>
                </div>
                <a href="{{ route('expenses.reports') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> العودة للتقارير
                </a>
            </div>
        </div>
    </div>

    @php
        $grandTotal = $data->sum('total');
        $totalBranches = $data->count();
        $grandCount = 0;
        foreach($data as $item) {
            $grandCount += \App\Models\Expense::where('branch_id', $item->branch_id)->count();
        }
    @endphp

    @if($grandTotal > 0)
    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3 class="mb-1">{{ number_format($grandTotal, 2) }}</h3>
                    <p class="mb-0">الإجمالي الكلي</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5>{{ number_format($grandCount) }}</h5>
                    <p class="mb-0">إجمالي العمليات</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h5>{{ $totalBranches }}</h5>
                    <p class="mb-0">عدد الفروع</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <button class="btn btn-outline-danger btn-lg w-100" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> طباعة التقرير
            </button>
        </div>
    </div>

    <!-- Branches Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0"><i class="bi bi-table me-2"></i>تفاصيل التوزيع حسب الفرع</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="border-0">الفرع</th>
                                    <th class="border-0 text-center">عدد العمليات</th>
                                    <th class="border-0 text-end">المجموع</th>
                                    <th class="border-0 text-center">النسبة المئوية</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $item)
                                    @php
                                        $percentage = $grandTotal > 0 ? round(($item->total / $grandTotal) * 100, 1) : 0;
                                        $count = \App\Models\Expense::where('branch_id', $item->branch_id)->count();
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $item->branch->name ?? 'غير محدد' }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info">{{ number_format($count) }}</span>
                                        </td>
                                        <td class="text-end fw-bold text-danger fs-6">
                                            {{ number_format($item->total, 2) }} جنيه
                                        </td>
                                        <td class="text-center">
                                            <div class="progress" style="height: 25px;">
                                                <div class="progress-bar bg-warning" 
                                                     role="progressbar" 
                                                     style="width: {{ $percentage }}%"
                                                     title="{{ $percentage }}%">
                                                    {{ $percentage }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5">
                                            <i class="bi bi-building-x display-4 text-muted mb-3"></i>
                                            <h5 class="text-muted">لا توجد بيانات مصروفات حسب الفروع</h5>
                                            <p class="text-muted">قم بتسجيل بعض المصروفات لعرض التقرير</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="table-dark">
                                <tr>
                                    <th>الإجمالي الكلي</th>
                                    <td class="text-center"><strong>{{ number_format($grandCount) }}</strong></td>
                                    <th class="text-end fw-bold fs-5 text-white">{{ number_format($grandTotal, 2) }} جنيه</th>
                                    <td class="text-center"><strong>100%</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="row">
        <div class="col-md-8 mx-auto text-center py-5">
            <i class="bi bi-buildings display-1 text-muted mb-4 d-block"></i>
            <h4 class="text-muted mb-3">لا توجد مصروفات مسجلة حسب الفروع</h4>
            <p class="text-muted mb-4">هذا التقرير يعرض توزيع المصروفات حسب الفروع. قم بتسجيل بعض المصروفات لمشاهدة الإحصائيات.</p>
            <a href="{{ route('expenses.expenses.index') }}" class="btn btn-warning btn-lg">
                <i class="bi bi-plus-circle me-2"></i>تسجيل مصروف جديد
            </a>
        </div>
    </div>
    @endif
</div>

<style>
@media print {
    .btn, .card-header { display: none !important; }
    .container { max-width: 100% !important; }
    table { font-size: 12px !important; }
}
.progress { border-radius: 12px; }
.progress-bar { font-weight: bold; }
.table tfoot { font-size: 1.1em; }
</style>
@endsection

