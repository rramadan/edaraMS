<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>مفردات الراتب</title>
    <style>
        @font-face {
            font-family: 'simpo';
            src: url('file:///{{ storage_path('fonts/simpo.ttf') }}') format('truetype');
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            direction: rtl;
            text-align: right;
            font-family: 'simpo', Arial, sans-serif;
        }
        
        body {
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            unicode-bidi: embed;
        }
        
        .container {
            width: 100%;
            padding: 30px;
            max-width: 100%;
            direction: rtl;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
            color: #000;
            direction: rtl;
            unicode-bidi: embed;
        }
        
        .header p {
            font-size: 11px;
            color: #666;
        }
        
        .info-section {
            margin-bottom: 25px;
            direction: rtl;
        }
        
        .info-section h3 {
            background-color: #f0f0f0;
            padding: 10px;
            font-size: 13px;
            margin-bottom: 10px;
            border-right: 4px solid #333;
            color: #000;
            direction: rtl;
            unicode-bidi: embed;
        }
        
        .info-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label, .info-value {
            display: table-cell;
            padding: 8px;
            border-bottom: 1px solid #ddd;
            direction: rtl;
        }
        
        .info-label {
            width: 40%;
            font-weight: bold;
            background-color: #f9f9f9;
            text-align: right;
            unicode-bidi: embed;
        }
        
        .info-value {
            width: 60%;
            text-align: left;
        }
        
        .table-summary {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            direction: rtl;
        }
        
        .table-summary th {
            background-color: #333;
            color: #fff;
            padding: 10px;
            text-align: right;
            font-weight: bold;
            border: 1px solid #333;
            direction: rtl;
            unicode-bidi: embed;
        }
        
        .table-summary td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
            direction: rtl;
        }
        
        .table-summary tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .summary-row {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 30px;
            border-top: 2px solid #333;
            padding-top: 15px;
            font-size: 11px;
            text-align: center;
            color: #666;
            direction: rtl;
            unicode-bidi: embed;
        }
        
        .net-salary {
            font-weight: bold;
            color: #005500;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>مفردات الراتب</h1>
            <p>Salary Slip</p>
        </div>

        <!-- Employee Information -->
        <div class="info-section">
            <h3>بيانات الموظف</h3>
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">اسم الموظف:</div>
                    <div class="info-value">{{ $payslip->employee?->name ?? '—' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">رقم الموظف:</div>
                    <div class="info-value">{{ $payslip->employee?->id ?? '—' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">المنصب:</div>
                    <div class="info-value">{{ $payslip->employee?->position ?? '—' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">القسم:</div>
                    <div class="info-value">{{ $payslip->employee?->department ?? '—' }}</div>
                </div>
            </div>
        </div>

        <!-- Period Information -->
        <div class="info-section">
            <h3>فترة الراتب</h3>
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">الشهر/السنة:</div>
                    <div class="info-value">{{ $payslip->month }}/{{ $payslip->year }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">حالة الراتب:</div>
                    <div class="info-value">
                        @if($payslip->status === 'draft')
                            مسودة
                        @elseif($payslip->status === 'approved')
                            معتمد
                        @elseif($payslip->status === 'paid')
                            مدفوع
                        @else
                            {{ $payslip->status }}
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Salary Details -->
        <div class="info-section">
            <h3>تفاصيل الراتب</h3>
            <table class="table-summary">
                <thead>
                    <tr>
                        <th>الوصف</th>
                        <th>المبلغ</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>الراتب الأساسي</td>
                        <td>{{ number_format($payslip->basic_salary, 2) }}</td>
                    </tr>
                    <tr>
                        <td>الإضافات والبدلات</td>
                        <td>{{ number_format($payslip->additions, 2) }}</td>
                    </tr>
                    <tr>
                        <td>العمولات</td>
                        <td>{{ number_format($payslip->commissions, 2) }}</td>
                    </tr>
                    <tr>
                        <td><strong>إجمالي المستحقات</strong></td>
                        <td><strong>{{ number_format($payslip->basic_salary + $payslip->additions + $payslip->commissions, 2) }}</strong></td>
                    </tr>
                    <tr>
                        <td>الخصومات</td>
                        <td>{{ number_format($payslip->deductions, 2) }}</td>
                    </tr>
                    <tr>
                        <td>خصم الغياب</td>
                        <td>{{ number_format($payslip->attendance_deduction, 2) }}</td>
                    </tr>
                    <tr>
                        <td>السلف المخصومة</td>
                        <td>{{ number_format($payslip->advances_deducted, 2) }}</td>
                    </tr>
                    <tr class="summary-row">
                        <td><strong>صافي الراتب</strong></td>
                        <td class="net-salary"><strong>{{ number_format($payslip->net_salary, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Notes -->
        @if($payslip->notes)
        <div class="info-section">
            <h3>ملاحظات</h3>
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-value">{{ $payslip->notes }}</div>
                </div>
            </div>
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p>تم إنشاء هذا المستند بتاريخ: {{ now()->format('Y-m-d H:i') }}</p>
            <p>هذا المستند يعتبر وثيقة رسمية للراتب ويجب الاحتفاظ به</p>
        </div>
    </div>
</body>
</html>
