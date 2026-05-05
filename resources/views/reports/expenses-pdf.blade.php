<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>تقرير المصروفات</title>
    <style>
        body { font-family: 'DejaVu Sans'; direction: rtl; text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: right; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>تقرير المصروفات</h1>
    <p>الفترة: {{ $startDate->format('Y-m-d') }} إلى {{ $endDate->format('Y-m-d') }}</p>
    <p>إجمالي المصروفات: {{ number_format($totalExpenses, 2) }} ر.س</p>
    
    <table>
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>نوع المصروف</th>
                <th>المبلغ</th>
                <th>الوصف</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $expense)
            <tr>
                <td>{{ $expense->date->format('Y-m-d') }}</td>
                <td>{{ $expense->category->name }}</td>
                <td>{{ number_format($expense->amount, 2) }}</td>
                <td>{{ $expense->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

