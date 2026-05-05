<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>تقرير مشتريات وتحصيلات العملاء</title>
    <style>
        body, h1, h2, h3, h4, h5, h6, table, th, td, div, p, span {
            font-family: 'DejaVu Sans', sans-serif;
        }
        body {
            direction: rtl;
            text-align: right;
        }
        html, body {
            direction: rtl;
            text-align: right;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            direction: rtl;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: right;
        }
        th {
            background-color: #f0f0f0;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .summary {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 10px;
        }
        .customer-details {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 10px;
        }
        .section-title {
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body dir="rtl">
    <div class="header">
        <h2>تقرير مشتريات وتحصيلات العملاء</h2>
        <p>الفترة من: {{ $startDate->format('Y-m-d') }} إلى: {{ $endDate->format('Y-m-d') }}</p>
    </div>

    @if($customers->count() == 1)
        @php $selectedCustomer = $customers->first(); @endphp
        <!-- Customer Details -->
        <div class="customer-details">
            <h3>تفاصيل العميل: {{ $selectedCustomer['customer']->name }}</h3>
            <p><strong>رقم الهاتف:</strong> {{ $selectedCustomer['customer']->phone ?? 'غير محدد' }}</p>
            <p><strong>عدد الفواتير:</strong> {{ $selectedCustomer['total_invoices'] }}</p>
            <p><strong>إجمالي المشتريات:</strong> {{ number_format($selectedCustomer['total_purchases'], 2) }}</p>
            <p><strong>إجمالي الخصومات:</strong> {{ number_format($selectedCustomer['total_discounts'], 2) }}</p>
            <p><strong>صافي المبيعات:</strong> {{ number_format($selectedCustomer['net_sales'], 2) }}</p>
            <p><strong>إجمالي التحصيلات:</strong> {{ number_format($selectedCustomer['total_collected'], 2) }}</p>
            <p><strong>الرصيد:</strong> {{ number_format($selectedCustomer['balance'], 2) }}</p>
            <p><strong>آخر شراء:</strong> {{ $selectedCustomer['last_purchase_date'] ? $selectedCustomer['last_purchase_date']->format('Y-m-d') : 'لا توجد' }}</p>
            <p><strong>آخر تحصيل:</strong> {{ $selectedCustomer['last_collection_date'] ? $selectedCustomer['last_collection_date']->format('Y-m-d') : 'لا توجد' }}</p>
        </div>

        <!-- Invoices Table -->
        <div class="section-title">فواتير العميل</div>
        <table>
            <thead>
                <tr>
                    <th>رقم الفاتورة</th>
                    <th>تاريخ الفاتورة</th>
                    <th>الفرع</th>
                    <th>إجمالي الفاتورة</th>
                    <th>الخصم</th>
                    <th>الضريبة</th>
                    <th>صافي الفاتورة</th>
                    <th>طريقة الدفع</th>
                </tr>
            </thead>
            <tbody>
                @forelse($selectedCustomer['customer']->invoices as $invoice)
                <tr>
                    <td>{{ $invoice->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($invoice->created_at)->format('Y-m-d') }}</td>
                    <td>{{ $invoice->branch->name ?? 'غير محدد' }}</td>
                    <td>{{ number_format($invoice->total, 2) }}</td>
                    <td>{{ number_format($invoice->discount, 2) }}</td>
                    <td>{{ number_format($invoice->tax, 2) }}</td>
                    <td>{{ number_format($invoice->total - $invoice->discount + $invoice->tax, 2) }}</td>
                    <td>{{ $invoice->payment_method == 'cash' ? 'نقدي' : ($invoice->payment_method == 'card' ? 'بطاقة' : 'تحويل بنكي') }}</td>
                </tr>
                @if($invoice->items->count() > 0)
                <tr>
                    <td colspan="8">
                        <table style="width: 100%; margin-top: 10px;">
                            <thead>
                                <tr>
                                    <th>المنتج</th>
                                    <th>الكمية</th>
                                    <th>السعر</th>
                                    <th>الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoice->items as $item)
                                <tr>
                                    <td>{{ $item->inventory->name ?? 'غير محدد' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->price, 2) }}</td>
                                    <td>{{ number_format($item->total, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
                @endif
                @empty
                <tr>
                    <td colspan="8" style="text-align: center;">لا توجد فواتير لهذا العميل في هذه الفترة</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Collections Table -->
        <div class="section-title">تحصيلات العميل</div>
        <table>
            <thead>
                <tr>
                    <th>تاريخ التحصيل</th>
                    <th>المبلغ</th>
                    <th>طريقة التحصيل</th>
                    <th>ملاحظات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($selectedCustomer['customer']->cashCollections as $collection)
                <tr>
                    <td>{{ $collection->collection_date->format('Y-m-d') }}</td>
                    <td>{{ number_format($collection->amount, 2) }}</td>
                    <td>{{ $collection->collection_method == 'cash' ? 'نقدي' : ($collection->collection_method == 'bank_transfer' ? 'تحويل بنكي' : 'أخرى') }}</td>
                    <td>{{ $collection->notes ?? 'لا توجد' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center;">لا توجد تحصيلات لهذا العميل في هذه الفترة</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    @else
        <div class="summary">
            <strong>إجمالي المشتريات:</strong> {{ number_format($totalAllPurchases, 2) }} |
            <strong>إجمالي التحصيلات:</strong> {{ number_format($totalAllCollections, 2) }} |
            <strong>الرصيد المستحق:</strong> {{ number_format($totalOutstandingBalance, 2) }}
        </div>

        <table>
            <thead>
                <tr>
                    <th>اسم العميل</th>
                    <th>رقم الهاتف</th>
                    <th>عدد الفواتير</th>
                    <th>صافي المبيعات</th>
                    <th>التحصيلات</th>
                    <th>الرصيد</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $item)
                <tr>
                    <td>{{ $item['customer']->name }}</td>
                    <td>{{ $item['customer']->phone ?? '-' }}</td>
                    <td>{{ $item['total_invoices'] }}</td>
                    <td>{{ number_format($item['net_sales'], 2) }}</td>
                    <td>{{ number_format($item['total_collected'], 2) }}</td>
                    <td>{{ number_format($item['balance'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
