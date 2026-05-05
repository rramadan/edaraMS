<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>تقرير المشتريات</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; direction: ltr; text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: right; }
        th { background-color: #f2f2f2; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <h1>تقرير المشتريات</h1>
    <p>من: {{ $startDate->format('Y-m-d') }} إلى: {{ $endDate->format('Y-m-d') }}</p>
    <p>إجمالي: {{ number_format($totalPurchases ?? 0, 2) }} ج.م | عدد الطلبات: {{ $purchaseCount ?? 0 }}</p>

    <table>
        <thead>
            <tr>
                <th>رقم</th>
                <th>المورد</th>
                <th>التاريخ</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchases as $purchase)
            <tr>
                <td>{{ $purchase->id }}</td>
                <td>{{ $purchase->supplier->name }}</td>
                <td>{{ $purchase->created_at->format('Y-m-d') }}</td>
                <td>{{ number_format($purchase->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
