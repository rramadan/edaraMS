<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>تقرير العملاء</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; direction: rtl; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>تقرير العملاء</h1>
    <table>
        <thead>
            <tr>
                <th>العميل</th>
                <th>إجمالي المبيعات</th>
                <th>عدد الفواتير</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topCustomers as $customerData)
            <tr>
                <td>{{ $customerData->customer->name }}</td>
                <td>{{ number_format($customerData->total_sales, 2) }}</td>
                <td>{{ $customerData->invoice_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

