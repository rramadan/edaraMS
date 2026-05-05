@extends('layouts.app')

@section('title', 'تقارير المخزون')
@section('header-title', 'تقارير المخزون')
@section('header-subtitle', 'مراقبة حالة المخزون وقيمته')

@section('content')
<div class="container">
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ url()->current() }}" class="row g-3">
                <div class="col-md-4">
                    <label for="category" class="form-label">الفئة</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">جميع الفئات</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="low_stock" class="form-label">المخزون المنخفض</label>
                    <select class="form-select" id="low_stock" name="low_stock">
                        <option value="">الكل</option>
                        <option value="1" {{ request('low_stock') == '1' ? 'selected' : '' }}>نعم (أقل من 10)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary d-block w-100">
                        <i class="fas fa-filter me-2"></i>تطبيق التصفية
                    </button>
                    <a href="{{ url()->current() }}" class="btn btn-secondary d-block mt-2 w-100">إعادة تعيين</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-primary">{{ method_exists($inventories, 'total') ? $inventories->total() : $inventories->count() }}</h5>
                    <p class="card-text">عدد المنتجات</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-success">{{ number_format($totalValue, 2) }}</h5>
                    <p class="card-text">قيمة المخزون (تكلفة)</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-warning">{{ number_format($sellingValue ?? $inventories->sum(fn($i) => $i->quantity * $i->selling_price), 2) }}</h5>
                    <p class="card-text">قيمة المخزون (بيع)</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="card">
        <div class="card-header">
            <h5>تفاصيل المخزون</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width: 60px">#</th>
                            <th>اسم المنتج</th>
                            <th>الفئة</th>
                            <th>الوحدة</th>
                            <th>الكمية</th>
                            <th>سعر الشراء</th>
                            <th>سعر البيع</th>
                            <th>إجمالي الشراء</th>
                            <th>إجمالي البيع</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventories as $item)
                            <tr>
                                <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                <td>{{ $item->name ?? $item->product_name }}</td>
                                <td>{{ $item->category->name ?? (\App\Models\Category::find($item->category_id)?->name ?? 'بدون فئة') }}</td>
                                <td>{{ $item->unit }}</td>
                                <td class="text-end">{{ number_format($item->quantity, 2) }}</td>
                                <td class="text-end">{{ number_format($item->purchase_price, 2) }}</td>
                                <td class="text-end">{{ number_format($item->selling_price, 2) }}</td>
                                <td class="text-end">{{ number_format($item->quantity * $item->purchase_price, 2) }}</td>
                                <td class="text-end">{{ number_format($item->quantity * $item->selling_price, 2) }}</td>
                                <td>
                                    @if($item->quantity <= 0)
                                        <span class="badge bg-danger">نفد المخزون</span>
                                    @elseif($item->quantity <= 10)
                                        <span class="badge bg-warning">مخزون منخفض</span>
                                    @else
                                        <span class="badge bg-success">متوفر</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">لا توجد منتجات</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if(method_exists($inventories, 'links') && $inventories->hasPages())
            <div class="card-footer bg-transparent border-top-0 pb-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <div class="text-muted small order-2 order-md-1">
                        إظهار <b>{{ $inventories->firstItem() }}</b> إلى <b>{{ $inventories->lastItem() }}</b> من أصل <b>{{ $inventories->total() }}</b> سجل
                    </div>
                    <div class="pagination-wrapper order-1 order-md-2">
                        {{ $inventories->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
