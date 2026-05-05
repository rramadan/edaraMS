<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طباعة طلبات الطاولة {{ $table->table_number }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
            direction: ltr;
        }
        .receipt {
            max-width: 350px;
            margin: 2 auto;
            background: white;
            padding: 5px;
            border: 1px solid #ddd;
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h2 { margin: 0; font-size: 20px; }
        .header p { margin: 5px 0; color: #666; font-size: 12px; }
        .table-info {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 15px;
            border: 1px solid #000;
            padding: 5px;
            background: #eee;
        }
        .order-item {
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        .item-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            font-size: 14px;
        }
        .totals {
            margin-top: 15px;
            border-top: 2px dashed #000;
            padding-top: 10px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-weight: bold;
        }
        @media print {
            body { background: none; padding: 0; }
            .receipt { border: none; width: 100%; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h2>{{ $settings->cafe_name ?? 'الكافيه' }}</h2>
            <p>{{ now()->format('Y-m-d h:i A') }}</p>
        </div>

        <div class="table-info">
            طاولة رقم: {{ $table->table_number }}
        </div>

        @php 
            $grandTotal = 0; 
            $totalSubtotal = 0;
            $totalTax = 0; 
            $totalService = 0;
            $totalDiscount = 0;
        @endphp
        @forelse($orders as $order)
            <div class="order-item">
                <div style="font-weight: bold; font-size: 12px; margin-bottom: 5px;">طلب #{{ $order->order_number }}</div>
                @foreach($order->items as $item)
                <div class="item-row">
                    <span>{{ $item->product->product_name ?? 'منتج' }}</span>
                    <span>  {{ $item->quantity }} x {{ number_format($item->unit_price, 2) }}  </span>
                    <span>{{ number_format($item->total_price, 2) }}</span>
                </div>
                @endforeach
                <div class="item-row" style="border-top: 1px dashed #ccc; margin-top: 2px; padding-top: 2px;">
                    <span style="font-weight: bold;">إجمالي الطلب:</span>
                    <span style="font-weight: bold;">{{ number_format($order->subtotal, 2) }}</span>
                </div>
            </div>
            @php 
                $subtotal = $order->subtotal;
                $autoDiscount = $subtotal * (($settings->auto_discount ?? 0) / 100);
                $tax = $subtotal * (($settings->tax_percentage ?? 0) / 100);
                $service = $subtotal * (($settings->service_charge_percentage ?? 0) / 100);
                $manualDiscount = ($order->discount_amount ?? 0);

                $total = $subtotal + $tax + $service - $autoDiscount - $manualDiscount;
                
                $grandTotal += $total;
                $totalSubtotal += $subtotal;
                $totalTax += $tax;
                $totalService += $service;
                $totalDiscount += $autoDiscount + $manualDiscount;
            @endphp
        @empty
            <p style="text-align: center;">لا توجد طلبات</p>
        @endforelse

        <div class="totals">
            <div class="total-row">
                <span>المجموع:</span>
                <span>{{ number_format($totalSubtotal, 2) }} ج.م</span>
            </div>
            <div class="total-row">
                <span>الضريبة ({{ $settings->tax_percentage ?? 0 }}%):</span>
                <span>{{ number_format($totalTax, 2) }} ج.م</span>
            </div>
            <div class="total-row">
                <span>الخدمة ({{ $settings->service_charge_percentage ?? 0 }}%):</span>
                <span>{{ number_format($totalService, 2) }} ج.م</span>
            </div>
            @if($totalDiscount > 0)
            <div class="total-row">
                <span>الخصم:</span>
                <span>-{{ number_format($totalDiscount, 2) }} ج.م</span>
            </div>
            @endif
            <div class="total-row" style="font-size: 1.2em; border-top: 1px solid #000; padding-top: 5px;">
                <span>الإجمالي:</span>
                <span>{{ number_format($grandTotal, 2) }} ج.م</span>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>