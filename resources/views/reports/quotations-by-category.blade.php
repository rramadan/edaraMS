@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">تقرير عروض الأسعار حسب التصنيفات</h1>
        <div>
            <a href="{{ route('reports.quotations-by-category.export-pdf', request()->query()) }}" class="btn btn-danger btn-sm">
                <i class="fas fa-file-pdf"></i> تصدير PDF
            </a>
            <a href="{{ route('reports.quotations-by-category.export-excel', request()->query()) }}" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel"></i> تصدير Excel
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">الفلاتر</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.quotations-by-category') }}" class="row g-3">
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
                    <a href="{{ route('reports.quotations-by-category') }}" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> إعادة تعيين
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">إجمالي عروض الأسعار</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalQuotations }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">إجمالي قيمة العروض</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalValue, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">نسبة التحويل لفواتير</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $conversionRate }}%</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">نسبة القبول</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $acceptanceRate }}%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPIs Section -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">أكثر تصنيف يحتوي على عروض</h6>
                </div>
                <div class="card-body">
                    @if($mostCategory)
                        <h5>{{ $mostCategory['category_name'] }}</h5>
                        <p class="text-muted">عدد العروض: {{ $mostCategory['quotation_count'] }}</p>
                    @else
                        <p class="text-muted">لا توجد بيانات</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">أكثر منتج تم إدراجه</h6>
                </div>
                <div class="card-body">
                    @if($mostQuotedProduct)
                        <h5>{{ $mostQuotedProduct['product_name'] }}</h5>
                        <p class="text-muted">عدد المرات: {{ $mostQuotedProduct['count'] }}</p>
                    @else
                        <p class="text-muted">لا توجد بيانات</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">حالة العروض</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <span class="badge bg-success">مقبول: {{ $acceptedCount }}</span>
                        </div>
                        <div class="col-6">
                            <span class="badge bg-info">محوّل: {{ $convertedCount }}</span>
                        </div>
                        <div class="col-6 mt-2">
                            <span class="badge bg-danger">مرفوض: {{ $rejectedCount }}</span>
                        </div>
                        <div class="col-6 mt-2">
                            <span class="badge bg-secondary">منتهي: {{ $expiredCount }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">التصنيفات</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>التصنيف</th>
                            <th>عدد عروض الأسعار</th>
                            <th>إجمالي قيمة العروض</th>
                            <th>المقبولة</th>
                            <th>المحوّلة لفواتير</th>
                            <th>نسبة التنفيذ</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categoryData as $category)
                            @php
                                $executionRate = $category['quotation_count'] > 0 
                                    ? round((($category['accepted_count'] + $category['converted_count']) / $category['quotation_count']) * 100, 1) 
                                    : 0;
                            @endphp
                            <tr>
                                <td>{{ $category['category_name'] }}</td>
                                <td>{{ $category['quotation_count'] }}</td>
                                <td>{{ number_format($category['total_amount'], 2) }}</td>
                                <td>{{ $category['accepted_count'] }}</td>
                                <td>{{ $category['converted_count'] }}</td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $executionRate }}%">
                                            {{ $executionRate }}%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('reports.quotations-by-category.detail', array_merge(request()->query(), ['categoryId' => $category['category_id']])) }}" 
                                       class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> عرض التفاصيل
                                    </a>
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
