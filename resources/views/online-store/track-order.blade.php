@extends('online-store.layout')

@section('content')
@php
    $settings = $settings ?? ($shop->online_store_settings ?? []);
    if (is_string($settings)) {
        $settings = json_decode($settings, true) ?? [];
    }
@endphp

{{-- تطبيق الألوان من الإعدادات --}}
@if(isset($settings['primary_color']))
<style>
    .bg-primary{ background-color: {{ $settings['primary_color'] }} !important; }
    .text-primary{ color: {{ $settings['primary_color'] }} !important; }
    .btn-primary { background-color: {{ $settings['primary_color'] }} !important; border-color: {{ $settings['primary_color'] }} !important; }
    .status-step.active { background-color: {{ $settings['primary_color'] }} !important; }
</style>
@endif

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="text-center mb-5 d-print-none">
                <h1 class="display-4 mb-3">
                    <i class="fas fa-search"></i> تتبع الطلب
                </h1>
                <p class="lead text-muted">أدخل رقم الطلب لمعرفة حالته</p>
            </div>

            <!-- Search Form -->
            <div class="card mb-4 d-print-none">
                <div class="card-body">
                    <form method="GET" action="{{ route('online-store.track-order', ['shopSlug' => request()->route('shopSlug')]) }}">
                        <div class="input-group input-group-lg">
                            <input type="text"
                                   name="order_number"
                                   class="form-control"
                                   placeholder="أدخل رقم الطلب (مثال: ORD-ABC12345)"
                                   value="{{ request('order_number') }}"
                                   required>
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i> تتبع
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if(request('order_number'))
                @if($order)
                    <!-- Order Details -->
                    <div class="card" id="printable-order">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-receipt"></i> تفاصيل الطلب #{{ $order->order_number }}
                            </h5>
                            <button onclick="window.print()" class="btn btn-outline-secondary btn-sm d-print-none">
                                <i class="fas fa-print"></i> طباعة
                            </button>
                        </div>
                        <div class="card-body">
                            <!-- Order Status -->
                            <div class="mb-4 d-print-none">
                                <h6>حالة الطلب</h6>
                                <div class="progress mb-3" style="height: 25px;">
                                    @php
                                        $statusProgress = [
                                            'pending' => 20,
                                            'confirmed' => 40,
                                            'preparing' => 60,
                                            'ready' => 80,
                                            'delivered' => 100,
                                            'cancelled' => 0
                                        ];
                                        $progress = $statusProgress[$order->status] ?? 0;
                                        $statusClass = [
                                            'pending' => 'bg-warning',
                                            'confirmed' => 'bg-info',
                                            'preparing' => 'bg-primary',
                                            'ready' => 'bg-success',
                                            'delivered' => 'bg-success',
                                            'cancelled' => 'bg-danger'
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
                                    <div class="progress-bar {{ $statusClass[$order->status] ?? 'bg-secondary' }}"
                                         role="progressbar"
                                         style="width: {{ $progress }}%"
                                         aria-valuenow="{{ $progress }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">
                                        {{ $statusText[$order->status] ?? $order->status }}
                                    </div>
                                </div>

                                <!-- Status Steps -->
                                <div class="row text-center">
                                    <div class="col-2">
                                        <div class="status-step {{ in_array($order->status, ['pending', 'confirmed', 'preparing', 'ready', 'delivered']) ? 'active' : '' }}">
                                            <i class="fas fa-clock"></i>
                                            <small>تم الطلب</small>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="status-step {{ in_array($order->status, ['confirmed', 'preparing', 'ready', 'delivered']) ? 'active' : '' }}">
                                            <i class="fas fa-check"></i>
                                            <small>مؤكد</small>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="status-step {{ in_array($order->status, ['preparing', 'ready', 'delivered']) ? 'active' : '' }}">
                                            <i class="fas fa-cog"></i>
                                            <small>قيد التحضير</small>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="status-step {{ in_array($order->status, ['ready', 'delivered']) ? 'active' : '' }}">
                                            <i class="fas fa-box"></i>
                                            <small>جاهز</small>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="status-step {{ $order->status === 'delivered' ? 'active' : '' }}">
                                            <i class="fas fa-truck"></i>
                                            <small>تم التسليم</small>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="status-step {{ $order->status === 'cancelled' ? 'active cancelled' : '' }}">
                                            <i class="fas fa-times"></i>
                                            <small>ملغي</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="d-print-none">

                            <!-- Order Information -->
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>معلومات الطلب</h6>
                                    <p><strong>رقم الطلب:</strong> {{ $order->order_number }}</p>
                                    <p><strong>تاريخ الطلب:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
                                    <p><strong>طريقة الدفع:</strong>
                                        @if($order->payment_method == 'cash')
                                            نقدي عند الاستلام
                                        @elseif($order->payment_method == 'card')
                                            بطاقة ائتمان
                                        @else
                                            عبر الإنترنت
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6>معلومات العميل</h6>
                                    <p><strong>الاسم:</strong> {{ $order->customer_name }}</p>
                                    <p><strong>الهاتف:</strong> {{ $order->customer_phone }}</p>
                                    <p><strong>العنوان:</strong> {{ $order->customer_address }}</p>
                                    @if($order->customer_email)
                                        <p class="d-print-none"><strong>البريد الإلكتروني:</strong> {{ $order->customer_email }}</p>
                                    @endif
                                </div>
                            </div>

                            <hr>

                            <!-- Order Items -->
                            <h6>المنتجات المطلوبة</h6>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>المنتج</th>
                                            <th>الكمية</th>
                                            <th>السعر</th>
                                            <th>المجموع</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                        <tr>
                                            <td>{{ $item->inventory->product_name ?? $item->product_name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ number_format($item->price, 2) }} {{ $settings['currency'] ?? 'جنية' }}</td>
                                            <td>{{ number_format($item->total, 2) }} {{ $settings['currency'] ?? 'جنية' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-end">المجموع الكلي:</th>
                                            <th>{{ number_format($order->total, 2) }} {{ $settings['currency'] ?? 'جنية' }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            @if($order->notes)
                            <hr>
                            <h6>ملاحظات</h6>
                            <p>{{ $order->notes }}</p>
                            @endif
                        </div>
                    </div>
                @else
                    <!-- Order Not Found -->
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                        <h4>لم يتم العثور على الطلب</h4>
                        <p>يرجى التأكد من صحة رقم الطلب وإعادة المحاولة</p>
                    </div>
                @endif
            @endif

            <!-- Shop Information -->
            <div class="card mt-4 d-print-none">
                <div class="card-body text-center">
                    <h6>{{ $shop->name }}</h6>
                    <p class="text-muted small">{{ $shop->activity_type }}</p>
                    @if($shop->logo)
                        <img src="{{ asset('storage/' . $shop->logo) }}" alt="{{ $shop->name }}" class="img-fluid" style="max-height: 60px;">
                    @endif
                    <div class="mt-3">
                        <a href="{{ route('online-store.home', request()->route('shopSlug')) }}" class="btn btn-primary">
                            <i class="fas fa-shopping-bag"></i> متابعة التسوق
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.status-step {
    padding: 10px;
    border-radius: 50%;
    /*background-color: #e9ecef;*/
    color: #6c757d;
    display: inline-block;
    width: 60px;
    height: 60px;
    line-height: 40px;
    text-align: center;
    margin-bottom: 5px;
}

.status-step.active {
    background-color: #007bff;
    /*color: white;*/
}

.status-step.cancelled {
    background-color: #dc3545;
    /*color: white;*/
}

@media print {
    body * {
        visibility: hidden;
    }
    #printable-order, #printable-order * {
        visibility: visible;
    }
    #printable-order {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .d-print-none {
        display: none !important;
    }
}
</style>
@endsection
