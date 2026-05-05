@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'DejaVu Sans', 'Arial Unicode MS', Arial, sans-serif !important;
            font-size: 12px;
            direction: ltr;
            text-align: right;
            line-height: 1.4;
            color: #333;
            margin: 20px;
        }
        .container {
            max-width: 100%;
            margin: 0;
        }
        h1, h4 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            font-weight: bold;
        }
        h1 { font-size: 18px; }
        h4 { font-size: 14px; margin-top: 30px; }
        .card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .card-title {
            font-size: 16px;
            margin-bottom: 10px;
            color: #495057;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            direction: rtl;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 10px;
            text-align: right;
            vertical-align: middle;
        }
        th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        tr:hover {
            background-color: #e3f2fd;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .bg-success { background-color: #28a745; color: white; }
        .bg-danger { background-color: #dc3545; color: white; }
        .bg-secondary { background-color: #6c757d; color: white; }
        .row { display: flex; flex-wrap: wrap; margin: 0 -10px; }
        .col-md-3, .col-md-12 { flex: 0 0 100%; max-width: 100%; padding: 0 10px; box-sizing: border-box; }
        @media print { body { margin: 0; } }
        @page { margin: 15mm; }
    </style>
</head>
<body>
    <div class="container">
        <h1>تقرير التحليل الذكي للمخزون والمبيعات<br>
        <small>{{ date('Y-m-d H:i:s') }}</small></h1>
        
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-bg-danger">
                    <div class="card-body text-center">
                        <h5 class="card-title">عدد المنتجات الناقصة</h5>
                        <h2>{{ $lowStockProducts->count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-success">
                    <div class="card-body text-center">
                        <h5 class="card-title">أكثر منتج مبيعًا</h5>
                        <h2>{{ $topSellingProducts->first()->product_name ?? '-' }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-warning">
                    <div class="card-body text-center">
                        <h5 class="card-title">أقل منتج مبيعًا</h5>
                        <h2>{{ $slowMovingProducts->first()?->product?->product_name ?? '-' }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <h4>تقرير المنتجات الناقصة</h4>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>اسم المنتج</th>
                            <th>الكمية الحالية</th>
                            <th>الحد الأدنى</th>
                            <th>متوسط البيع اليومي</th>
                            <th>الكمية المقترحة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStockProducts as $product)
                        <tr>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ $product->low_stock_alert }}</td>
                            <td>{{ number_format($product->avg_daily_sales ?? 0, 2) }}</td>
                            <td>{{ $product->suggested_qty ?? 0 }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-12">
            <h4>المنتجات الأكثر مبيعًا</h4>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>اسم المنتج</th>
                            <th>إجمالي الكمية المباعة</th>
                            <th>عدد مرات البيع</th>
                            <th>إجمالي الإيرادات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topSellingProducts as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->total_quantity }}</td>
                            <td>{{ $item->sales_count }}</td>
                            <td>{{ number_format($item->total_revenue ?? 0, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-12">
            <h4>المنتجات الراكدة</h4>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>اسم المنتج</th>
                            <th>آخر تاريخ بيع</th>
                            <th>الكمية الحالية</th>
                            <th>مدة الركود (يوم)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($slowMovingProducts as $item)
                        <tr>
                            <td>{{ $item->product?->product_name ?? '-' }}</td>
                            <td>{{ $item->last_sale_date ? date('Y-m-d', strtotime($item->last_sale_date)) : '-' }}</td>
                            <td>{{ $item->current_qty }}</td>
                            <td>{{ $item->days_since_last_sale ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-12">
            <h4>اقتراح المنتجات المطلوبة</h4>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>اسم المنتج</th>
                            <th>الكمية الحالية</th>
                            <th>الكمية المقترحة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reorderSuggestions as $product)
                        <tr>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ $product->suggested_qty ?? 0 }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-12">
            <h4>تحليل الاتجاهات</h4>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>اسم المنتج</th>
                            <th>كمية الفترة الحالية</th>
                            <th>كمية الفترة السابقة</th>
                            <th>الاتجاه</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trendsAnalysis as $trend)
                        <tr>
                            <td>{{ $trend['product_name'] }}</td>
                            <td>{{ $trend['qty_period1'] }}</td>
                            <td>{{ $trend['qty_period2'] }}</td>
                            <td>
                                @if($trend['trend'] == 'up')
                                    <span class="badge bg-success">صاعد</span>
                                @elseif($trend['trend'] == 'down')
                                    <span class="badge bg-danger">هابط</span>
                                @else
                                    <span class="badge bg-secondary">ثابت</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
@endsection
