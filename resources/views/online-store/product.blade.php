@extends('online-store.layout')

@section('title', $product->product_name)

@section('content')
@php
    $settings = $settings ?? ($shop->online_store_settings ?? []);
    if (is_string($settings)) {
        $settings = json_decode($settings, true) ?? [];
    }
@endphp
<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('online-store.home', $shop->slug) }}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="{{ route('online-store.category', [$shop->slug, $product->category]) }}">{{ $product->category }}</a></li>
            <li class="breadcrumb-item active">{{ $product->product_name }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Product Image -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->product_name }}" style="max-height: 400px;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 400px;">
                            <i class="fas fa-image fa-4x text-muted"></i>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h1 class="h3 mb-3">{{ $product->product_name }}</h1>

                    @if($product->description)
                        <p class="text-muted mb-3">{{ $product->description }}</p>
                    @endif

                    <div class="row mb-3">
                        <div class="col-sm-6">
                            <strong>الفئة:</strong> {{ $product->category }}
                        </div>
                        <div class="col-sm-6">
                            <strong>الوحدة:</strong> {{ $product->unit }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>السعر:</strong>
                        <span class="h4 text-primary ms-2">{{ number_format($product->selling_price, 2) }} {{ $settings['currency'] ?? 'جنية' }}</span>
                        
                    </div>

                    <div class="mb-3">
                        <strong>المخزون:</strong>
                        @if($product->quantity > $product->low_stock_alert)
                            <span class="badge bg-success">{{ $product->quantity }} {{ $product->unit }}</span>
                        @elseif($product->quantity > 0)
                            <span class="badge bg-warning">{{ $product->quantity }} {{ $product->unit }} (مخزون محدود)</span>
                        @else
                            <span class="badge bg-danger">غير متوفر</span>
                        @endif
                    </div>

                    @if($product->quantity > 0)
                        <!-- Add to Cart Form -->
                        <form class="add-to-cart-form" data-product-id="{{ $product->id }}">
                            <div class="row g-3">
                                <div class="col-auto">
                                    <label for="quantity" class="form-label">الكمية</label>
                                </div>
                                <div class="col-auto">
                                    <div class="input-group">
                                        <button class="btn btn-outline-secondary quantity-btn" type="button" data-action="decrease">-</button>
                                        <input type="number" class="form-control text-center quantity-input" id="quantity" value="1" min="1" max="{{ $product->quantity }}">
                                        <button class="btn btn-outline-secondary quantity-btn" type="button" data-action="increase">+</button>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success btn-lg w-100">
                                        <i class="fas fa-cart-plus"></i> إضافة إلى السلة
                                    </button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                            هذا المنتج غير متوفر حالياً
                        </div>
                    @endif

                    <!-- Additional Information -->
                    <div class="mt-4 pt-3 border-top">
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i>
                            آخر تحديث: {{ $product->updated_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">منتجات مشابهة</h3>
            </div>
            @foreach($relatedProducts as $relatedProduct)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card product-card h-100">
                        @if($relatedProduct->image)
                            <img src="{{ asset('storage/' . $relatedProduct->image) }}" class="card-img-top product-image" alt="{{ $relatedProduct->product_name }}">
                        @else
                            <div class="card-img-top product-image bg-light d-flex align-items-center justify-content-center">
                                <i class="fas fa-image fa-2x text-muted"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">{{ $relatedProduct->product_name }}</h6>
                            <p class="card-text text-muted small">{{ Str::limit($relatedProduct->description, 50) }}</p>

                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="h6 text-primary mb-0">{{ number_format($relatedProduct->selling_price, 2) }} {{ $settings['currency'] ?? 'جنية' }}</span>
                                </div>

                                <div class="d-flex gap-2">
                                    <a href="{{ route('online-store.product', [$shop->slug, $relatedProduct->id]) }}" class="btn btn-outline-primary btn-sm flex-fill">
                                        <i class="fas fa-eye"></i> عرض
                                    </a>
                                    @if($relatedProduct->quantity > 0)
                                        <button class="btn btn-success btn-sm flex-fill add-to-cart"
                                                data-product-id="{{ $relatedProduct->id }}"
                                                data-product-name="{{ $relatedProduct->product_name }}"
                                                data-price="{{ $relatedProduct->selling_price }}"
                                                data-stock="{{ $relatedProduct->quantity }}">
                                            <i class="fas fa-cart-plus"></i> إضافة
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quantity controls
    document.querySelectorAll('.quantity-btn').forEach(button => {
        button.addEventListener('click', function() {
            const action = this.dataset.action;
            const input = document.getElementById('quantity');
            let quantity = parseInt(input.value);
            const max = parseInt(input.max);

            if (action === 'increase' && quantity < max) {
                quantity++;
            } else if (action === 'decrease' && quantity > 1) {
                quantity--;
            }

            input.value = quantity;
        });
    });

    // Add to cart form
    document.querySelector('.add-to-cart-form')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const productId = this.dataset.productId;
        const quantity = document.getElementById('quantity').value;

        fetch(`{{ route("online-store.cart.add", $shop->slug) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                inventory_id: productId,
                quantity: parseInt(quantity)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update cart count
                const cartCount = document.getElementById('cart-count');
                if (cartCount) {
                    cartCount.textContent = data.cart_count;
                }

                // Show success message
                showToast(`تم إضافة ${quantity} من المنتج إلى السلة بنجاح`, 'success');

                // Optional: redirect to cart
                // setTimeout(() => {
                //     window.location.href = '{{ route("online-store.cart.index", $shop->slug) }}';
                // }, 1500);
            } else {
                showToast(data.message || 'حدث خطأ في إضافة المنتج إلى السلة', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('حدث خطأ في إضافة المنتج إلى السلة', 'error');
        });
    });

    // Add to cart for related products
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const productName = this.dataset.productName;
            const price = this.dataset.price;
            const stock = parseInt(this.dataset.stock);

            if (stock <= 0) {
                alert('هذا المنتج غير متوفر حالياً');
                return;
            }

            fetch(`{{ route("online-store.cart.add", $shop->slug) }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    inventory_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const cartCount = document.getElementById('cart-count');
                    if (cartCount) {
                        cartCount.textContent = data.cart_count;
                    }
                    showToast('تم إضافة المنتج إلى السلة بنجاح', 'success');
                } else {
                    showToast('حدث خطأ في إضافة المنتج إلى السلة', 'error');
                }
            });
        });
    });

    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
        toast.style.cssText = 'top: 20px; left: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            ${message}
            <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
        `;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.remove();
        }, 3000);
    }
});
</script>
@endpush
