<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إيصال تحصيل نقدي - {{ $customer->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0px; }
        .header { text-align: center; margin-bottom: 5px; }
        .receipt-details { margin-bottom: 20px; }
        .receipt-details table { width: 100%; border-collapse: collapse; }
        .receipt-details td { padding: 0px; }
        .totals { margin-top: 20px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>إيصال تحصيل نقدي</h1>
        <p>تاريخ الطباعة: {{ now()->format('Y-m-d H:i') }}</p>
    </div>

    <div class="receipt-details">
        <table>
            <tr>
                <td><strong>العميل:</strong> {{ $customer->name }}</td>
                <td><strong>الهاتف:</strong> {{ $customer->phone ?: 'غير محدد' }}</td>
            </tr>
            <tr>
                <td><strong>البريد الإلكتروني:</strong> {{ $customer->email ?: 'غير محدد' }}</td>
                <td><strong>العنوان:</strong> {{ $customer->address ?: 'غير محدد' }}</td>
            </tr>
            <tr>
                <td><strong>اسم الدافع:</strong> {{ $payerName }}</td>
                <td><strong>الفرع:</strong> {{ $branchName }}</td>
            </tr>
            <tr>
                <td><strong>الموظف:</strong> {{ $employeeName }}</td>
                <td><strong>تاريخ التحصيل:</strong> {{ $collectionDate }}</td>
            </tr>
        </table>
    </div>

    <div class="totals">
        <p><strong>المبلغ المحصل:</strong> {{ number_format($collectedAmount, 2) }}</p>
        <p><strong>المديونية الحالية:</strong> {{ number_format($customer->balance, 2) }}</p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
