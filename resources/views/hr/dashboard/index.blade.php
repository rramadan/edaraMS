@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="mb-4">
                <i class="fas fa-users"></i> لوحة تحكم الموارد البشرية
            </h2>
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">إجمالي الموظفين</h5>
                    <h3>{{ $stats['total_employees'] }}</h3>
                    <small>نشط: {{ $stats['active_employees'] }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">الحضور اليوم</h5>
                    <h3>{{ $stats['today_present'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5 class="card-title">الغياب اليوم</h5>
                    <h3>{{ $stats['today_absent'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">سلف قيد الانتظار</h5>
                    <h3>{{ $stats['pending_advances'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Cards -->
    <div class="row mb-4">
        <div class="col-md-2 mb-3">
            <a href="{{ route('hr.attendance.index') }}" class="card text-center text-decoration-none card-hover">
                <div class="card-body">
                    <i class="fas fa-check-circle fa-2x text-primary mb-3"></i>
                    <h5>الحضور والانصراف</h5>
                </div>
            </a>
        </div>
        <div class="col-md-2 mb-3">
            <a href="{{ route('hr.salaries.index') }}" class="card text-center text-decoration-none card-hover">
                <div class="card-body">
                    <i class="fas fa-money-bill fa-2x text-success mb-3"></i>
                    <h5>إدارة الرواتب</h5>
                </div>
            </a>
        </div>
        <div class="col-md-2 mb-3">
            <a href="{{ route('hr.payslips.index') }}" class="card text-center text-decoration-none card-hover">
                <div class="card-body">
                    <i class="fas fa-file-invoice-dollar fa-2x text-info mb-3"></i>
                    <h5>كروت الرواتب</h5>
                </div>
            </a>
        </div>
        <div class="col-md-2 mb-3">
            <a href="{{ route('hr.accounts.index') }}" class="card text-center text-decoration-none card-hover">
                <div class="card-body">
                    <i class="fas fa-book-open fa-2x text-secondary mb-3"></i>
                    <h5>كشف حساب الموظف</h5>
                </div>
            </a>
        </div>
        <div class="col-md-2 mb-3">
            <a href="{{ route('hr.advances.index') }}" class="card text-center text-decoration-none card-hover">
                <div class="card-body">
                    <i class="fas fa-hand-holding-usd fa-2x text-warning mb-3"></i>
                    <h5>إدارة السلف</h5>
                </div>
            </a>
        </div>
        <div class="col-md-2 mb-3">
            <a href="{{ route('hr.commissions.index') }}" class="card text-center text-decoration-none card-hover">
                <div class="card-body">
                    <i class="fas fa-chart-line fa-2x text-danger mb-3"></i>
                    <h5>العمولات</h5>
                </div>
            </a>
        </div>
        <div class="col-md-2 mb-3">
            <a href="{{ route('hr.performances.index') }}" class="card text-center text-decoration-none card-hover">
                <div class="card-body">
                    <i class="fas fa-chart-bar fa-2x text-secondary mb-3"></i>
                    <h5>تقييم الأداء</h5>
                </div>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-2 mb-3">
            <a href="{{ route('hr.allowances.index') }}" class="card text-center text-decoration-none card-hover">
                <div class="card-body">
                    <i class="fas fa-box fa-2x text-dark mb-3"></i>
                    <h5>إدارة العهد</h5>
                </div>
            </a>
        </div>
        <div class="col-md-2 mb-3">
            <a href="{{ route('hr.documents.index') }}" class="card text-center text-decoration-none card-hover">
                <div class="card-body">
                    <i class="fas fa-folder fa-2x text-light mb-3"></i>
                    <h5>المستندات</h5>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Data -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>آخر الحضور</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>الموظف</th>
                                <th>وقت الدخول</th>
                                <th>وقت الخروج</th>
                                <th>الساعات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAttendances as $attendance)
                            <tr>
                                <td>{{ $attendance->safe_employee_name }}</td>
                                <td>{{ $attendance->check_in?->format('H:i') }}</td>
                                <td>{{ $attendance->check_out?->format('H:i') }}</td>
                                <td>{{ $attendance->worked_hours ?? 'قيد المعالجة' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>سلف قيد الانتظار</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>الموظف</th>
                                <th>المبلغ</th>
                                <th>التاريخ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingAdvances as $advance)
                            <tr>
                                <td>{{ $advance->safe_employee_name }}</td>
                                <td>{{ number_format($advance->amount, 2) }}</td>
                                <td>{{ $advance->request_date->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card-hover {
    transition: transform 0.2s, box-shadow 0.2s;
}

.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    color: inherit;
}
</style>
@endsection
