<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تقرير قرب انتهاء الصلاحية</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; direction: rtl; text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
    <h2>تقرير قرب انتهاء الصلاحية</h2>
    <table>
        <thead>
            <tr>
                <th>المنتج</th>
                <th>الكمية</th>
                <th>تاريخ الصلاحية</th>
                <th>الأيام المتبقية</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
        @foreach($reportRows as $row)
            <tr>
                <td>{{ $row['inventory']->product_name }}</td>
                <td>{{ $row['total_quantity'] }}</td>
                <td>{{ $row['nearest_expiry']->format('Y-m-d') }}</td>
                <td>{{ $row['days_remaining'] }}</td>
                <td>{{ $row['status'] == 'expired' ? 'منتهي' : ($row['status'] == 'near_expiry' ? 'قريب الانتهاء' : 'جيد') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>