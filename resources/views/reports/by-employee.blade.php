@extends('layouts.app')

@section('title', 'تقارير حسب الموظف')
@section('header-title', 'تقارير حسب الموظف')
@section('header-subtitle', 'أداء المبيعات لكل موظف')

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

    <!-- Employee Reports -->
    <div class="row">
        @forelse($employeeReports as $report)
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title">{{ $report['employee']->name }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <h6 class="text-primary">{{ number_format($report['total_sales'], 2) }}</h6>
                                <small>إجمالي المبيعات</small>
                            </div>
                            <div class="col-6">
                                <h6 class="text-success">{{ $report['total_invoices'] }}</h6>
                                <small>عدد الفواتير</small>
                            </div>
                        </div>
                        <hr>
                        <div class="text-center">
                            <h6 class="text-warning">{{ number_format($report['average_sale'], 2) }}</h6>
                            <small>متوسط المبيعات للفاتورة</small>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    لا يوجد موظفين لعرض التقارير
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
