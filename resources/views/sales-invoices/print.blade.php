<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة البيع - {{ $salesInvoice->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #000;
            background: #fff;
        }
        .invoice-wrapper {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            direction: rtl;
        }
        .invoice-card {
            border-radius: 12px;
            border: 1px solid #e3e6ef;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .invoice-body {
            padding: 24px;
        }
        .invoice-header {
            display: flex;
            gap: 16px;
            background: #f8f9fa;
            padding: 22px;
            border-left: 6px solid #4a90d9;
            border-radius: 12px 12px 0 0;
            flex-wrap: wrap;
        }
        .invoice-header .invoice-block {
            flex: 1 1 260px;
            min-width: 220px;
        }
        .invoice-head-title {
            font-size: 1.25rem;
            margin: 0 0 8px;
            font-weight: 700;
        }
        .info-label {
            display: block;
            margin-bottom: 4px;
            color: #4a4a4a;
            font-size: 0.92rem;
        }
        .info-value {
            font-weight: 700;
            color: #111;
            font-size: 1rem;
        }
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid #ccc;
            font-size: 0.85rem;
            color: #222;
            background: #fff;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 22px;
            font-size: 0.95rem;
        }
        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 10px 12px;
            text-align: right;
            vertical-align: middle;
        }
        .table th {
            background: #f1f4f9;
            color: #111;
            font-weight: 700;
        }
        .table tfoot td {
            background: #f8f9fa;
            font-weight: 700;
        }
        .summary-box {
            margin-top: 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }
        .summary-card {
            flex: 1 1 280px;
            background: #f8f9fa;
            border-radius: 12px;
            padding: 18px;
        }
        .summary-card table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }
        .summary-card td {
            padding: 10px 8px;
        }
        .summary-card td:first-child {
            color: #5a5a5a;
        }
        .summary-card td:last-child {
            font-weight: 700;
            text-align: left;
        }
        .notes-box {
            margin-top: 26px;
            padding: 18px;
            background: #f8f9fa;
            border-radius: 12px;
            min-height: 90px;
        }
        .notes-box h6 {
            margin: 0 0 10px;
            font-size: 0.98rem;
            color: #343a40;
        }
        .notes-box p {
            margin: 0;
            font-size: 0.95rem;
            color: #2b2b2b;
        }
        .print-footer {
            margin-top: 36px;
            text-align: center;
            color: #555;
            font-size: 0.92rem;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .invoice-wrapper {
                box-shadow: none;
                margin: 0;
                padding: 0;
                max-width: 100%;
            }
            .invoice-card {
                border: none;
                box-shadow: none;
            }
            .invoice-header,
            .summary-card,
            .notes-box {
                background: #fff !important;
            }
            .table th,
            .table td {
                border: 1px solid #000 !important;
            }
            .print-footer {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-wrapper">
        <div class="invoice-card" id="printableInvoice">
            <div class="invoice-header">
                <div class="invoice-block">
                    <h2 class="invoice-head-title">فاتورة بيع</h2>
                    <div class="info-label">رقم الفاتورة</div>
                    <div class="info-value">{{ $salesInvoice->invoice_number }}</div>
                </div>
                <div class="invoice-block">
                    <div class="info-label">الفرع</div>
                    <div class="info-value">{{ $salesInvoice->branch?->name ?? 'غير محدد' }}</div>
                    <div class="info-label" style="margin-top: 12px;">التاريخ</div>
                    <div class="info-value">{{ $salesInvoice->created_at->format('Y-m-d H:i') }}</div>
                </div>
                <div class="invoice-block">
                    <div class="info-label">العميل</div>
                    <div class="info-value">{{ $salesInvoice->customer ? $salesInvoice->customer->name : 'بدون عميل' }}</div>
                    <div class="info-label" style="margin-top: 12px;">الموظف</div>
                    <div class="info-value">{{ $salesInvoice->employee?->user?->name ?? 'غير محدد' }}</div>
                </div>
                <div class="invoice-block">
                    <div class="info-label">طريقة الدفع</div>
                    <div class="badge">{{ $salesInvoice->payment_method == 'cash' ? 'نقدي' : ($salesInvoice->payment_method == 'electronic' ? 'إلكتروني' : 'آجل') }}</div>
                    <div class="info-label" style="margin-top: 12px;">الحالة</div>
                    <div class="badge">@if($salesInvoice->status == 'pending') معلق @elseif($salesInvoice->status == 'paid') مدفوع @elseif($salesInvoice->status == 'cancelled') ملغي @else {{ $salesInvoice->status }} @endif</div>
                </div>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th class="text-left">المنتج / البيان</th>
                        <th style="width: 90px;">الكمية</th>
                        <th style="width: 120px;">السعر</th>
                        <th style="width: 120px;">الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalQty = 0; @endphp
                    @foreach($salesInvoice->items as $index => $item)
                        @php $totalQty += $item->quantity; @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td style="text-align: left;">{{ $item->inventory?->name ?? 'منتج غير متوفر' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->price, 2) }}</td>
                            <td>{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" style="text-align: left;">إجمالي الكمية</td>
                        <td>{{ $totalQty }}</td>
                        <td>إجمالي المنتجات</td>
                        <td>{{ number_format($salesInvoice->items->sum('total'), 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            <div class="summary-box">
                <div class="summary-card">
                    <table>
                        <tr>
                            <td>الخصم الممنوح:</td>
                            <td>- {{ number_format($salesInvoice->discount, 2) }} ج.م</td>
                        </tr>
                        <tr>
                            <td>الضريبة المضافة:</td>
                            <td>+ {{ number_format($salesInvoice->tax, 2) }} ج.م</td>
                        </tr>
                        <tr>
                            <td>الإجمالي النهائي:</td>
                            <td>{{ number_format($salesInvoice->total, 2) }} ج.م</td>
                        </tr>
                        <tr>
                            <td>المبلغ المدفوع:</td>
                            <td>{{ in_array($salesInvoice->payment_method, ['cash', 'electronic']) ? number_format($salesInvoice->total, 2) : number_format($salesInvoice->payment_amount, 2) }} ج.م</td>
                        </tr>
                        @if($salesInvoice->remaining_balance > 0)
                            <tr>
                                <td>المتبقي:</td>
                                <td>{{ number_format($salesInvoice->remaining_balance, 2) }} ج.م</td>
                            </tr>
                        @endif
                        @if($salesInvoice->customer && $salesInvoice->prior_debt > 0)
                            <tr>
                                <td>المديونية قبل الفاتورة:</td>
                                <td>{{ number_format($salesInvoice->prior_debt, 2) }} ج.م</td>
                            </tr>
                            <tr>
                                <td>المديونية الجديدة:</td>
                                <td>{{ number_format($salesInvoice->prior_debt - $salesInvoice->prior_debt_payment + $salesInvoice->remaining_balance, 2) }} ج.م</td>
                            </tr>
                        @endif
                    </table>
                </div>
                @if(!empty($salesInvoice->notes))
                    <div class="summary-card notes-box">
                        <h6>ملاحظات الفاتورة</h6>
                        <p>{{ $salesInvoice->notes }}</p>
                    </div>
                @endif
            </div>

            <div class="print-footer">
                <hr>
                <p>شكراً لتعاملكم معنا - نأمل رؤيتكم مرة أخرى</p>
                <div class="small">نظام إدارة edaraMS - طبع في {{ date('Y-m-d H:i') }}</div>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
