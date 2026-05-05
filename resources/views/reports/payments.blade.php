@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>تقرير المدفوعات</h4>
                    <a href="{{ route('reports.index') }}" class="btn btn-secondary">العودة</a>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>التاريخ</th>
                                <th>العميل</th>
                                <th>المبلغ</th>
                                <th>طريقة الدفع</th>
                                <th>الملاحظات</th>
                                <th>رقم الفاتورة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                            <tr>
                                <td>{{ $payment->collection_date }}</td>
                                <td>{{ $payment->payer_name }}</td>
                                <td><strong>{{ number_format($payment->amount, 2) }}</strong></td>
                                <td>{{ $payment->payment_method == 'cash' ? 'نقدي' : 'إلكتروني' }}</td>
                                <td>{{ $payment->notes }}</td>
                                <td>{{ $payment->invoice_number ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

