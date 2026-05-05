<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة مرتجع</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: white;
            padding: 30px;
            border: 1px solid #ddd;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #ff9800;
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
            font-size: 14px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }
        .info-box {
            background-color: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            border-right: 4px solid #ff9800;
            border-radius: 3px;
        }
        .info-box label {
            font-weight: bold;
            color: #ff9800;
            font-size: 12px;
            display: block;
            margin-bottom: 5px;
        }
        .info-box span {
            color: #333;
            font-size: 14px;
        }
        .status-badges {
            margin: 15px 0;
        }
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            color: white;
            margin-right: 5px;
            background-color: #ff9800;
        }
        .badge-green {
            background-color: #28a745;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }
        .reason-box {
            background-color: #fffbf0;
            padding: 15px;
            border-right: 4px solid #ff9800;
            margin: 20px 0;
            border-radius: 3px;
            page-break-inside: avoid;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            page-break-inside: avoid;
        }
        table th {
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            padding: 12px;
            text-align: right;
            font-weight: bold;
            color: #333;
            font-size: 14px;
        }
        table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: right;
            font-size: 13px;
        }
        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total-row {
            background-color: #ffe8cc;
            font-weight: bold;
            font-size: 15px;
        }
        .total-row td:last-child {
            color: #d9534f;
            font-size: 18px;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 16px;
            color: #ff9800;
            border-bottom: 2px solid #ff9800;
            padding-bottom: 8px;
            margin-top: 20px;
            margin-bottom: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🔄 فاتورة مرتجع (Sales Return)</h1>
            <p style="margin: 10px 0;">رقم المرتجع: <strong style="color: #ff9800; font-size: 16px;">{{ $salesReturn->return_number }}</strong></p>
            <p>التاريخ والوقت: {{ $salesReturn->created_at->format('Y-m-d H:i:s') }}</p>
        </div>

        <!-- Info Grid -->
        <div class="info-grid">
            <div class="info-box">
                <label>رقم الفاتورة الأصلية</label>
                <span>{{ $salesReturn->originalInvoice->invoice_number }}</span>
            </div>
            <div class="info-box">
                <label>اسم العميل</label>
                <span>{{ $salesReturn->customer ? $salesReturn->customer->name : 'بدون عميل' }}</span>
            </div>
            <div class="info-box">
                <label>الفرع</label>
                <span>{{ $salesReturn->branch->name }}</span>
            </div>
            <div class="info-box">
                <label>الموظف المسؤول</label>
                <span>{{ $salesReturn->employee->user->name }}</span>
            </div>
        </div>

        <!-- Status Section -->
        <div class="section-title">حالة المرتجع</div>
        <div class="status-badges">
            <div style="margin-bottom: 10px;">
                <strong>نوع المرتجع:</strong><br>
                <span class="badge {{ $salesReturn->return_type === 'full' ? 'badge-green' : 'badge-warning' }}">
                    {{ $salesReturn->return_type === 'full' ? 'مرتجع كامل' : 'مرتجع جزئي' }}
                </span>
            </div>
            <div>
                <strong>طريقة الاسترجاع:</strong><br>
                <span class="badge">
                    {{ $salesReturn->refund_method === 'cash' ? 'نقدي 💲' : ($salesReturn->refund_method === 'credit' ? 'رصيد دائن 📊' : 'استبدال 🔄') }}
                </span>
            </div>
        </div>

        <!-- Reason -->
        @if($salesReturn->reason)
            <div class="reason-box">
                <strong>سبب المرتجع:</strong><br>
                <p style="margin: 10px 0 0 0;">{{ $salesReturn->reason }}</p>
            </div>
        @endif

        <!-- Items Table -->
        <div class="section-title">تفاصيل المنتجات المرتجعة</div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم المنتج</th>
                    <th>الكمية</th>
                    <th>السعر الوحدة</th>
                    <th>الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                @foreach($salesReturn->items as $index => $item)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $item->product->product_name }}</td>
                        <td style="text-align: center;">{{ number_format($item->quantity, 2) }}</td>
                        <td style="text-align: center;">{{ number_format($item->price, 2) }} ج.م</td>
                        <td style="text-align: center;">{{ number_format($item->subtotal, 2) }} ج.م</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="4" style="text-align: left;">💰 إجمالي المبلغ المرتجع</td>
                    <td style="text-align: center;">{{ number_format($salesReturn->total_return_amount, 2) }} ج.م</td>
                </tr>
            </tbody>
        </table>

        <!-- Additional Info -->
        <div class="section-title">معلومات إضافية</div>
        <table>
            <tr>
                <td><strong>تم الإنشاء بواسطة:</strong></td>
                <td>{{ $salesReturn->creator->name }}</td>
            </tr>
            <tr>
                <td><strong>تاريخ الإنشاء:</strong></td>
                <td>{{ $salesReturn->created_at->format('Y-m-d H:i:s') }}</td>
            </tr>
            <tr>
                <td><strong>حالة المرتجع:</strong></td>
                <td>
                    <span class="badge badge-green">
                        {{ $salesReturn->status === 'completed' ? 'مكتمل ✓' : 'قيد المعالجة ⏳' }}
                    </span>
                </td>
            </tr>
        </table>

        <!-- Footer -->
        <div class="footer">
            <p>✓ تم توليد هذا المستند تلقائياً من نظام إدارة المبيعات والمرتجعات</p>
            <p style="margin-top: 10px;">طباعة بتاريخ: {{ now()->format('Y-m-d H:i:s') }}</p>
            <p style="margin-top: 15px; font-style: italic;">شكراً لتعاملك معنا</p>
        </div>
    </div>
</body>
</html>
