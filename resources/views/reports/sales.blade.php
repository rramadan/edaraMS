@extends('layouts.app')

@section('title', 'تقارير المبيعات')
@section('header-title', 'تقارير المبيعات')
@section('header-subtitle', 'عرض تفصيلي للمبيعات مع إمكانية التصفية')

@section('content')
<div class="container">
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-header">
            <h5>تصفية التقرير</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="start_date" class="form-label">تاريخ البداية</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="end_date" class="form-label">تاريخ النهاية</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-2">
                    <label for="branch_id" class="form-label">الفرع</label>
                    <select class="form-select" id="branch_id" name="branch_id">
                        <option value="">جميع الفروع</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="employee_id" class="form-label">الموظف</label>
                    <select class="form-select" id="employee_id" name="employee_id">
                        <option value="">جميع الموظفين</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">الحالة</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">جميع الحالات</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>مدفوع</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>معلق</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">تطبيق التصفية</button>
                    <a href="{{ route('reports.sales') }}" class="btn btn-secondary">إعادة تعيين</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-primary">{{ number_format($totalSales, 2) }}</h5>
                    <p class="card-text">إجمالي المبيعات</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-success">{{ number_format($netSales, 2) }}</h5>
                    <p class="card-text">صافي المبيعات</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-warning">{{ number_format($totalDiscount, 2) }}</h5>
                    <p class="card-text">إجمالي الخصومات</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-info">{{ number_format($totalTax, 2) }}</h5>
                    <p class="card-text">إجمالي الضرائب</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Employee Card -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-secondary">{{ $salesInvoices->groupBy('employee_id')->map(function($invoices) { return $invoices->sum('total'); })->sortDesc()->keys()->first() ? $employees->where('id', $salesInvoices->groupBy('employee_id')->map(function($invoices) { return $invoices->sum('total'); })->sortDesc()->keys()->first())->first()->name ?? 'غير محدد' : 'لا توجد بيانات' }}</h5>
                    <p class="card-text">أفضل موظف مبيعات</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Table -->
    <div class="card">
        <div class="card-header">
            <h5>تفاصيل المبيعات</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>رقم الفاتورة</th>
                            <th>التاريخ</th>
                            <th>الفرع</th>
                            <th>الموظف</th>
                            <th>العميل</th>
                            <th>المبلغ</th>
                            <th>الخصم</th>
                            <th>الضريبة</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($salesInvoices as $invoice)
                            <tr>
                                <td>{{ $invoice->invoice_number }}</td>
                                <td>{{ $invoice->created_at->format('Y-m-d') }}</td>
                                <td>{{ $invoice->branch->name ?? 'غير محدد' }}</td>
                                <td>{{ $invoice->employee->user->name ?? 'غير محدد' }}</td>
                                <td>{{ $invoice->customer->name ?? 'عميل نقدي' }}</td>
                                <td>{{ number_format($invoice->total, 2) }}</td>
                                <td>{{ number_format($invoice->discount, 2) }}</td>
                                <td>{{ number_format($invoice->tax, 2) }}</td>
                                <td>{{ number_format($invoice->total - $invoice->discount + $invoice->tax, 2) }}</td>
                                <td>
                                    @if($invoice->status == 'paid')
                                        <span class="badge bg-success">مدفوع</span>
                                    @elseif($invoice->status == 'pending')
                                        <span class="badge bg-warning">معلق</span>
                                    @else
                                        <span class="badge bg-danger">ملغي</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">لا توجد بيانات</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
