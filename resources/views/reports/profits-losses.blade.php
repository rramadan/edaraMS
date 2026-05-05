@extends('layouts.app')

@section('title', 'الأرباح والخسائر')
@section('header-title', 'الأرباح والخسائر')
@section('header-subtitle', 'تحليل الأرباح والخسائر للفترة المحددة')

@section('content')
<div class="container">
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">تاريخ البداية</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">تاريخ النهاية</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary d-block">تحديث التقرير</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Financial Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-primary">{{ number_format($salesRevenue, 2) }}</h5>
                    <p class="card-text">إيرادات المبيعات</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-danger">{{ number_format($cogs, 2) }}</h5>
                    <p class="card-text">تكلفة البضاعة المباعة</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-success">{{ number_format($grossProfit, 2) }}</h5>
                    <p class="card-text">الربح الإجمالي</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($netProfit, 2) }}</h5>
                    <p class="card-text">صافي الربح</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Breakdown -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>تحليل الإيرادات</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>إيرادات المبيعات:</strong>
                        <span class="float-end">{{ number_format($salesRevenue, 2) }}</span>
                    </div>
                    <div class="mb-3">
                        <strong>تكلفة البضاعة المباعة:</strong>
                        <span class="float-end text-danger">-{{ number_format($cogs, 2) }}</span>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <strong>الربح الإجمالي:</strong>
                        <span class="float-end text-success">{{ number_format($grossProfit, 2) }}</span>
                    </div>
                    <div class="mb-3">
                        <strong>المصروفات التشغيلية:</strong>
                        <span class="float-end text-danger">-{{ number_format($operatingExpenses, 2) }}</span>
                    </div>
                    <hr>
                    <div>
                        <strong>صافي الربح:</strong>
                        <span class="float-end {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($netProfit, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>معلومات إضافية</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>ملاحظة:</strong> هذا التقرير يعتمد على البيانات المتاحة في النظام.
                        قد تحتاج إلى إضافة المصروفات التشغيلية للحصول على صورة أكثر دقة.
                    </div>

                    <div class="mb-3">
                        <strong>الفترة:</strong>
                        <span class="float-end">{{ $startDate->format('Y-m-d') }} إلى {{ $endDate->format('Y-m-d') }}</span>
                    </div>

                    <div class="mb-3">
                        <strong>معدل الربح:</strong>
                        <span class="float-end">
                            @if($salesRevenue > 0)
                                {{ number_format(($netProfit / $salesRevenue) * 100, 2) }}%
                            @else
                                0.00%
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
