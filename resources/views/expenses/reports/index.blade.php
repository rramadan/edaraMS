@extends('layouts.app')

@section('title', 'تقارير المصروفات')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h2>📊 تقارير المصروفات</h2>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <form method="GET">
                        <h5>فلاتر التقرير</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label>من تاريخ</label>
                                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                            </div>
                            <div class="col-md-6">
                                <label>إلى تاريخ</label>
                                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                            </div>
                            <div class="col-md-6">
                                <label>نوع المصروف</label>
                                <select name="category_id" class="form-select">
                                    <option value="">الكل</option>
                                    @foreach($categories ?? [] as $category)
                                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>الفرع</label>
                                <select name="branch_id" class="form-select">
                                    <option value="">الكل</option>
                                    @foreach($branches ?? [] as $branch)
                                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">عرض التقرير</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="row g-3">
                <div class="col-12">
                    <a href="{{ route('expenses.reports.category') }}" class="btn btn-outline-info btn-lg w-100 h-100 p-4 text-center">
                        <i class="bi bi-pie-chart fs-1 d-block mb-2"></i>
                        <h6>تقرير حسب النوع</h6>
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('expenses.reports.daily') }}" class="btn btn-outline-success btn-lg w-100 h-100 p-3 text-center">
                        <i class="bi bi-calendar-day fs-2 d-block mb-2"></i>
                        <h6>يومي</h6>
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('expenses.reports.branch') }}" class="btn btn-outline-warning btn-lg w-100 h-100 p-3 text-center">
                        <i class="bi bi-building fs-2 d-block mb-2"></i>
                        <h6>حسب الفرع</h6>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>نتائج التقرير <small class="text-muted">({{ $expenses->total() }} سجل)</small></h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>التاريخ</th>
                                    <th>النوع</th>
                                    <th>المبلغ</th>
                                    <th>الفرع</th>
                                    <th>الجهة</th>
                                    <th>طريقة الدفع</th>
                                    <th>إضافة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expenses as $expense)
                                    <tr>
                                        <td>{{ $expense->expense_date->format('Y-m-d') }}</td>
                                        <td>{{ $expense->category->name_ar }}</td>
                                        <td class="fw-bold text-danger">{{ number_format($expense->amount, 2) }}</td>
                                        <td>{{ $expense->branch->name }}</td>
                                        <td>{{ $expense->beneficiary }}</td>
                                        <td>
                                            @switch($expense->payment_method)
                                                @case('cash') <span class="badge bg-success">نقدي</span> @break
                                                @case('bank') <span class="badge bg-primary">بنك</span> @break
                                                @case('vault') <span class="badge bg-warning">خزنة</span> @break
                                            @endswitch
                                        </td>
                                        <td>{{ $expense->created_at->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            لا توجد بيانات مطابقة للفلاتر
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $expenses->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

