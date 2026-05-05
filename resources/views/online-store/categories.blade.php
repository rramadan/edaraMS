@extends('online-store.layout')

@section('content')
@php
    $settings = $settings ?? ($shop->online_store_settings ?? []);
    if (is_string($settings)) {
        $settings = json_decode($settings, true) ?? [];
    }
@endphp

<style>
    :root {
        --primary-color: {{ $settings['primary_color'] ?? '#007bff' }};
        --hover-shadow: 0 10px 40px {{ ($settings['primary_color'] ?? '#007bff') . '33' }};
        --border-radius: 15px;
    }

    /* Hero Section */
    .categories-hero {
        background: linear-gradient(135deg, var(--primary-color) 0%, #6b5cf9 100%);
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
        border-radius: var(--border-radius);
        margin-bottom: 3rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    .categories-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.5;
    }

    .categories-hero-content {
        position: relative;
        z-index: 1;
    }

    .categories-hero h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    .categories-hero p {
        font-size: 1.25rem;
        opacity: 0.95;
        margin: 0;
    }

    /* Categories Grid */
    .categories-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    /* Category Card */
    .category-card {
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
        border: 2px solid transparent;
    }

    .category-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: var(--hover-shadow);
        border-color: var(--primary-color);
    }

    .category-card:active {
        transform: translateY(-5px) scale(1.01);
    }

    /* Category Image */
    .category-image-wrapper {
        position: relative;
        overflow: hidden;
        height: 200px;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .category-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .category-card:hover .category-image {
        transform: scale(1.1) rotate(1deg);
    }

    .category-placeholder {
        font-size: 4rem;
        opacity: 0.3;
    }

    /* Category Badge */
    .category-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
    }

    /* Category Content */
    .category-content {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .category-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 0.5rem;
        word-break: break-word;
    }

    .category-description {
        color: #666;
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 1rem;
        flex-grow: 1;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Category Stats */
    .category-stats {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #eee;
    }

    .stat-item {
        flex: 1;
        text-align: center;
    }

    .stat-number {
        display: block;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-color);
    }

    .stat-label {
        display: block;
        font-size: 0.75rem;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Category Button */
    .category-btn {
        width: 100%;
        padding: 0.75rem 1rem;
        background: linear-gradient(135deg, var(--primary-color) 0%, #6b5cf9 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        text-decoration: none;
        font-size: 0.95rem;
    }

    .category-btn:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(107, 92, 249, 0.3);
        color: white;
        text-decoration: none;
    }

    .category-btn i {
        font-size: 1rem;
        transition: transform 0.3s ease;
    }

    .category-btn:hover i {
        transform: translateX(3px);
    }

    /* Products Section */
    .products-section {
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 2px solid #eee;
    }

    .section-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 2rem;
        color: #1a1a1a;
    }

    .section-subtitle {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    /* Products Container */
    .products-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    /* Product Card */
    .product-card {
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-direction: column;
        height: 100%;
        border: 1px solid #eee;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        border-color: var(--primary-color);
    }

    .product-image-wrapper {
        position: relative;
        overflow: hidden;
        height: 180px;
        background: #f5f5f5;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.12);
    }

    .product-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: var(--primary-color);
        color: white;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .product-badge.out-of-stock {
        background: #dc3545;
    }

    .product-body {
        padding: 1rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .product-name {
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 0.95rem;
    }

    .product-price {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .product-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: auto;
    }

    .product-actions form,
    .product-actions a {
        flex: 1;
    }

    .add-to-cart-btn {
        width: 100%;
        padding: 0.6rem;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.85rem;
    }

    .add-to-cart-btn:hover {
        background: #0056b3;
        transform: translateY(-2px);
    }

    .add-to-cart-btn:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    .details-btn {
        flex: 1;
        padding: 0.6rem;
        background: white;
        color: var(--primary-color);
        border: 2px solid var(--primary-color);
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
    }

    .details-btn:hover {
        background: var(--primary-color);
        color: white;
    }

    /* Loading State */
    .loading {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem;
        gap: 1rem;
    }

    .spinner {
        border: 4px solid #f3f3f3;
        border-top: 4px solid var(--primary-color);
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem;
        background: #f9f9f9;
        border-radius: var(--border-radius);
    }

    .empty-state-icon {
        font-size: 3rem;
        opacity: 0.3;
        margin-bottom: 1rem;
    }

    .empty-state-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #666;
        margin-bottom: 0.5rem;
    }

    .empty-state-text {
        color: #999;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .categories-hero h1 {
            font-size: 2rem;
        }

        .categories-container {
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1rem;
        }

        .products-container {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
        }

        .category-image-wrapper {
            height: 150px;
        }

        .product-image-wrapper {
            height: 140px;
        }
    }

    @media (max-width: 480px) {
        .categories-container {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 0.75rem;
        }

        .products-container {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }

        .category-content {
            padding: 1rem;
        }

        .product-body {
            padding: 0.75rem;
        }

        .section-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="container">
    <!-- Hero Section -->
    <div class="categories-hero">
        <div class="categories-hero-content">
            <h1>
                <i class="fas fa-th-large" style="margin-left: 0.5rem;"></i>
                جميع التصنيفات
            </h1>
            <p>استكشف مجموعتنا الواسعة من الفئات والمنتجات</p>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Categories -->
    @if($categories->count() > 0)
        <h2 class="section-title">الفئات الرئيسية</h2>
        <div class="categories-container">
            @foreach($categories as $category)
            <div class="category-card" data-category-id="{{ $category->id }}">
                <!-- Image -->
                <div class="category-image-wrapper">
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="category-image">
                    @else
                        <div class="category-placeholder">
                            <i class="fas fa-tag"></i>
                        </div>
                    @endif
                    <span class="category-badge">
                        <i class="fas fa-boxes"></i> {{ $category->inventories()->where('is_active', true)->where('is_online', true)->count() }} منتج
                    </span>
                </div>

                <!-- Content -->
                <div class="category-content">
                    <h3 class="category-name">{{ $category->name }}</h3>
                    @if($category->description)
                        <p class="category-description">{{ $category->description }}</p>
                    @endif

                    <!-- Stats -->
                    <div class="category-stats">
                        <div class="stat-item">
                            <span class="stat-number">{{ $category->inventories()->where('is_active', true)->where('is_online', true)->where('quantity', '>', 0)->count() }}</span>
                            <span class="stat-label">متاح</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{ $category->inventories()->where('is_active', true)->where('is_online', true)->count() }}</span>
                            <span class="stat-label">الإجمالي</span>
                        </div>
                    </div>
                </div>

                <!-- Button -->
                <a href="javascript:void(0)" class="category-btn load-category" data-category-id="{{ $category->id }}">
                    <span>عرض المنتجات</span>
                    <i class="fas fa-arrow-left"></i>
                </a>
            </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-inbox"></i>
            </div>
            <h4 class="empty-state-title">لا توجد فئات متاحة</h4>
            <p class="empty-state-text">يرجى العودة لاحقاً لاستكشاف التصنيفات الجديدة</p>
        </div>
    @endif

    <!-- Products Section -->
    <div class="products-section" id="products-section" style="display: none;">
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
            <h2 class="section-title" id="products-title" style="margin: 0;">المنتجات</h2>
            <button class="btn btn-sm btn-outline-secondary" id="back-to-categories" style="padding: 0.5rem 1rem;">
                <i class="fas fa-arrow-right"></i> العودة للفئات
            </button>
        </div>
        <div class="products-container" id="products-container">
            <!-- Products will be loaded here -->
        </div>
    </div>
    
    <!-- Meta tags for JavaScript data -->
    <meta id="app-base-url" content="{{ url('/') }}">
    <meta id="store-slug" content="{{ $shop->slug }}">
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get values from meta tags or window location
    const shopSlug = document.getElementById('store-slug').content || '{{ $shop->slug }}';
    const baseUrl = document.getElementById('app-base-url').content || window.location.origin;
    
    const productsSection = document.getElementById('products-section');
    const productsContainer = document.getElementById('products-container');
    const productsTitle = document.getElementById('products-title');
    const backBtn = document.getElementById('back-to-categories');
    const categoryLinks = document.querySelectorAll('.load-category');

    console.log('🔍 Debug Info:');
    console.log('Shop Slug:', shopSlug);
    console.log('Base URL:', baseUrl);
    console.log('Category Links Found:', categoryLinks.length);

    // Handle initial category from URL (e.g., from Navbar dropdown)
    const urlParams = new URLSearchParams(window.location.search);
    const initialCategoryId = urlParams.get('category');
    if (initialCategoryId) {
        const initialLink = document.querySelector(`.load-category[data-category-id="${initialCategoryId}"]`);
        if (initialLink) {
            const categoryCard = initialLink.closest('.category-card');
            const categoryName = categoryCard.querySelector('.category-name').textContent;
            loadCategoryProducts(initialCategoryId, categoryName);
        }
    }

    // Load category products
    categoryLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const categoryId = this.dataset.categoryId;
            const categoryCard = this.closest('.category-card');
            const categoryName = categoryCard.querySelector('.category-name').textContent;

            console.log('✅ Loading category:', { categoryId, categoryName });
            loadCategoryProducts(categoryId, categoryName);
        });
    });

    // Back button
    backBtn.addEventListener('click', function() {
        productsSection.style.display = 'none';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    function loadCategoryProducts(categoryId, categoryName) {
        productsContainer.innerHTML = '<div class="loading"><div class="spinner"></div><span>جاري تحميل المنتجات...</span></div>';
        productsSection.style.display = 'block';
        productsTitle.textContent = categoryName;

        // Build the URL correctly
        const url = `${baseUrl}/store/${shopSlug}/categories/${categoryId}/products`;
        console.log('📡 Fetching URL:', url);

        fetch(url)
            .then(response => {
                console.log('📊 Response Status:', response.status);
                console.log('📊 Response Headers:', {
                    'Content-Type': response.headers.get('Content-Type'),
                    'Content-Length': response.headers.get('Content-Length')
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status} - ${response.statusText}`);
                }
                return response.text();
            })
            .then(html => {
                console.log('✅ Response received. HTML length:', html.length);
                
                if (!html || html.trim().length === 0) {
                    throw new Error('Response is empty');
                }
                
                productsContainer.innerHTML = html;
                // Smooth scroll to products
                productsSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                console.log('✅ Products loaded successfully');
            })
            .catch(err => {
                console.error('❌ Fetch Error:', err);
                const errorMsg = err.message || 'Unknown error';
                productsContainer.innerHTML = `
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <div class="empty-state-icon">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <h4 class="empty-state-title">حدث خطأ</h4>
                        <p class="empty-state-text">
                            عذراً، حدث خطأ أثناء تحميل المنتجات:<br>
                            <small style="color: #999;">${errorMsg}</small>
                        </p>
                    </div>
                `;
            });
    }
});
</script>
@endsection
