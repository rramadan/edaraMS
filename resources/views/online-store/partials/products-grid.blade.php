@forelse($products as $product)
    <div class="product-card">
        <!-- Image -->
        <div class="product-image-wrapper">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}" class="product-image">
            @else
                <div style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; background: #f5f5f5;">
                    <i class="fas fa-image" style="font-size: 2rem; opacity: 0.3;"></i>
                </div>
            @endif

            <!-- Badge -->
            @if($product->quantity > 0)
                <div class="product-badge">
                    <i class="fas fa-check-circle"></i> متوفر
                </div>
            @else
                <div class="product-badge out-of-stock">
                    <i class="fas fa-times-circle"></i> غير متوفر
                </div>
            @endif
        </div>

        <!-- Body -->
        <div class="product-body">
            <h4 class="product-name">{{ $product->product_name }}</h4>

            <!-- Price -->
            <div class="product-price">
                {{ number_format($product->selling_price, 2) }}
                <span style="font-size: 0.6em; color: #999;">
                    {{ $settings['currency'] ?? 'ج.م' }}
                </span>
            </div>

            <!-- Actions -->
            <div class="product-actions">
                <a href="{{ route('online-store.product', [$shop->slug, $product->id]) }}" class="details-btn">
                    <i class="fas fa-eye"></i>
                </a>
                
                @if($product->quantity > 0)
                    <form action="{{ route('online-store.cart.add', $shop->slug) }}" method="POST" style="flex: 1;">
                        @csrf
                        <input type="hidden" name="inventory_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="add-to-cart-btn">
                            <i class="fas fa-cart-plus"></i> إضافة
                        </button>
                    </form>
                @else
                    <button class="add-to-cart-btn" disabled>
                        <i class="fas fa-ban"></i> نفذت الكمية
                    </button>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="empty-state" style="grid-column: 1 / -1;">
        <div class="empty-state-icon">
            <i class="fas fa-inbox"></i>
        </div>
        <h4 class="empty-state-title">لا توجد منتجات في هذه الفئة</h4>
        <p class="empty-state-text">يرجى اختيار فئة أخرى أو العودة لاحقاً</p>
    </div>
@endforelse
