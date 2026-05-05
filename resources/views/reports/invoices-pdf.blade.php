<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>تقرير الفواتير</title>
    <style>
        body { font-family: 'DejaVu Sans'; direction: rtl; text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: right; }
        th { background-color: #f2f2f2; }
        .status-paid { background-color: #d4edda; }
        .status-unpaid { background-color: #fff3cd; }
        .status-overdue { background-color: #f8d7da; }
    </style>
</head>
<body>
    <h1>تقرير الفواتير</h1>
    
    <div class="stats" style="display: flex; justify-content: space-around; margin: 20px 0;">
        <div>مدفوعة: {{ $paidCount }}</div>
        <div>غير مدفوعة: {{ $unpaidCount }}</div>
        <div>متأخرة: {{ $overdueCount }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>رقم</th>
                <th>العميل</th>
                <th>التاريخ</th>
                <th>الإجمالي</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $invoice)
            <tr class="status-{{ $invoice->status }}">
                <td>{{ $invoice->id }}</td>
                <td>{{ $invoice->customer->name }}</td>
                <td>{{ $invoice->created_at->format('Y-m-d') }}</td>
                <td>{{ number_format($invoice->total, 2) }}</td>
                <td>{{ $invoice->status == 'paid' ? 'مدفوعة' : ($invoice->status == 'unpaid' ? 'غير مدفوعة' : 'متأخرة') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

