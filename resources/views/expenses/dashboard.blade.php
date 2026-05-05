@extends('layouts.app')

@section('title', 'لوحة تحكم المصروفات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>💰 لوحة تحكم المصروفات</h1>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Today Expenses -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5>مصروفات اليوم</h5>
                            <h2>{{ number_format($todayExpenses, 2) }} جنيه</h2>
                        </div>
                        <div class="align-self-start">
                            <i class="bi bi-wallet2 display-4 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Month Expenses -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-dark mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5>مصروفات الشهر</h5>
                            <h2>{{ number_format($monthExpenses, 2) }} جنيه</h2>
                        </div>
                        <div class="align-self-start">
                            <i class="bi bi-calendar3 display-4 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Category -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-info text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5>الأكثر تكراراً</h5>
                            <h2>{{ $topCategory->category->name_ar ?? 'غير محدد' }}</h2>
                            <small>{{ number_format($topCategory->total ?? 0, 2) }} جنيه</small>
                        </div>
                        <div class="align-self-start">
                            <i class="bi bi-bar-chart display-4 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5>عدد الأنواع</h5>
                            <h2>{{ \App\Models\ExpenseCategory::active()->count() }}</h2>
                        </div>
                        <div class="align-self-start">
                            <i class="bi bi-tags display-4 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Expenses -->
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h5>آخر المصروفات</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>التاريخ</th>
                                    <th>النوع</th>
                                    <th>المبلغ</th>
                                    <th>الفرع</th>
                                    <th>الجهة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $recent = \App\Models\Expense::with('category', 'branch')->latest('expense_date')->take(10)->get();
                                @endphp
                                @forelse($recent as $expense)
                                    <tr>
                                        <td>{{ $expense->expense_date->format('Y-m-d') }}</td>
                                        <td>{{ $expense->category->name_ar }}</td>
                                        <td class="fw-bold text-danger">{{ number_format($expense->amount, 2) }}</td>
                                        <td>{{ $expense->branch->name }}</td>
                                        <td>{{ Str::limit($expense->beneficiary, 20) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">لا توجد مصروفات بعد</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h5>مصروفات الشهر (رسم بياني)</h5>
                </div>
                <div class="card-body">
                    <canvas id="expenseChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('expenseChart').getContext('2d');
const chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json(array_keys($chartData)),
        datasets: [{
            label: 'المصروفات (جنيه)',
            data: @json(array_values($chartData)),
            borderColor: 'rgb(220, 53, 69)',
            backgroundColor: 'rgba(220, 53, 69, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value.toLocaleString() + ' جنيه';
                    }
                }
            }
        }
    }
});
</script>
@endpush>
@endsection

