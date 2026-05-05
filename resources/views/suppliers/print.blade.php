<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إيصال تحصيل نقدي</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .receipt {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .details {
            margin-bottom: 20px;
        }
        .details table {
            width: 100%;
            border-collapse: collapse;
        }
        .details th, .details td {
            padding: 10px;
            text-align: right;
            border-bottom: 1px solid #ddd;
        }
        .details th {
            background-color: #f9f9f9;
            font-weight: bold;
        }
        .amount {
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
            text-align: center;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #666;
        }
        @media print {
            body {
                background-color: white;
            }
            .receipt {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h1>إيصال تحصيل نقدي</h1>
            <p>رقم المورد: {{ $supplier->id }}</p>
        </div>

        <div class="details">
            <table>
                <tr>
                    <th>اسم المورد:</th>
                    <td>{{ $supplier->name }}</td>
                </tr>
                <tr>
                    <th>اسم الدافع:</th>
                    <td>{{ $payerName }}</td>
                </tr>
                <tr>
                    <th>المبلغ المحصل:</th>
                    <td>{{ number_format($collectedAmount, 2) }} جنيه</td>
                </tr>
                <tr>
                    <th>تاريخ التحصيل:</th>
                    <td>{{ $collectionDate }}</td>
                </tr>
                <tr>
                    <th>الفرع:</th>
                    <td>{{ $branchName }}</td>
                </tr>
                <tr>
                    <th>الموظف:</th>
                    <td>{{ $employeeName }}</td>
                </tr>
            </table>
        </div>

        <div class="amount">
            المبلغ: {{ number_format($collectedAmount, 2) }} جنيه مصري
        </div>

        <div class="footer">
            <p>شكراً لكم، نتمنى لكم يوماً سعيداً</p>
            <p>تم الطباعة في {{ now()->format('Y-m-d H:i:s') }}</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
