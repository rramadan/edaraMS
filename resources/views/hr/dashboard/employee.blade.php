@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="mb-4">
                <i class="fas fa-user"></i> لوحتي الشخصية
            </h2>
        </div>
    </div>

    <!-- Employee Info Card -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5>{{ $employee->name }}</h5>
                    <p class="text-muted">{{ $employee->email }}</p>
                    <p>{{ $employee->employee->role->name ?? 'بدون دور' }}</p>
                    <p>{{ $employee->employee->branch->name ?? 'بدون فرع' }}</p>
                </div>
            </div>
        </div>

        <!-- Today's Attendance -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">حضور اليوم</h5>
                    @if($todayAttendance)
                        <p><strong>وقت الدخول:</strong> {{ $todayAttendance->check_in?->format('H:i') }}</p>
                        @if($todayAttendance->check_out)
                            <p><strong>وقت الخروج:</strong> {{ $todayAttendance->check_out->format('H:i') }}</p>
                            <p><strong>الساعات:</strong> {{ $todayAttendance->worked_hours }}</p>
                        @else
                            <form action="{{ route('hr.attendance.check-out') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger">تسجيل خروج</button>
                            </form>
                        @endif
                    @else
                        <form action="{{ route('hr.attendance.check-in') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">تسجيل دخول</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- This Month Performance -->
        @if($monthPerformance)
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">أدائي هذا الشهر</h5>
                    <p><strong>المبيعات:</strong> {{ number_format($monthPerformance->total_sales, 2) }}</p>
                    <p><strong>الفواتير:</strong> {{ $monthPerformance->number_of_invoices }}</p>
                    <p><strong>الدرجة:</strong> <span class="badge bg-success">{{ $monthPerformance->overall_score }}</span></p>
                </div>
            </div>
        </div>
        @endif

        <!-- This Month Commission -->
        @if($monthCommission)
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">عمولتي</h5>
                    <p><strong>المبيعات:</strong> {{ number_format($monthCommission->total_sales, 2) }}</p>
                    <p><strong>العمولة:</strong> <span class="badge bg-info">{{ number_format($monthCommission->commission_amount, 2) }}</span></p>
                    <p><strong>البونص:</strong> {{ number_format($monthCommission->bonus_amount ?? 0, 2) }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Monthly Summary -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>ملخص الحضور الشهري</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <h4 class="text-success">{{ $attendanceSummary['present_days'] }}</h4>
                            <small>أيام حضور</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <h4 class="text-danger">{{ $attendanceSummary['absent_days'] }}</h4>
                            <small>أيام غياب</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <h4 class="text-warning">{{ $attendanceSummary['late_days'] }}</h4>
                            <small>أيام تأخير</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <h4 class="text-info">{{ $attendanceSummary['total_hours'] }}</h4>
                            <small>ساعات عمل</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($monthPayslip)
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>راتبي الشهري</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <td><strong>الراتب الأساسي:</strong></td>
                                <td>{{ number_format($monthPayslip->basic_salary, 2) }}</td>
                            </tr>
                            <tr>
                                <td><strong>الإضافات:</strong></td>
                                <td class="text-success">{{ number_format($monthPayslip->additions, 2) }}</td>
                            </tr>
                            <tr>
                                <td><strong>الخصومات:</strong></td>
                                <td class="text-danger">-{{ number_format($monthPayslip->deductions, 2) }}</td>
                            </tr>
                            <tr>
                                <td><strong>العمولات:</strong></td>
                                <td class="text-info">{{ number_format($monthPayslip->commissions, 2) }}</td>
                            </tr>
                            <tr>
                                <td><strong>السلف المخصومة:</strong></td>
                                <td class="text-warning">-{{ number_format($monthPayslip->advances_deducted, 2) }}</td>
                            </tr>
                            <tr class="table-active">
                                <td><strong>الصافي:</strong></td>
                                <td><strong>{{ number_format($monthPayslip->net_salary, 2) }}</strong></td>
                            </tr>
                        </tbody>
                    </table>
                    @if($monthPayslip->status === 'approved')
                    <a href="{{ route('hr.payslips.print', $monthPayslip) }}" class="btn btn-sm btn-primary">طباعة</a>
                    <a href="{{ route('hr.payslips.export-pdf', $monthPayslip) }}" class="btn btn-sm btn-danger">تحميل PDF</a>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>

    @if($expiringDocuments->isNotEmpty())
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5>⚠️ مستندات منتهية الصلاحية قريباً</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>نوع المستند</th>
                                <th>تاريخ الانتهاء</th>
                                <th>الإجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expiringDocuments as $doc)
                            <tr>
                                <td>{{ $doc->document_type }}</td>
                                <td>{{ $doc->expiry_date->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('hr.documents.download', $doc) }}" class="btn btn-sm btn-info">تحميل</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($recentAdvances->isNotEmpty())
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>آخر طلبات السلف</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>المبلغ</th>
                                <th>السبب</th>
                                <th>الحالة</th>
                                <th>تاريخ الطلب</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAdvances as $advance)
                            <tr>
                                <td>{{ number_format($advance->amount, 2) }}</td>
                                <td>{{ $advance->reason }}</td>
                                <td>
                                    @if($advance->status === 'pending')
                                        <span class="badge bg-warning">قيد الانتظار</span>
                                    @elseif($advance->status === 'approved')
                                        <span class="badge bg-success">معتمد</span>
                                    @elseif($advance->status === 'rejected')
                                        <span class="badge bg-danger">مرفوض</span>
                                    @else
                                        <span class="badge bg-info">تم الدفع</span>
                                    @endif
                                </td>
                                <td>{{ $advance->request_date->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
