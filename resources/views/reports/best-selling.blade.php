@extends('layouts.app')

@section('title', 'أكثر المنتجات مبيعًا')
@section('header-title', 'أكثر المنتجات مبيعًا')
@section('header-subtitle', 'ترتيب المنتجات الأكثر مبيعًا حسب الكمية والإيرادات')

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

    <!-- Best Selling Products Table -->
    <div class="card">
        <div class="card-header">
            <h5>أكثر المنتجات مبيعًا</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>الترتيب</th>
                            <th>اسم المنتج</th>
                            <th>الكمية المباعة</th>
                            <th>إجمالي الإيرادات</th>
                            <th>متوسط السعر</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bestSelling as $index => $product)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">{{ $index + 1 }}</span>
                                </td>
                                <td>{{ $product->inventory->name ?? 'غير محدد' }}</td>
                                <td>{{ number_format($product->total_quantity, 2) }}</td>
                                <td>{{ number_format($product->total_revenue, 2) }}</td>
                                <td>
                                    @if($product->total_quantity > 0)
                                        {{ number_format($product->total_revenue / $product->total_quantity, 2) }}
                                    @else
                                        0.00
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">لا توجد بيانات مبيعات لهذه الفترة</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($bestSelling->count() > 0)
    <!-- Top 5 Products Chart Placeholder -->
    <div class="card mt-4">
        <div class="card-header">
            <h5>المنتجات الأكثر مبيعًا (أعلى 5)</h5>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($bestSelling->take(5) as $index => $product)
                    <div class="col-md-2 mb-3">
                        <div class="text-center">
                            <div class="mb-2">
                                <span class="badge bg-success fs-6">{{ $index + 1 }}</span>
                            </div>
                            <small class="d-block">{{ Str::limit($product->inventory->name ?? 'غير محدد', 20) }}</small>
                            <strong class="d-block">{{ number_format($product->total_quantity, 0) }}</strong>
                            <small class="text-muted">قطعة</small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
