<!DOCTYPE html> 
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>تقرير التحليل الذكي</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif; /* تأكد من استخدام علامات اقتباس */
            font-size: 11px;
            direction: rtl;
            text-align: right;
            color: #333;
            line-height: 1.5;
            background-color: white;
            padding: 15px;
        }
        
        .header { 
            text-align: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 3px;
            font-weight: bold;
        }
        
        .header .date {
            font-size: 10px;
            color: #7f8c8d;
        }
         
        .filter-info {
            background-color: #ecf0f1;
            padding: 8px 10px;
            border-radius: 3px;
            margin-bottom: 15px;
            font-size: 10px;
            border-right: 3px solid #3498db;
        }
         
        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
         
        .section-title {
            background-color: #34495e;
            color: white;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
            border-radius: 2px;
        }
         
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            direction: rtl;
            font-size: 10px;
        }
         
        table thead {
            background-color: #3498db;
            color: white;
        }
         
        table th {
            padding: 8px 8px;
            text-align: right;
            font-weight: bold;
            font-size: 10px;
            border: 1px solid #bdc3c7;
        }
         
        table td {
            padding: 6px 8px;
            border: 1px solid #bdc3c7;
            text-align: right;
            font-size: 10px;
        }
        
        table tbody tr:nth-child(even) { 
            background-color: #f8f9fa;
        }
         
        .stats-row {
            display: flex; 
            margin-bottom: 15px;
            gap: 10px;
        }
        
        .stat-card {
            flex: 1;
            min-width: 120px;
            background-color: #f8f9fa;
            border-right: 4px solid #3498db;
            padding: 10px;
            border-radius: 3px;
            text-align: center;
            font-size: 10px;
        }
         
        .stat-card.danger {
            border-right-color: #e74c3c;
        }
         
        .stat-card.warning {
            border-right-color: #f39c12;
        }
         
        .stat-card.success {
            border-right-color: #27ae60;
        }
         
        .stat-title {
            font-size: 9px;
            color: #7f8c8d;
            margin-bottom: 3px;
            font-weight: bold;
        }
         
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .empty-message {
            text-align: center;
            padding: 15px;
            background-color: #ecf0f1;
            border-radius: 3px;
            color: #7f8c8d;
            font-size: 11px;
        }
         
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #bdc3c7;
            text-align: center;
            font-size: 9px;
            color: #95a5a6;
        }
 
        .badge {
            display: inline-block;
            padding: 2px 5px;
            border-radius: 2px;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
        }
 
        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }
 
        .badge-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
 
        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
        }
 
        .text-center {
            text-align: center;
        }
 
        .text-muted {
            color: #7f8c8d;
        }

        @media print {
            body {
                margin: 0;
                padding: 10px;
            }
        } 

        @page {
            margin: 10mm;
            size: A4 landscape;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>تقرير التحليل الذكي للمخزون والمبيعات</h1>
        <div class="date">
            تاريخ التقرير: {{ date('Y-m-d H:i:s') }}
        </div>
    </div>

    <!-- Filter Info -->
    <div class="filter-info">
        <strong>الفترة:</strong> من {{ $from }} إلى {{ $to }}
        @if($branchId)
            | <strong>الفرع:</strong> {{ $branchId }}
        @endif
    </div>

    <!-- Statistics -->
    <div class="stats-row">
        <div class="stat-card danger">
            <div class="stat-title">المنتجات الناقصة</div>
            <div class="stat-value">{{ $lowStockProducts->count() }}</div>
        </div>
        <div class="stat-card success">
            <div class="stat-title">المنتجات الراكدة</div>
            <div class="stat-value">{{ $slowMovingProducts->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-title">الاقتراحات</div>
            <div class="stat-value">{{ $reorderSuggestions->count() }}</div>
        </div>
    </div>

    <!-- Top Selling Products -->
    @if($topSellingProducts->count() > 0)
    <div class="section">
        <div class="section-title">المنتجات الأكثر مبيعًا</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 45%;">المنتج</th>
                    <th style="width: 18%;">الكمية</th>
                    <th style="width: 18%;">المبيعات</th>
                    <th style="width: 19%;">الإيرادات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topSellingProducts->take(5) as $product)
                <tr>
                    <td>{{ $product->product_name ?? '-' }}</td>
                    <td class="text-center">{{ $product->total_quantity ?? 0 }}</td>
                    <td class="text-center">{{ $product->sales_count ?? 0 }}</td>
                    <td class="text-center">{{ number_format($product->total_revenue ?? 0, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Slow Moving Products -->
    @if($slowMovingProducts->count() > 0)
    <div class="section">
        <div class="section-title">المنتجات الراكدة (غير مباعة)</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 50%;">المنتج</th>
                    <th style="width: 25%;">الكمية</th>
                    <th style="width: 25%;">آخر بيع</th>
                </tr>
            </thead>
            <tbody>
                @foreach($slowMovingProducts->take(5) as $item)
                <tr>
                    <td>
                        @if($item->product)
                            {{ $item->product->product_name ?? '-' }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">{{ $item->total_sold ?? 0 }}</td>
                    <td class="text-center">
                        @if($item->last_sale_date)
                            {{ date('Y-m-d', strtotime($item->last_sale_date)) }}
                        @else
                            <span class="badge badge-danger">--</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Low Stock Products -->
    @if($lowStockProducts->count() > 0)
    <div class="section">
        <div class="section-title">نواقص المخزون</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 40%;">المنتج</th>
                    <th style="width: 15%;">الكمية الحالية</th>
                    <th style="width: 15%;">حد التنبيه</th>
                    <th style="width: 15%;">الحالة</th>
                    <th style="width: 15%;">النسبة</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowStockProducts->take(8) as $product)
                <tr>
                    <td>{{ $product->product_name ?? '-' }}</td>
                    <td class="text-center"><strong>{{ $product->quantity ?? 0 }}</strong></td>
                    <td class="text-center">{{ $product->low_stock_alert ?? 0 }}</td>
                    <td class="text-center">
                        @if($product->quantity <= 0)
                            <span class="badge badge-danger">نافذ</span>
                        @else
                            <span class="badge badge-warning">ناقص</span>
                        @endif
                    </td>
                    <td class="text-center">
                        {{ $product->low_stock_alert > 0 ? round(($product->quantity / $product->low_stock_alert) * 100) : 0 }}%
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Reorder Suggestions -->
    @if($reorderSuggestions->count() > 0)
    <div class="section">
        <div class="section-title">اقتراحات إعادة الطلب</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 40%;">المنتج</th>
                    <th style="width: 20%;">الكمية المقترحة</th>
                    <th style="width: 20%;">الكمية الحالية</th>
                    <th style="width: 20%;">الأولوية</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reorderSuggestions->take(5) as $product)
                <tr>
                    <td>{{ $product->product_name ?? '-' }}</td>
                    <td class="text-center">{{ $product->suggested_quantity ?? 0 }}</td>
                    <td class="text-center">{{ $product->quantity ?? 0 }}</td>
                    <td class="text-center">
                        @php
                            $priority = $product->priority ?? 'low';
                        @endphp
                        @if($priority === 'high')
                            <span class="badge badge-danger">عالية</span>
                        @elseif($priority === 'medium')
                            <span class="badge badge-warning">متوسطة</span>
                        @else
                            <span class="badge badge-success">منخفضة</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>تم إنشاء هذا التقرير تلقائياً بواسطة نظام التحليل الذكي | {{ date('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html>
