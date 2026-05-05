<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>تقرير الموردين</title>
    <style>
        body { font-family: 'DejaVu Sans'; direction: rtl; text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: right; }
        th { background-color: #f2f2f2; font-weight: bold; }
        h1, h2 { text-align: center; }
        .stats { display: flex; justify-content: space-around; margin: 20px 0; }
    </style>
</head>
<body>
    <h1>تقرير الموردين</h1>
    
    <div class="stats">
        <div><strong>عدد الموردين:</strong> {{ $suppliers->count() }}</div>
        <div><strong>إجمالي التعاملات:</strong> {{ number_format($totalTransactions, 2) }} ر.س</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>اسم المورد</th>
                <th>عدد التعاملات</th>
                <th>إجمالي التوريد</th>
                <th>المديونية</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suppliers as $supplier)
            <tr>
                <td>{{ $supplier->name }}</td>
                <td>{{ $supplier->transactions_count ?? 0 }}</td>
                <td>{{ number_format($supplier->total_supply ?? 0, 2) }}</td>
                <td>{{ number_format($supplier->debt ?? 0, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

