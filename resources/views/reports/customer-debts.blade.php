@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>تقرير مديونية العملاء</h4>
                    <a href="{{ route('reports.index') }}" class="btn btn-secondary">العودة</a>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>العميل</th>
                                <th>المديونية</th>
                                <th>الحد الائتماني</th>
                                <th>المتبقي من الحد</th>
                                <th>عدد الفواتير غير المسددة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customers as $customer)
                            <tr>
                                <td>{{ $customer->name }}</td>
                                <td><strong>{{ number_format($customer->debt, 2) }}</strong></td>
                                <td>{{ number_format($customer->credit_limit, 2) }}</td>
                                <td>
                                    @php $remainingLimit = $customer->credit_limit - $customer->debt @endphp
                                    <span class="badge {{ $remainingLimit < 0 ? 'bg-danger' : 'bg-success' }}">{{ number_format($remainingLimit, 2) }}</span>
                                </td>
                                <td>{{ $customer->getUnpaidInvoicesCount() }}</td>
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

