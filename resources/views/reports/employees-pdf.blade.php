<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>تقرير الموظفين</title>
    <style>
        body { font-family: 'DejaVu Sans'; direction: rtl; text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: right; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .stats { display: flex; justify-content: space-around; margin: 20px 0; }
    </style>
</head>
<body>
    <h1>تقرير الموظفين المالي</h1>
    
    <div class="stats">
        <div>إجمالي الرواتب: {{ number_format($totalSalaries, 2) }} ر.س</div>
        <div>عدد أيام الحضور: {{ $totalAttendance }}</div>
        <div>إجمالي السلف: {{ number_format($totalAdvances, 2) }} ر.س</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>الموظف</th>
                <th>الراتب الأساسي</th>
                <th>المكافآت</th>
                <th>الخصومات</th>
                <th>الصافي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payslips as $payslip)
            <tr>
                <td>{{ $payslip->employee->user->name }}</td>
                <td>{{ number_format($payslip->basic_salary, 2) }}</td>
                <td>{{ number_format($payslip->bonuses, 2) }}</td>
                <td>{{ number_format($payslip->deductions, 2) }}</td>
                <td>{{ number_format($payslip->net_salary, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

