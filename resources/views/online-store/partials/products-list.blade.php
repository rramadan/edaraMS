<div class="row">
    @forelse($products as $product)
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
                        </span>
                        @if($product->quantity > 0)
                            <span class="badge bg-success">متوفر ({{ $product->quantity }})</span>
                        @else
                            <span class="badge bg-danger">غير متوفر</span>
                        @endif
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('online-store.product', [$shop->slug, $product->id]) }}" class="btn btn-outline-primary btn-sm">التفاصيل</a>
                        @if($product->quantity > 0)
                        <form action="{{ route('online-store.cart.add', $shop->slug) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="inventory_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-cart-plus"></i> إضافة
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-4x text-muted mb-4"></i>
            <h4>لا توجد منتجات في هذه الفئة</h4>
            <p class="text-muted">تعذر العثور على منتجات في فئة <strong>{{ request()->segment(3) }}</strong></p>
            <a href="{{ route('online-store.home', $shop->slug) }}" class="btn btn-primary">
                <i class="fas fa-home"></i> عرض المنتجات المميزة
            </a>
        </div>
    </div>
    @endforelse
</div>
