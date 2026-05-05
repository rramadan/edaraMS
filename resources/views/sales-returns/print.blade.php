<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طباعة فاتورة مرتجع</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .print-container {
            background-color: white;
            padding: 30px;
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #ff9800;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #ff9800;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }
        .info-box {
            flex: 1;
        }
        .info-box strong {
            display: block;
            color: #ff9800;
          font-size: 12px;
            margin-bottom: 5px;
        }
        .info-box span {
            display: block;
            font-size: 14px;
            color: #333;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .table th {
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            padding: 12px;
            text-align: right;
            font-weight: bold;
            color: #333;
        }
        .table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: right;
        }
        .table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total-row {
            background-color: #f5f5f5;
            font-weight: bold;
            font-size: 16px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }
        .reason-section {
            background-color: #f0f8ff;
            padding: 15px;
            border-right: 4px solid #ff9800;
            margin: 20px 0;
            border-radius: 3px;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            color: white;
            margin: 2px;
        }
        .badge-orange {
            background-color: #ff9800;
        }
        .badge-green {
            background-color: #28a745;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }
        @media print {
            body {
                background-color: white;
            }
            .print-container {
                box-shadow: none;
                border: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="print-container">
        <!-- Header -->
        <div class="header">
            <h1>🔄 فاتورة مرتجع</h1>
            <p>رقم المرتجع: <strong>{{ $salesReturn->return_number }}</strong></p>
            <p>التاريخ: {{ $salesReturn->created_at->format('Y-m-d H:i') }}</p>
        </div>

        <!-- Info Section -->
        <div class="info-section">
            <div class="info-box">
                <strong>رقم الفاتورة الأصلية</strong>
                <span>{{ $salesReturn->originalInvoice->invoice_number }}</span>
            </div>
            <div class="info-box">
                <strong>العميل</strong>
                <span>{{ $salesReturn->customer ? $salesReturn->customer->name : 'بدون عميل' }}</span>
            </div>
            <div class="info-box">
                <strong>الفرع</strong>
                <span>{{ $salesReturn->branch->name }}</span>
            </div>
            <div class="info-box">
                <strong>الموظف</strong>
                <span>{{ $salesReturn->employee->user->name }}</span>
            </div>
        </div>

        <!-- Status Badges -->
        <div style="margin: 15px 0;">
            <span class="badge badge-orange">{{ $salesReturn->return_type === 'full' ? 'مرتجع كامل' : 'مرتجع جزئي' }}</span>
            <span class="badge badge-green">{{ $salesReturn->refund_method === 'cash' ? 'نقدي' : ($salesReturn->refund_method === 'credit' ? 'رصيد دائن' : 'استبدال') }}</span>
        </div>

        <!-- Reason -->
        @if($salesReturn->reason)
            <div class="reason-section">
                <strong>سبب المرتجع:</strong><br>
                {{ $salesReturn->reason }}
            </div>
        @endif

        <!-- Items Table -->
        <table class="table">
            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>الكمية</th>
                    <th>السعر</th>
                    <th>الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                @foreach($salesReturn->items as $item)
                    <tr>
                        <td>{{ $item->product->product_name }}</td>
                        <td style="text-align: center;">{{ $item->quantity }}</td>
                        <td style="text-align: center;">{{ number_format($item->price, 2) }} ج.م</td>
                        <td style="text-align: center;">{{ number_format($item->subtotal, 2) }} ج.م</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="3" style="text-align: left;">إجمالي المرتجع</td>
                    <td style="text-align: center; color: #dc3545;">{{ number_format($salesReturn->total_return_amount, 2) }} ج.م</td>
                </tr>
            </tbody>
        </table>

        <!-- Footer -->
        <div class="footer">
            <p>تم الطباعة بتاريخ: {{ now()->format('Y-m-d H:i') }}</p>
            <p>تم الإنشاء من قبل: {{ $salesReturn->creator->name }}</p>
            <p style="margin-top: 20px; border-top: 1px solid #ddd; padding-top: 10px;">
                شكراً لك على استخدامك نظام إدارة المرتجعات
            </p>
        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
            window.print();
        });
    </script>
</body>
</html>
