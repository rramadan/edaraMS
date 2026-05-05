<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تقرير المنتجات - {{ $category->name }}</title>
    <style>
        body {
            font-family: 'Tahoma', 'Arial', sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: right;
        }
        th {
            background-color: #4a4a4a;
            color: white;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>تقرير المنتجات حسب التصنيف</h2>
        <h3>تصنيف: {{ $category->name }}</h3>
        <p>تاريخ التقرير: {{ date('Y-m-d') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>كود المنتج</th>
                <th>اسم المنتج</th>
                <th>سعر البيع</th>
                <th>الوحدة</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->barcode ?? 'غير محدد' }}</td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ number_format($product->selling_price, 2) }}</td>
                    <td>{{ $product->unit ?? 'قطعة' }}</td>
                    <td>{{ $product->is_active ? 'نشط' : 'غير نشط' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>عدد المنتجات: {{ $products->count() }}</p>
    </div>
</body>
</html>
