@extends('online-store.layout')

@section('title', 'إتمام الشراء')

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
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-credit-card"></i> إتمام الشراء</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('online-store.checkout.store', $shop->slug) }}" method="POST">
                        @csrf

                        <!-- Customer Information -->
                        <h5 class="mb-3">معلومات العميل</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="customer_name" class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="customer_phone" class="form-label">رقم الهاتف <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="customer_phone" name="customer_phone" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="customer_email" class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control" id="customer_email" name="customer_email">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="customer_address" class="form-label">العنوان <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="customer_address" name="customer_address" rows="2" required></textarea>
                            </div>
                        </div>

                        <!-- Order Items Summary -->
                        <h5 class="mb-3 mt-4">ملخص الطلب</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>المنتج</th>
                                        <th>السعر</th>
                                        <th>الكمية</th>
                                        <th>المجموع</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cart->items as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($item->inventory->image)
                                                        <img src="{{ asset('storage/' . $item->inventory->image) }}" alt="{{ $item->inventory->product_name }}" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                                    @endif
                                                    {{ $item->inventory->product_name }}
                                                </div>
                                            </td>
                                            <td>{{ number_format($item->price, 2) }} {{ $settings['currency'] ?? 'جنية' }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ number_format($item->quantity * $item->price, 2) }} {{ $settings['currency'] ?? 'جنية' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="3" class="text-end">إجمالي المبلغ:</th>
                                        <th>{{ number_format($cart->items->sum(function($item) { return $item->quantity * $item->price; }), 2) }} {{ $settings['currency'] ?? 'جنية' }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Payment Method -->
                        <h5 class="mb-3 mt-4">طريقة الدفع</h5>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="cash" value="cash" checked>
                                <label class="form-check-label" for="cash">
                                    <i class="fas fa-money-bill-wave"></i> الدفع عند الاستلام
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="card" value="card">
                                <label class="form-check-label" for="card">
                                    <i class="fas fa-credit-card"></i> بطاقة ائتمان
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="online" value="online">
                                <label class="form-check-label" for="online">
                                    <i class="fas fa-mobile-alt"></i> الدفع الإلكتروني
                                </label>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-3">
                            <label for="notes" class="form-label">ملاحظات إضافية</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="أي ملاحظات خاصة بالطلب..."></textarea>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('online-store.cart.index', $shop->slug) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-right"></i> العودة للسلة
                            </a>
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-check"></i> تأكيد الطلب
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-fill customer information if user is logged in
    @auth
        document.getElementById('customer_name').value = '{{ auth()->user()->name }}';
        document.getElementById('customer_email').value = '{{ auth()->user()->email }}';
    @endauth

    // Payment method change handler
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const paymentMethod = this.value;
            // Here you can add logic to show/hide payment method specific fields
            console.log('Payment method changed to:', paymentMethod);
        });
    });
});
</script>
@endpush
