@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>كشف حساب العميل: {{ $customer->name }}</h3>
                    <div class="float-left">
                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-secondary">العودة</a>
                        <button onclick="window.print()" class="btn btn-primary">طباعة</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <strong>الرصيد الحالي:</strong> {{ number_format($customer->debt, 2) }} ج.م.
                        </div>
                        <div class="col-md-3">
                            <strong>الحد الائتماني:</strong> {{ number_format($customer->credit_limit, 2) }} ج.م.
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>التاريخ</th>
                                    <th>البيان</th>
                                    <th>مدين</th>
                                    <th>دائن</th>
                                    <th>الرصيد</th>
                                </tr>
                            </thead>
                            <tbody dir="rtl">
                                @forelse($transactions as $transaction)
                                    <tr class="{{ $transaction['type'] == 'payment' ? 'table-success' : 'table-danger' }}">
                                        <td>{{ $transaction['date']->format('Y-m-d H:i') }}</td>
                                        <td>{{ $transaction['description'] }}</td>
                                        <td>{{ number_format($transaction['debit'] ?? 0, 2) }}</td> 
                                        <td>{{ number_format($transaction['credit'] ?? 0, 2) }}</td>
                                        <td>{{ number_format($transaction['balance'] ?? 0, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">لا توجد حركات</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .btn { display: none; }
    .card-header { background: #f8f9fa !important; }
}
</style>
@endsection

