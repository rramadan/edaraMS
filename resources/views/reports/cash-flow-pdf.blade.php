<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>تقرير حركة الصندوق</title>
    <style>
        body { font-family: 'DejaVu Sans'; direction: rtl; text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; }
        .inflow { color: green; }
        .outflow { color: red; }
    </style>
</head>
<body>
    <h1>تقرير حركة الصندوق</h1>
    
    <div style="display: flex; justify-content: space-around; font-size: 18px; margin: 20px 0;">
        <div><strong>إيرادات:</strong> <span class="inflow">{{ number_format($totalIn, 2) }}</span></div>
        <div><strong>مصروفات:</strong> <span class="outflow">{{ number_format($totalOut, 2) }}</span></div>
        <div><strong>الرصيد:</strong> {{ number_format($balance, 2) }}</div>
    </div>

    <h2>الإيرادات</h2>
    <table>
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>النوع</th>
                <th>المبلغ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inflows as $inflow)
            <tr>
                <td>{{ $inflow->date }}</td>
                <td>{{ $inflow->type }}</td>
                <td class="inflow">{{ number_format($inflow->amount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>المصروفات</h2>
    <table>
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>النوع</th>
                <th>المبلغ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($outflows as $outflow)
            <tr>
                <td>{{ $outflow->date }}</td>
                <td>{{ $outflow->type }}</td>
                <td class="outflow">{{ number_format($outflow->amount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

