@extends('layouts.app')

@section('title', 'تقرير المنتجات حسب التصنيف')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">تقرير المنتجات حسب التصنيف</h3>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form method="GET" action="{{ route('reports.products-by-category') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>اختر التصنيف <span class="text-danger">*</span></label>
                                    <select name="category_id" class="form-control select2" required>
                                        <option value="">-- اختر التصنيف --</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>الفرع</label>
                                    <select name="branch_id" class="form-control">
                                        <option value="">-- كل الفروع --</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                                {{ $branch->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>الحالة</label>
                                    <select name="is_active" class="form-control">
                                        <option value="">-- كل الحالات --</option>
                                        <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>نشط</option>
                                        <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>غير نشط</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>بحث</label>
                                    <input type="text" name="search" class="form-control" placeholder="اسم المنتج أو الكود" value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-search"></i> بحث
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    @if($selectedCategory)
                        <!-- Results Header -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h5>تصنيف: {{ $selectedCategory->name }}</h5>
                                @if($products)
                                    <span class="badge badge-info">عدد المنتجات: {{ $products->total() }}</span>
                                @endif
                            </div>
                            <div class="col-md-6 text-md-right">
                                <!--<a href="{{ route('reports.products-by-category.export-pdf', request()->query()) }}" 
                                   class="btn btn-danger btn-sm" {{ !$products ? 'disabled' : '' }}>
                                    <i class="fas fa-file-pdf"></i> تصدير PDF
                                </a>-->
                                <a href="{{ route('reports.products-by-category.export-excel', request()->query()) }}" 
                                   class="btn btn-success btn-sm" {{ !$products ? 'disabled' : '' }}>
                                    <i class="fas fa-file-excel"></i> تصدير Excel
                                </a>
                            </div>
                        </div>

                        @if($products && $products->count() > 0)
                            <!-- Sorting -->
                            <div class="mb-2">
                                <span>ترتيب حسب: </span>
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'product_name', 'sort_order' => 'asc']) }}" 
                                   class="btn btn-xs {{ request('sort_by') == 'product_name' ? 'btn-primary' : 'btn-default' }}">الاسم</a>
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'selling_price', 'sort_order' => 'asc']) }}" 
                                   class="btn btn-xs {{ request('sort_by') == 'selling_price' ? 'btn-primary' : 'btn-default' }}">السعر</a>
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'created_at', 'sort_order' => 'desc']) }}" 
                                   class="btn btn-xs {{ request('sort_by') == 'created_at' ? 'btn-primary' : 'btn-default' }}">الأحدث</a>
                            </div>

                            <!-- Products Table -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>كود المنتج</th>
                                            <th>اسم المنتج</th>
                                            <th>سعر البيع</th>
                                            <th>الوحدة</th>
                                            <th>الحالة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($products as $product)
                                            <tr>
                                                <td>{{ $product->barcode ?? 'غير محدد' }}</td>
                                                <td>{{ $product->product_name }}</td>
                                                <td>{{ number_format($product->selling_price, 2) }}</td>
                                                <td>{{ $product->unit ?? 'قطعة' }}</td>
                                                <td>
                                                    @if($product->is_active)
                                                        <span class="badge badge-success">نشط</span>
                                                    @else
                                                        <span class="badge badge-secondary">غير نشط</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="mt-3">
                                {{ $products->links() }}
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> لا توجد منتجات في هذا التصنيف
                            </div>
                        @endif
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> يرجى اختيار التصنيف لعرض المنتجات
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
