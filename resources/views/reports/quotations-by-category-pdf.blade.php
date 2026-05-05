<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير عروض الأسعار حسب التصنيفات</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            direction: rtl;
            text-align: right;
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
            background-color: #4a5568;
            color: white;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .summary {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>تقرير عروض الأسعار حسب التصنيفات</h1>
        <p>الفترة: {{ $startDate->format('Y-m-d') }} إلى {{ $endDate->format('Y-m-d') }}</p>
    </div>

    <div class="summary">
        <strong>إجمالي عروض الأسعار:</strong> {{ $totalQuotations }} |
        <strong>إجمالي القيمة:</strong> {{ number_format($totalValue, 2) }}
    </div>

    <table>
        <thead>
            <tr>
                <th>التصنيف</th>
                <th>عدد عروض الأسعار</th>
                <th>إجمالي قيمة العروض</th>
                <th>المقبولة</th>
                <th>المحوّلة لفواتير</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categoryData as $category)
                <tr>
                    <td>{{ $category['category_name'] }}</td>
                    <td>{{ $category['quotation_count'] }}</td>
                    <td>{{ number_format($category['total_amount'], 2) }}</td>
                    <td>{{ $category['accepted_count'] }}</td>
                    <td>{{ $category['converted_count'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">لا توجد بيانات</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>تاريخ الطباعة: {{ now()->format('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html>
