@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">تقرير الموظفين (مالي)</h1>

    <form method="GET" class="mb-4">
        <div class="row">
            <div class="col-md-3">
                <label>الشهر</label>
                <input type="month" name="month" value="{{ request('month') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label>النوع</label>
                <select name="type" class="form-control">
                    <option value="">جميع</option>
                    <option value="salary" {{ request('type') == 'salary' ? 'selected' : '' }}>الرواتب</option>
                    <option value="attendance" {{ request('type') == 'attendance' ? 'selected' : '' }}>الحضور</option>
                    <option value="advances" {{ request('type') == 'advances' ? 'selected' : '' }}>السلف</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mt-4 col-md-2">فلترة</button>
        </div>
    </form>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>إجمالي الرواتب</h5>
                    <h3>{{ number_format($totalSalaries, 2) }} ر.س</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>عدد أيام الحضور</h5>
                    <h3>{{ $totalAttendance }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>إجمالي السلف</h5>
                    <h3>{{ number_format($totalAdvances, 2) }} ر.س</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <canvas id="employeesChart" height="100"></canvas>
        </div>
    </div>

    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#salaries">الرواتب</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#attendance">الحضور</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#advances">السلف والخصومات</a>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active">
            <div class="card mt-3">
                <div class="card-header">
                    <div>
                        <a href="{{ route('reports.employees.export-pdf') }}" class="btn btn-danger">PDF</a>
                        <a href="{{ route('reports.employees.export-excel') }}" class="btn btn-success">Excel</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>الموظف</th>
                                    <th>الراتب الأساسي</th>
                                    <th>المكافآت/البدلات</th>
                                    <th>الخصومات</th>
                                    <th>الصافي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employees as $employee)
                                <tr>
                                    <td>
                                        <strong>{{ $employee->user->name ?? 'غير محدد' }}</strong>
                                        @if($employee->phone)
                                        <br><small class="text-muted">{{ $employee->phone }}</small>
                                        @endif
                                    </td>
                                    <td>{{ number_format($employee->latestPayslip->basic_salary ?? 0, 2) }} ر.س</td>
                                    <td>{{ number_format($employee->latestPayslip->additions ?? 0, 2) }} ر.س</td>
                                    <td>{{ number_format($employee->latestPayslip->deductions ?? 0, 2) }} ر.س</td>
                                    <td>
                                        @if($employee->latestPayslip)
                                            <strong class="text-success">{{ number_format($employee->latestPayslip->net_salary ?? 0, 2) }} ر.س</strong>
                                        @else
                                            <span class="text-warning">لا يوجد كشف</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        لا يوجد موظفين أو بيانات رواتب لهذا الشهر
                                    </td>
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
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Tab functionality
$('.nav-tabs a').on('click', function (e) {
  e.preventDefault()
  $(this).tab('show')
})

// Charts
var ctx = document.getElementById('employeesChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['الرواتب', 'الحضور', 'السلف'],
        datasets: [{
            data: [{{ $totalSalaries }}, {{ $totalAttendance }}, {{ $totalAdvances }}],
            backgroundColor: ['#36A2EB', '#FFCE56', '#FF6384']
        }]
    }
});
</script>
@endpush

