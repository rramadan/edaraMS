@extends('online-store.layout')

@section('content')
@php
    $settings = $settings ?? ($shop->online_store_settings ?? []);
    if (is_string($settings)) {
        $settings = json_decode($settings, true) ?? [];
    }
    $total = $cartItems->sum('total');
    $minimumOrderAmount = floatval($settings['minimum_order_amount'] ?? 0);
    $isMinimumMet = $total >= $minimumOrderAmount;
@endphp

{{-- تطبيق الألوان من الإعدادات --}}
@if(isset($settings['primary_color']))
<style>
    .bg-primary{ background-color: {{ $settings['primary_color'] }} !important; }
    .text-primary{ color: {{ $settings['primary_color'] }} !important; }
    .btn-primary { background-color: {{ $settings['primary_color'] }} !important; border-color: {{ $settings['primary_color'] }} !important; }
    .btn-outline-primary{ color: {{ $settings['primary_color'] }} !important; border-color: {{ $settings['primary_color'] }} !important; }
    .btn-outline-primary:hover{ background-color: {{ $settings['primary_color'] }} !important; color: #fff !important; }
    .btn-primary.disabled, .btn-primary:disabled { background-color: {{ $settings['primary_color'] }} !important; border-color: {{ $settings['primary_color'] }} !important; }
</style>
@endif

<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="fas fa-shopping-cart"></i> سلة المشتريات
            </h1>

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if($cartItems->count() > 0)
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">المنتجات في السلة ({{ $cartItems->count() }})</h5>
                        </div>
                        <div class="card-body">
                            @foreach($cartItems as $item)
                            <div class="row mb-3 pb-3 border-bottom">
                                <div class="col-md-2">
                                    @if($item->inventory->image)
                                        <img src="{{ asset('storage/' . $item->inventory->image) }}" class="img-fluid rounded" alt="{{ $item->inventory->product_name }}">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 60px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <h6 class="mb-1">{{ $item->inventory->product_name }}</h6>
                                    <p class="text-muted small mb-0">{{ $item->inventory->category }}</p>
                                </div>
                                <div class="col-md-2">
                                    <span class="fw-bold">{{ number_format($item->price, 2) }} {{ $settings['currency'] ?? 'جنية' }}</span>
                                </div>
                                <div class="col-md-2">
                                    <form action="{{ route('online-store.cart.add', $shop->slug) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="inventory_id" value="{{ $item->inventory_id }}">
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->inventory->quantity }}" class="form-control" onchange="this.form.submit()">
                                            <span class="input-group-text">{{ $item->inventory->unit ?? 'قطعة' }}</span>
                                        </div>
                                    </form>
                                </div>
                                <div class="col-md-1">
                                    <span class="fw-bold">{{ number_format($item->total, 2) }} {{ $settings['currency'] ?? 'جنية' }}</span>
                                </div>
                                <div class="col-md-1">
                                    <form action="{{ route('online-store.cart.remove', [$shop->slug, $item->id]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endforeach

                            <div class="d-flex justify-content-between">
                                <form action="{{ route('online-store.cart.clear', $shop->slug) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('هل أنت متأكد من إفراغ السلة؟')">
                                        <i class="fas fa-trash"></i> إفراغ السلة
                                    </button>
                                </form>
                                <a href="{{ route('online-store.home', $shop->slug) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left"></i> متابعة التسوق
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">ملخص الطلب</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>عدد المنتجات:</span>
                                <span>{{ $cartItems->sum('quantity') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>إجمالي المبلغ:</span>
                                <span class="fw-bold">{{ number_format($total, 2) }} {{ $settings['currency'] ?? 'جنية' }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="h5">المجموع الكلي:</span>
                                <span class="h5 text-primary">{{ number_format($total, 2) }} {{ $settings['currency'] ?? 'جنية' }}</span>
                            </div>

                            @if (!$isMinimumMet && $minimumOrderAmount > 0)
                                <div class="alert alert-warning small p-2 text-center">
                                    الحد الأدنى للطلب هو <b>{{ number_format($minimumOrderAmount, 2) }} {{ $settings['currency'] ?? 'جنية' }}</b>.
                                </div>
                            @endif

                            <a href="{{ route('online-store.checkout', $shop->slug) }}"
                               class="btn btn-primary w-100 {{ !$isMinimumMet && $minimumOrderAmount > 0 ? 'disabled' : '' }}"
                               @if(!$isMinimumMet && $minimumOrderAmount > 0) aria-disabled="true" @endif>
                                <i class="fas fa-credit-card"></i> متابعة الدفع
                            </a>
                        </div>
                    </div>

                    <!-- Shop Info -->
                    <div class="card mt-3">
                        <div class="card-body text-center">
                            <h6>{{ $shop->name }}</h6>
                            <p class="text-muted small">{{ $shop->activity_type }}</p>
                            @if($shop->logo)
                                <img src="{{ asset('storage/' . $shop->logo) }}" alt="{{ $shop->name }}" class="img-fluid" style="max-height: 60px;">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @else
            <!-- Empty Cart -->
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
                <h3>سلة المشتريات فارغة</h3>
                <p class="text-muted mb-4">لم تقم بإضافة أي منتجات للسلة بعد</p>
                <a href="{{ route('online-store.home', $shop->slug) }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag"></i> ابدأ التسوق الآن
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
