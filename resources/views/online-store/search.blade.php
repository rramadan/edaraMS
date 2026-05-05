@extends('online-store.layout')

@section('title', 'البحث عن: ' . request('q') . ' - المتجر الإلكتروني')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">نتائج البحث عن: "{{ request('q') }}"</h1>
                <span class="badge bg-primary fs-6">{{ $products->total() }} نتيجة</span>
            </div>
        </div>
    </div>

    @if($products->count() > 0)
        <div class="row">
            @foreach($products as $product)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card product-card h-100">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top product-image" alt="{{ $product->product_name }}">
                        @else
                            <div class="card-img-top product-image bg-light d-flex align-items-center justify-content-center">
                                <i class="fas fa-image fa-2x text-muted"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">{{ $product->product_name }}</h6>
                            <p class="card-text text-muted small">{{ Str::limit($product->description, 50) }}</p>
                            <small class="text-muted mb-2"><i class="fas fa-tag"></i> {{ $product->category }}</small>

                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="h6 text-primary mb-0">{{ number_format($product->selling_price, 2) }} ريال</span>
                                    @if($product->quantity <= $product->low_stock_alert && $product->quantity > 0)
                                        <small class="text-warning">مخزون محدود</small>
                                    @elseif($product->quantity == 0)
                                        <small class="text-danger">غير متوفر</small>
                                    @endif
                                </div>

                                <div class="d-flex gap-2">
                                    <a href="{{ route('online-store.product', [$shop->slug, $product->id]) }}" class="btn btn-outline-primary btn-sm flex-fill">
                                        <i class="fas fa-eye"></i> عرض
                                    </a>
                                    @if($product->quantity > 0)
                                        <button class="btn btn-success btn-sm flex-fill add-to-cart"
                                                data-product-id="{{ $product->id }}"
                                                data-product-name="{{ $product->product_name }}"
                                                data-price="{{ $product->selling_price }}"
                                                data-stock="{{ $product->quantity }}">
                                            <i class="fas fa-cart-plus"></i> إضافة
                                        </button>
                                    @else
                                        <button class="btn btn-secondary btn-sm flex-fill" disabled>
                                            <i class="fas fa-times"></i> غير متوفر
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @endif
    @else
        <div class="text-center py-5">
            <i class="fas fa-search fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">لا توجد نتائج للبحث</h4>
            <p class="text-muted">لم نتمكن من العثور على أي منتجات تطابق "{{ request('q') }}"</p>
            <div class="mt-4">
                <a href="{{ route('online-store.home', $shop->slug) }}" class="btn btn-primary me-2">
                    <i class="fas fa-store"></i> تصفح جميع المنتجات
                </a>
                <button class="btn btn-outline-secondary" onclick="history.back()">
                    <i class="fas fa-arrow-right"></i> العودة
                </button>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add to cart functionality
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
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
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
                    showToast(`تم إضافة ${productName} إلى السلة بنجاح`, 'success');
                } else {
                    showToast(data.message || 'حدث خطأ في إضافة المنتج إلى السلة', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('حدث خطأ في إضافة المنتج إلى السلة', 'error');
            });
        });
    });

    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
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
@endsection
