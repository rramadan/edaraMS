@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('reports.quotations-by-category') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-right"></i> العودة للتقرير الرئيسي
            </a>
        </div>
        <h1 class="h3 mb-0 text-gray-800">تفاصيل التصنيف: {{ $categoryName }}</h1>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">الفلاتر</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.quotations-by-category.detail', $categoryId) }}" class="row g-3">
                <div class="col-md-2">
                    <label for="start_date" class="form-label">من تاريخ</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-2">
                    <label for="end_date" class="form-label">إلى تاريخ</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-2">
                    <label for="branch_id" class="form-label">الفرع</label>
                    <select class="form-control" id="branch_id" name="branch_id">
                        <option value="">كل الفروع</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="customer_id" class="form-label">العميل</label>
                    <select class="form-control" id="customer_id" name="customer_id">
                        <option value="">كل العملاء</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="employee_id" class="form-label">الموظف</label>
                    <select class="form-control" id="employee_id" name="employee_id">
                        <option value="">كل الموظفين</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->user->name ?? $employee->id }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">الحالة</label>
                    <select class="form-control" id="status" name="status">
                        <option value="">كل الحالات</option>
                        <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>جديد</option>
                        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>مقبول</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>مرفوض</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>منتهي</option>
                        <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>محوّل إلى فاتورة</option>
                    </select>
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> تطبيق الفلاتر
                    </button>
                    <a href="{{ route('reports.quotations-by-category.detail', $categoryId) }}" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> إعادة تعيين
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">عدد عروض الأسعار</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $categorySummary['total_quotations'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">إجمالي القيمة</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($categorySummary['total_value'], 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">المقبولة</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $categorySummary['accepted_count'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">المحوّلة</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $categorySummary['converted_count'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">المرفوضة</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $categorySummary['rejected_count'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">المنتهية</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $categorySummary['expired_count'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">تفاصيل عروض الأسعار</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>رقم عرض السعر</th>
                            <th>العميل</th>
                            <th>الفرع</th>
                            <th>اسم المنتج</th>
                            <th>سعر القطعة</th>
                            <th>تاريخ العرض</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($detailedItems as $item)
                            <tr>
                                <td>{{ $item['quotation_number'] }}</td>
                                <td>{{ $item['customer_name'] }}</td>
                                <td>{{ $item['branch_name'] }}</td>
                                <td>{{ $item['product_name'] }}</td>
                                <td>{{ number_format($item['price_per_unit'], 2) }}</td>
                                <td>{{ $item['created_at']->format('Y-m-d') }}</td>
                                <td>
                                    @switch($item['status'])
                                        @case('new')
                                            <span class="badge bg-primary">جديد</span>
                                            @break
                                        @case('accepted')
                                            <span class="badge bg-success">مقبول</span>
                                            @break
                                        @case('rejected')
                                            <span class="badge bg-danger">مرفوض</span>
                                            @break
                                        @case('expired')
                                            <span class="badge bg-secondary">منتهي</span>
                                            @break
                                        @case('converted')
                                            <span class="badge bg-info">محوّل</span>
                                            @break
                                    @endswitch
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">لا توجد بيانات</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
