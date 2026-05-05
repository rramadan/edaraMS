@extends('online-store.layout')

@section('title', $category . ' - ' . $shop->name)

@section('content')
@php
    $settings = $settings ?? ($shop->online_store_settings ?? []);
@endphp

<div class="container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="py-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('online-store.home', $shop->slug) }}">الرئيسية</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $category }}</li>
        </ol>
    </nav>

    <!-- Category Header -->
    <div class="row mb-5">
        <div class="col-12">
            <h1 class="display-5 fw-bold">{{ $category }}</h1>
            <p class="lead text-muted">عرض جميع المنتجات في فئة {{ $category }} ({{ $products->total() }} منتج)</p>
        </div>
    </div>

    <!-- Sorting -->
    @if($products->count() > 0)
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="d-flex gap-2">
                <span class="align-self-center">ترتيب حسب:</span>
                <a href="?sort=latest" class="btn btn-outline-primary {{ $sortBy == 'latest' ? 'active' : '' }}">الأحدث</a>
                <a href="?sort=price_asc" class="btn btn-outline-primary {{ $sortBy == 'price_asc' ? 'active' : '' }}">السعر: تصاعدي</a>
                <a href="?sort=price_desc" class="btn btn-outline-primary {{ $sortBy == 'price_desc' ? 'active' : '' }}">السعر: تنازلي</a>
            </div>
        </div>
        <div class="col-md-6 text-end">
            <span class="text-muted">عرض {{ $products->count() }} من {{ $products->total() }} نتيجة</span>
        </div>
    </div>
    @endif

    <!-- Products Grid -->
    @if($products->count() > 0)
    <div class="row" id="products">
        @foreach($products as $product)
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card product-card h-100">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top product-image" alt="{{ $product->product_name }}">
                @else
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center product-image">
                        <i class="fas fa-image fa-3x text-muted"></i>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $product->product_name }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($product->description, 100) }}</p>
                    <div class="mt-auto">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="h5 text-primary mb-0">
                                {{ number_format($product->selling_price, 2) }} {{ $settings['currency'] ?? 'جنية' }}
                                @if(!empty($settings['display_price_with_tax']))
                                    <small class="text-muted" style="font-size: 0.7em;">(شامل الضريبة)</small>
                                @endif
                            </span>
                            @if($product->quantity > 0)
                                <span class="badge bg-success">متوفر ({{ $product->quantity }})</span>
                            @elseif(!empty($settings['allow_backorders']))
                                <span class="badge bg-warning text-dark">طلب مسبق</span>
                            @else
                                <span class="badge bg-danger">غير متوفر</span>
                            @endif
                        </div>
                        <div class="d-grid gap-2">
                            <a href="{{ route('online-store.product', [$shop->slug, $product->id]) }}" class="btn btn-outline-primary">عرض التفاصيل</a>
                            @if($product->quantity > 0 || !empty($settings['allow_backorders']))
                            <form action="{{ route('online-store.cart.add', $shop->slug) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="inventory_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-cart-plus"></i> إضافة للسلة
                                </button>
                            </form>
                            @else
                                <button class="btn btn-secondary w-100" disabled>نفذت الكمية</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="row mt-4">
        <div class="col-12">
            {{ $products->appends(request()->query())->links() }}
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-search fa-4x text-muted mb-4"></i>
        <h3>لا توجد منتجات في هذه الفئة</h3>
        <p class="text-muted">يرجى العودة للصفحة الرئيسية لتصفح المنتجات المتاحة</p>
        <a href="{{ route('online-store.home', $shop->slug) }}" class="btn btn-primary">
            <i class="fas fa-home"></i> العودة للرئيسية
        </a>
    </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add loading state to pagination links
    const paginationLinks = document.querySelectorAll('.pagination a');
    paginationLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const container = document.getElementById('products');
            container.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div></div>';
        });
    });
});
</script>
@endpush
@endsection
