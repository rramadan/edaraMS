<!DOCTYPE html>
<html dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Payslip</title>
    <style>
        @font-face {
            font-family: 'DejaVu Sans';
            src: url('file:///{{ storage_path('fonts/DejaVuSans.ufm.json') }}');
        }
        
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11pt;
            margin: 0.5in;
            color: #000;
            direction: ltr;
        }
        
        .container {
            max-width: 7.5in;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 0.3in;
            margin-bottom: 0.4in;
        }
        
        .header h1 {
            margin: 0;
            font-size: 18pt;
            font-weight: bold;
        }
        
        .header p {
            margin: 0;
            font-size: 10pt;
        }
        
        .section {
            margin-bottom: 0.3in;
        }
        
        .section-title {
            background: #ddd;
            padding: 0.08in 0.1in;
            font-weight: bold;
            font-size: 11pt;
            margin-bottom: 0.1in;
            border-left: 3px solid #000;
        }
        
        .row {
            display: flex;
            margin-bottom: 0.08in;
            padding: 0.08in 0;
            border-bottom: 1px solid #ddd;
            gap: 0.1in;
        }
        
        .row-label {
            font-weight: bold;
            width: 2in;
            flex-shrink: 0;
        }
        
        .row-value {
            flex: 1;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        table.details {
            border: 1px solid #999;
            margin-top: 0.1in;
        }
        
        table thead {
            background: #333;
            color: white;
        }
        
        table th {
            padding: 0.08in;
            text-align: left;
            border: 1px solid #333;
            font-weight: bold;
        }
        
        table td {
            padding: 0.08in;
            border: 1px solid #ddd;
            text-align: left;
        }
        
        table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        table tbody tr.total {
            background: #ddd;
            font-weight: bold;
        }
        
        table tbody tr.net {
            background: #ddd;
            font-weight: bold;
        }
        
        .net-amount {
            color: #008000;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 0.3in;
            border-top: 2px solid #000;
            padding-top: 0.15in;
            text-align: center;
            font-size: 10pt;
            color: #666;
        }
        
        @page {
            margin: 0.5in;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Salary Slip</h1>
            <p>Arabic: مفردات الراتب</p>
        </div>

        <!-- Employee Section -->
        <div class="section">
            <div class="section-title">Employee Information</div>
            <div class="row">
                <div class="row-label">Name:</div>
                <div class="row-value">{{ $employee_name }}</div>
            </div>
            <div class="row">
                <div class="row-label">ID:</div>
                <div class="row-value">{{ $employee_id }}</div>
            </div>
            <div class="row">
                <div class="row-label">Position:</div>
                <div class="row-value">{{ $employee_position }}</div>
            </div>
            <div class="row">
                <div class="row-label">Department:</div>
                <div class="row-value">{{ $employee_department }}</div>
            </div>
        </div>

        <!-- Salary Period -->
        <div class="section">
            <div class="section-title">Salary Period</div>
            <div class="row">
                <div class="row-label">Month/Year:</div>
                <div class="row-value">{{ $payslip->month }} / {{ $payslip->year }}</div>
            </div>
            <div class="row">
                <div class="row-label">Status:</div>
                <div class="row-value">
                    @if($payslip->status === 'draft')
                        Draft
                    @elseif($payslip->status === 'approved')
                        Approved
                    @elseif($payslip->status === 'paid')
                        Paid
                    @else
                        {{ $payslip->status }}
                    @endif
                </div>
            </div>
        </div>

        <!-- Salary Details -->
        <div class="section">
            <div class="section-title">Salary Details</div>
            <table class="details">
                <thead>
                    <tr>
                        <th style="width: 65%;">Item</th>
                        <th style="width: 35%;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Basic Salary</td>
                        <td>{{ number_format($payslip->basic_salary, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Additions</td>
                        <td>{{ number_format($payslip->additions, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Commissions</td>
                        <td>{{ number_format($payslip->commissions, 2) }}</td>
                    </tr>
                    <tr class="total">
                        <td>Total Earnings</td>
                        <td>{{ number_format($payslip->basic_salary + $payslip->additions + $payslip->commissions, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Deductions</td>
                        <td>{{ number_format($payslip->deductions, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Attendance Deduction</td>
                        <td>{{ number_format($payslip->attendance_deduction, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Advances</td>
                        <td>{{ number_format($payslip->advances_deducted, 2) }}</td>
                    </tr>
                    <tr class="net">
                        <td>Net Salary</td>
                        <td class="net-amount">{{ number_format($payslip->net_salary, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($payslip->notes)
        <div class="section">
            <div class="section-title">Notes</div>
            <div class="row">
                <div class="row-value">{{ $payslip->notes }}</div>
            </div>
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p>Generated: {{ now()->format('d/m/Y H:i') }} | Official Salary Document</p>
        </div>
    </div>
</body>
</html>
