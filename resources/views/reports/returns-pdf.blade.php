<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير المرتجعات PDF</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
            background: white;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #e5e7eb;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #1f2937;
            font-size: 24px;
            margin: 0 0 10px 0;
            font-weight: bold;
        }
        .header .shop-info {
            color: #6b7280;
            font-size: 14px;
            margin: 5px 0;
        }
        .date-range {
            background: #f9fafb;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        .summary-card {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .summary-card .number {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .summary-card .label {
            font-size: 14px;
            opacity: 0.9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11px;
        }
        th {
            background: #f3f4f6;
            color: #374151;
            font-weight: 600;
            padding: 12px 8px;
            text-align: right;
            border: 1px solid #d1d5db;
            font-size: 12px;
        }
        td {
            padding: 10px 8px;
            border: 1px solid #d1d5db;
            text-align: right;
        }
        tr:nth-child(even) {
            background: #f9fafb;
        }
        .top-customers-title {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
            margin: 25px 0 15px 0;
            text-align: center;
            border-bottom: 2px solid #dc2626;
            padding-bottom: 10px;
        }
        .amount {
            font-weight: 600;
            color: #dc2626;
        }
        .no-data {
            text-align: center;
            padding: 50px;
            color: #6b7280;
            font-style: italic;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            font-size: 11px;
            color: #6b7280;
        }
        @page {
            margin: 20mm;
        }
        .table-container {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>تقرير المرتجعات</h1>
        <div class="shop-info">{{ auth()->user()->shop->name ?? 'المتجر' }}</div>
        <div class="shop-info">{{ now()->format('Y-m-d H:i') }}</div>
    </div>

    <!-- Date Range -->
    <div class="date-range">
        <strong>الفترة: {{ $startDate->format('Y-m-d') }} إلى {{ $endDate->format('Y-m-d') }}</strong>
    </div>

    <!-- Summary Cards -->
    @if($returns->count() > 0)
    <div class="summary-grid">
        <div class="summary-card">
            <div class="number">{{ number_format($totalReturns, 2) }} ر.س</div>
            <div class="label">إجمالي قيمة المرتجعات</div>
        </div>
        <div class="summary-card">
            <div class="number">{{ $returns->count() }}</div>
            <div class="label">عدد المرتجعات</div>
        </div>
        <div class="summary-card">
            <div class="number">{{ $topCustomers->count() }}</div>
            <div class="label">أكثر العملاء إرجاعاً</div>
        </div>
    </div>
    @endif

    <!-- Top Customers Table -->
    <div class="table-container">
        <h2 class="top-customers-title">أكثر العملاء إرجاعاً (أعلى 10)</h2>
        <table>
            <thead>
                <tr>
                    <th>العميل</th>
                    <th>إجمالي المرتجعات</th>
                    <th>عدد المرتجعات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topCustomers as $customerReturn)
                <tr>
                    <td>
                        {{ $customerReturn->customer->name ?? 'غير معروف' }}<br>
                        <small>{{ $customerReturn->customer->phone ?? '' }}</small>
                    </td>
                    <td><span class="amount">{{ number_format($customerReturn->total_returns, 2) }} ر.س</span></td>
                    <td>{{ $customerReturn->return_count }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="no-data">لا توجد بيانات في هذه الفترة</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Returns Table -->
    <div class="table-container">
        <h2 class="top-customers-title">تفاصيل جميع المرتجعات</h2>
        @if($returns->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>رقم المرتجع</th>
                    <th>العميل</th>
                    <th>التاريخ</th>
                    <th>القيمة</th>
                    <th>السبب</th>
                    <th>الفاتورة الأصلية</th>
                </tr>
            </thead>
            <tbody>
                @foreach($returns as $return)
                <tr>
                    <td>{{ $return->return_number ?? $return->id }}</td>
                    <td>
                        {{ $return->customer->name ?? 'غير معروف' }}<br>
                        <small>{{ $return->customer->phone ?? '' }}</small>
                    </td>
                    <td>{{ $return->created_at->format('Y-m-d H:i') }}</td>
                    <td><span class="amount">{{ number_format($return->total_return_amount, 2) }} ر.س</span></td>
                    <td>{{ Str::limit($return->reason ?? 'غير محدد', 40) }}</td>
                    <td>{{ $return->original_invoice_id ? '#'.$return->original_invoice_id : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="no-data">
            <h3>لا توجد مرتجعات في الفترة المحددة</h3>
            <p>يرجى تغيير تواريخ البحث أو التحقق من وجود بيانات مرتجعات في النظام</p>
        </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>تم إنشاء هذا التقرير بواسطة {{ config('app.name', 'EdaraMS') }} في {{ now()->format('Y-m-d H:i:s') }}</p>
        <p>صفحة {{ $returns->currentPage() ?? 1 }} من {{ $returns->lastPage() ?? 1 }}</p>
    </div>
</body>
</html>

