@extends('online-store.layout')

@section('content')
@php
    $settings = $settings ?? ($shop->online_store_settings ?? []);
    if (is_string($settings)) {
        $settings = json_decode($settings, true) ?? [];
    }
@endphp
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="text-center py-5">
                <!-- Success Icon -->
                <div class="mb-4">
                    <i class="fas fa-check-circle fa-5x text-success"></i>
                </div>

                <!-- Success Message -->
                <h1 class="display-4 text-success mb-3">تم تأكيد طلبك بنجاح!</h1>
                <p class="lead text-muted mb-4">
                    شكراً لك على تسوقك من {{ $shop->name }}
                </p>

                <!-- Order Details -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">تفاصيل الطلب</h5>
                        <div class="row text-start">
                            <div class="col-md-6">
                                <p><strong>رقم الطلب:</strong> #{{ $order->id }}</p>
                                <p><strong>تاريخ الطلب:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>طريقة الدفع:</strong>
                                    @if($order->payment_method == 'cash')
                                        الدفع عند الاستلام
                                    @elseif($order->payment_method == 'card')
                                        بطاقة ائتمان
                                    @elseif($order->payment_method == 'online')
                                        الدفع الإلكتروني
                                    @else
                                        {{ $order->payment_method }}
                                    @endif
                                </p>
                                <p><strong>حالة الطلب:</strong>
                                    @php
                                        $statusClass = [
                                            'pending' => 'badge bg-warning',
                                            'confirmed' => 'badge bg-info',
                                            'preparing' => 'badge bg-primary',
                                            'ready' => 'badge bg-success',
                                            'delivered' => 'badge bg-success',
                                            'cancelled' => 'badge bg-danger'
                                        ];
                                        $statusText = [
                                            'pending' => 'في انتظار التأكيد',
                                            'confirmed' => 'مؤكد',
                                            'preparing' => 'قيد التحضير',
                                            'ready' => 'جاهز للاستلام',
                                            'delivered' => 'تم التسليم',
                                            'cancelled' => 'ملغي'
                                        ];
                                    @endphp
                                    <span class="{{ $statusClass[$order->status] ?? 'badge bg-secondary' }}">{{ $statusText[$order->status] ?? $order->status }}</span>
                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="text-start">
                            <h6>المنتجات المطلوبة:</h6>
                            <ul class="list-group list-group-flush">
                                @foreach($order->items as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $item->inventory->product_name ?? $item->product_name }}
                                    <span class="badge bg-primary rounded-pill">{{ $item->quantity }} × {{ number_format($item->price, 2) }} {{ $settings['currency'] ?? 'جنية' }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <hr>
                        <div class="text-end">
                            <h5 class="text-primary">المجموع الكلي: {{ number_format($order->total, 2) }} {{ $settings['currency'] ?? 'جنية' }}</h5>
                        </div>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">معلومات التوصيل</h5>
                        <div class="row text-start">
                            <div class="col-md-6">
                                <p><strong>الاسم:</strong> {{ $order->customer_name }}</p>
                                <p><strong>الهاتف:</strong> {{ $order->customer_phone }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>العنوان:</strong> {{ $order->customer_address }}</p>
                                @if($order->customer_email)
                                    <p><strong>البريد الإلكتروني:</strong> {{ $order->customer_email }}</p>
                                @endif
                            </div>
                        </div>
                        @if($order->notes)
                        <hr>
                        <p><strong>ملاحظات:</strong> {{ $order->notes }}</p>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('online-store.track-order', $shop->slug) }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-search"></i> تتبع الطلب
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('online-store.home', $shop->slug) }}" class="btn btn-primary w-100">
                            <i class="fas fa-shopping-bag"></i> متابعة التسوق
                        </a>
                    </div>
                </div>

                <!-- Shop Information -->
                <div class="mt-5 pt-4 border-top">
                    <h6 class="text-muted">{{ $shop->name }}</h6>
                    <p class="text-muted small">{{ $shop->activity_type }}</p>
                    @if($shop->logo)
                        <img src="{{ asset('storage/' . $shop->logo) }}" alt="{{ $shop->name }}" class="img-fluid" style="max-height: 60px;">
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
