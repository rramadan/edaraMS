<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة مشتريات رقم #{{ $invoice->id }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 20px; color: #333; line-height: 1.6; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); border-radius: 8px; }
        .header-table { width: 100%; margin-bottom: 20px; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        .header-table h1 { margin: 0; color: #007bff; font-size: 28px; }
        
        .info-section { width: 100%; margin-bottom: 30px; }
        .info-section td { vertical-align: top; width: 50%; }
        .info-card { background: #f8f9fa; padding: 15px; border-radius: 5px; border-right: 4px solid #007bff; }
        .info-card h4 { margin: 0 0 10px 0; color: #555; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        .info-card p { margin: 5px 0; font-size: 14px; }

        .products-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .products-table th { background: #007bff; color: white; padding: 12px; text-align: right; font-size: 14px; }
        .products-table td { padding: 10px; border-bottom: 1px solid #eee; font-size: 14px; }
        .products-table tr:nth-child(even) { background: #fafafa; }

        .summary-section { width: 100%; }
        .summary-section td { width: 50%; vertical-align: top; }
        
        .totals-table { width: 100%; border-collapse: collapse; }
        .totals-table td { padding: 8px; border-bottom: 1px solid #f1f1f1; }
        .totals-table .label { font-weight: bold; color: #666; }
        .totals-table .value { text-align: left; font-weight: bold; }
        .totals-table .grand-total { background: #007bff; color: white; font-size: 18px; }
        .totals-table .grand-total td { border: none; padding: 12px; }

        .debt-summary { background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 5px; margin-top: 10px; }
        .debt-summary h5 { margin: 0 0 10px 0; color: #856404; }
        
        .footer { text-align: center; margin-top: 40px; font-size: 12px; color: #777; border-top: 1px solid #eee; padding-top: 10px; }
        @media print {
            .invoice-box { box-shadow: none; border: none; padding: 10px; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table class="header-table">
            <tr>
                <td><h1>فاتورة مشتريات</h1></td>
                <td style="text-align: left;">
                    <p>رقم الفاتورة: <strong>#{{ $invoice->id }}</strong><br>
                    التاريخ: {{ $invoice->created_at->format('Y-m-d') }}</p>
                </td>
            </tr>
        </table>

        <table class="info-section">
            <tr>
                <td>
                    <div class="info-card">
                        <h4>بيانات المورد</h4>
                        <p><strong>الاسم:</strong> {{ $invoice->supplier->name }}</p>
                        <p><strong>تاريخ الاستحقاق:</strong> {{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : 'غير محدد' }}</p>
                        <p><strong>حالة الفاتورة:</strong> 
                            @if($invoice->status == 'pending') معلق 
                            @elseif($invoice->status == 'paid') مدفوع 
                            @elseif($invoice->status == 'overdue') متأخر 
                            @else {{ $invoice->status }} @endif
                        </p>
                    </div>
                </td>
                <td style="padding-right: 20px;">
                    <div class="info-card" style="border-right-color: #28a745;">
                        <h4>ملخص الحساب الحالي للمورد</h4>
                        <p><strong>مديونية المورد الحالية:</strong> {{ number_format($invoice->supplier->balance, 2) }} ج.م</p>
                        <p style="font-size: 12px; color: #666;">* يشمل الرصيد الحالي جميع المعاملات المسجلة لهذا المورد.</p>
                    </div>
                </td>
            </tr>
        </table>

        <table class="products-table">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>المنتج</th>
                    <th style="text-align: center;">الكمية</th>
                    <th style="text-align: center;">السعر</th>
                    <th style="text-align: center;">الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->inventory->product_name }}</td>
                        <td style="text-align: center;">{{ $item->quantity }}</td>
                        <td style="text-align: center;">{{ number_format($item->price, 2) }}</td>
                        <td style="text-align: center;">{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="summary-section">
            <tr>
                <td>
                    <div class="debt-summary">
                        <h5>تفاصيل المديونية بعد الفاتورة</h5>
                        <table style="width: 100%; font-size: 14px;">
                            <tr>
                                <td>إجمالي الفاتورة:</td>
                                <td style="text-align: left;">{{ number_format($invoice->total, 2) }}</td>
                            </tr>
                            <tr>
                                <td>المبلغ المدفوع حالياً:</td>
                                <td style="text-align: left;">{{ number_format($invoice->paid, 2) }}</td>
                            </tr>
                            <tr style="border-top: 1px dotted #856404; font-weight: bold;">
                                <td>صافي المديونية الجديدة:</td>
                                <td style="text-align: left;">{{ number_format($invoice->total - $invoice->paid, 2) }}</td>
                            </tr>
                        </table>
                    </div>
                </td>
                <td style="padding-right: 40px;">
                    <table class="totals-table">
                        <tr>
                            <td class="label">إجمالي المنتجات</td>
                            <td class="value">{{ number_format($invoice->items->sum('total'), 2) }}</td>
                        </tr>
                        <tr>
                            <td class="label">المبلغ المدفوع</td>
                            <td class="value">{{ number_format($invoice->paid, 2) }}</td>
                        </tr>
                        <tr class="grand-total">
                            <td class="label" style="color: white;">المجموع الكلي</td>
                            <td class="value" style="text-align: left;">{{ number_format($invoice->total, 2) }} ج.م</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="footer">
            <p>شكراً لتعاملكم معنا - تم استخراج هذه الفاتورة عبر نظام إدارة edaraMS</p>
            <p>طُبع في: {{ date('Y-m-d H:i:s') }}</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
