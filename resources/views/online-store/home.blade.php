@extends('online-store.layout')

@section('content')
@php
    $settings = $settings ?? ($shop->online_store_settings ?? []);
    if (is_string($settings)) {
        $settings = json_decode($settings, true) ?? [];
    }
@endphp

<div class="container">
    <!-- Flash Messages -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="bg-primary text-white rounded p-5 text-center">
                <h1 class="display-4 mb-3">مرحباً بك في {{ $shop->name }}</h1>
                <p class="lead mb-4">{{ $settings['store_description'] ?? $shop->activity_type }}</p>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="#products" class="btn btn-light btn-lg">تصفح المنتجات</a>
                    <a href="{{ route('online-store.categories', $shop->slug) }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-th-large"></i> جميع الفئات
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($categories->count() > 0)
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="mb-4">الفئات</h2>
            <div class="row">
                @foreach($categories as $category)
                <div class="col-md-3 col-sm-6 mb-3">
                    <a href="#" class="text-decoration-none category-link" data-category-id="{{ $category->id }}">
                        <div class="card h-100 text-center">
                            <div class="card-body">
                                <i class="fas fa-tag fa-2x text-primary mb-3"></i>
                                <h5 class="card-title">{{ $category->name }}</h5>
                                @if(!empty($category->description))
                                    <p class="text-muted small">{{ Str::limit($category->description, 70) }}</p>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Featured Products Section -->
    <div id="products" class="row">
        <div class="col-12">
            <h2 class="mb-4">المنتجات المميزة</h2>
            @if($featuredProducts->count() > 0)
            <div class="row">
                @foreach($featuredProducts as $product)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card product-card h-100">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->product_name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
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
                                        <span class="badge bg-success">متوفر</span>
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
            @else
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <h4>لا توجد منتجات متاحة حالياً</h4>
                <p class="text-muted">يرجى العودة لاحقاً لتصفح المنتجات الجديدة</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Categories Section at Bottom -->
    @if($categories->count() > 0)
    <!--<div class="row mb-5">
        <div class="col-12">
            <h2 class="mb-4">الفئات</h2>
            <div class="row">
                @foreach($categories as $category)
                <div class="col-md-3 col-sm-6 mb-3">
                    <a href="#" class="text-decoration-none category-link" data-category="{{ $category->name }}">
                        <div class="card h-100 text-center">
                            <div class="card-body">
                                <i class="fas fa-tag fa-2x text-primary mb-3"></i>
                                <h5 class="card-title">{{ $category->name }}</h5>
                                @if(!empty($category->description))
                                    <p class="text-muted small">{{ Str::limit($category->description, 70) }}</p>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>-->
    @endif

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const categoryLinks = document.querySelectorAll('.category-link');
        categoryLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const categoryId = this.dataset.categoryId;
                const shopSlug = '{{ $shop->slug }}';
                const container = document.getElementById('products');

                // show loading
                container.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">تحميل...</span></div></div>';

                fetch(`{{ url('/') }}/store/${shopSlug}/categories/${categoryId}/products`)
                    .then(resp => {
                        if (!resp.ok) throw new Error('Network response was not ok');
                        return resp.text();
                    })
                    .then(html => {
                        container.innerHTML = html;
                        // scroll to products
                        container.scrollIntoView({ behavior: 'smooth' });
                    })
                    .catch(err => {
                        console.error(err);
                        container.innerHTML = '<div class="alert alert-danger">حدث خطأ أثناء تحميل المنتجات</div>';
                    });
            });
        });
    });
    </script>
</div>
@endsection
