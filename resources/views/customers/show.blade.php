@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">تفاصيل العميل: {{ $customer->name }}</h3>
                    <div class="float-right">
                        <a href="{{ route('customers.cash-collections', $customer) }}" class="btn btn-info">عرض التحصيلات النقدية</a>
                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">تعديل</a>
                        <a href="{{ route('customers.index') }}" class="btn btn-secondary">العودة</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>معلومات العميل</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th>الاسم:</th>
                                    <td>{{ $customer->name }}</td>
                                </tr>
                                <tr>
                                    <th>الهاتف:</th>
                                    <td>{{ $customer->phone ?: 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <th>البريد الإلكتروني:</th>
                                    <td>{{ $customer->email ?: 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <th>العنوان:</th>
                                    <td>{{ $customer->address ?: 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <th>المديونية:</th>
                                    <td>{{ number_format($customer->balance, 2) }}</td>
                                </tr>
                                @if($customer->balance > 0)
                                <tr>
                                    <th>تحصيل نقدى:</th>
                                    <td>
                                        <form action="{{ route('customers.print-cash-collection-form', $customer) }}" method="POST" target="_blank" style="display: inline;">
                                            @csrf
                                            <div class="form-group" style="max-width: 300px;">
                                                <input type="number" name="collected_amount" class="form-control mb-2" placeholder="المبلغ المحصل" step="0.01" min="0.01" max="{{ $customer->balance }}" required>
                                                <input type="text" name="payer_name" class="form-control mb-2" placeholder="اسم الدافع" value="{{ $customer->name }}" required>
                                                <button type="submit" class="btn btn-success">طباعة إيصال تحصيل نقدي</button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <hr>

                    <h5>فواتير البيع</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>رقم الفاتورة</th>
                                    <th>المبلغ الإجمالي</th>
                                    <th>المدفوع</th>
                                    <th>المتبقي</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($invoices as $invoice)
                                    <tr>
                                        <td>{{ $invoice->id }}</td>
                                        <td>{{ number_format($invoice->total, 2) }}</td>
                                        <td>{{ number_format($invoice->payment_amount, 2) }}</td>
                                        <td>{{ number_format($invoice->total - $invoice->payment_amount, 2) }}</td>
                                        <td>
                                            @if($invoice->status == 'pending')
                                                <span class="badge bg-warning text-dark">معلق</span>
                                            @elseif($invoice->status == 'paid')
                                                <span class="badge bg-success">مدفوع</span>
                                            @elseif($invoice->status == 'overdue')
                                                <span class="badge bg-danger">متأخر</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $invoice->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('sales-invoices.show', $invoice) }}" class="btn btn-sm btn-info">عرض</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">لا توجد فواتير</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $invoices->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
