@extends('layouts.app')
@section('content')
<div class="container">
    <h1 class="mb-4">تقرير التحليل الذكي للمخزون والمبيعات</h1>
    <form method="GET" action="{{ route('reports.smart-analysis') }}" class="mb-4">
        <div class="row g-2">
            <div class="col-md-2">
                <label>من</label>
                <input type="date" name="from" class="form-control" value="{{ request('from', date('Y-m-01')) }}">
            </div>
            <div class="col-md-2">
                <label>إلى</label>
                <input type="date" name="to" class="form-control" value="{{ request('to', date('Y-m-d')) }}">
            </div>
            <div class="col-md-2">
                <label>الفرع</label>
                <select name="branch_id" class="form-control">
                    <option value="">الكل</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label>التصنيف</label>
                <select name="category_id" class="form-control">
                    <option value="">الكل</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label>المورد</label>
                <select name="supplier_id" class="form-control">
                    <option value="">الكل</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label>أيام التغطية</label>
                <input type="number" name="coverage_days" class="form-control" value="{{ request('coverage_days', 7) }}" min="1" max="90">
            </div>
        </div>
        <div class="mt-3">
            <button class="btn btn-primary">تحديث التقرير</button>
            <!--<a href="{{ route('reports.smart-analysis.export', array_merge(request()->all(), ['type' => 'pdf'])) }}" class="btn btn-danger">تصدير PDF</a>-->
            <a href="{{ route('reports.smart-analysis.export', array_merge(request()->all(), ['type' => 'excel'])) }}" class="btn btn-success">تصدير Excel</a>
        </div>
    </form>
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-bg-danger mb-3">
                <div class="card-body text-center">
                    <h5 class="card-title">عدد المنتجات الناقصة</h5>
                    <h2>{{ $lowStockProducts->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success mb-3">
                <div class="card-body text-center">
                    <h5 class="card-title">أكثر منتج مبيعًا</h5>
                    <h2>{{ $topSellingProducts->first()->product_name ?? '-' }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-warning mb-3">
                <div class="card-body text-center">
                    <h5 class="card-title">أقل منتج مبيعًا</h5>
<h2>{{ $slowMovingProducts->first()?->product?->product_name ?? '-' }}</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-12">
            <h4>تقرير المنتجات الناقصة</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>اسم المنتج</th>
                            <th>الكمية الحالية</th>
                            <th>الحد الأدنى</th>
                            <th>متوسط البيع اليومي</th>
                            <th>الكمية المقترحة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStockProducts as $product)
                        <tr>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ $product->low_stock_alert }}</td>
                            <td>{{ number_format($product->avg_daily_sales, 2) }}</td>
                            <td>{{ $product->suggested_qty }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-12">
            <h4>المنتجات الأكثر مبيعًا</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>اسم المنتج</th>
                            <th>إجمالي الكمية المباعة</th>
                            <th>عدد مرات البيع</th>
                            <th>إجمالي الإيرادات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topSellingProducts as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->total_quantity }}</td>
                            <td>{{ $item->sales_count }}</td>
                            <td>{{ number_format($item->total_revenue, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-12">
            <h4>المنتجات الراكدة</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>اسم المنتج</th>
                            <th>آخر تاريخ بيع</th>
                            <th>الكمية الحالية</th>
                            <th>مدة الركود (يوم)</th>
                        </tr>
                    </thead>
                    <tbody>
@foreach($slowMovingProducts as $item)
                        <tr>
                            <td>{{ $item->product?->product_name ?? '-' }}</td>
                            <td>{{ $item->last_sale_date ? date('Y-m-d', strtotime($item->last_sale_date)) : '-' }}</td>
                            <td>{{ $item->current_qty }}</td>
                            <td>{{ $item->days_since_last_sale ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-12">
            <h4>اقتراح المنتجات المطلوبة</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>اسم المنتج</th>
                            <th>الكمية الحالية</th>
                            <th>الكمية المقترحة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reorderSuggestions as $product)
                        <tr>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ $product->suggested_qty }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-12">
            <h4>تحليل الاتجاهات</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>اسم المنتج</th>
                            <th>كمية الفترة الحالية</th>
                            <th>كمية الفترة السابقة</th>
                            <th>الاتجاه</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trendsAnalysis as $trend)
                        <tr>
                            <td>{{ $trend['product_name'] }}</td>
                            <td>{{ $trend['qty_period1'] }}</td>
                            <td>{{ $trend['qty_period2'] }}</td>
                            <td>
                                @if($trend['trend'] == 'up')
                                    <span class="badge bg-success">صاعد</span>
                                @elseif($trend['trend'] == 'down')
                                    <span class="badge bg-danger">هابط</span>
                                @else
                                    <span class="badge bg-secondary">ثابت</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
