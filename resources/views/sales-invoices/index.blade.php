@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>إدارة فواتير البيع</h4>
                    <a href="{{ route('sales-invoices.create') }}" class="btn btn-primary">إضافة فاتورة بيع جديدة</a>
                </div>
                <div class="card-body">
                    <!-- Search Form -->
                    <form method="GET" action="{{ route('sales-invoices.index') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" name="search_invoice_number" class="form-control" placeholder="رقم الفاتورة" value="{{ request('search_invoice_number') }}">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="search_employee" class="form-control" list="employees_list" placeholder="اختر الموظف أو ابحث" value="{{ request('search_employee') }}">
                                <datalist id="employees_list">
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->user->name }}"></option>
                                    @endforeach
                                </datalist>
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="search_date" class="form-control" value="{{ request('search_date', date('Y-m-d')) }}">
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary">بحث</button>
                                <a href="{{ route('sales-invoices.index') }}" class="btn btn-secondary">إعادة تعيين</a>
                            </div>
                        </div>
                    </form>

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>رقم الفاتورة</th>
                                <th>الفرع</th>
                                <th>الموظف</th>
                                <th>العميل</th>
                                <th>الإجمالي</th>
                                <th>طريقة الدفع</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($salesInvoices as $invoice)
                                <tr>
                                    <td>{{ $invoice->invoice_number }}</td>
                                    <td>{{ $invoice->branch->name }}</td>
                                    <td>{{ $invoice->employee->user->name }}</td>
                                    <td>{{ $invoice->customer ? $invoice->customer->name : 'بدون عميل' }}</td>
                                    <td>{{ number_format($invoice->total, 2) }}</td>
                                    <td>{{ $invoice->payment_method == 'cash' ? 'نقدي' : 'إلكتروني' }}</td>
                                    <td>
                                        @if($invoice->status == 'pending')
                                            <span class="badge badge-warning">معلق</span>
                                        @elseif($invoice->status == 'paid')
                                            <span class="badge badge-success">مدفوع</span>
                                        @elseif($invoice->status == 'cancelled')
                                            <span class="badge badge-danger">ملغي</span>
                                        @else
                                            <span class="badge badge-secondary">{{ $invoice->status }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $invoice->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <a href="{{ route('sales-invoices.show', $invoice) }}" class="btn btn-info btn-sm">عرض</a>
                                        <a href="{{ route('sales-invoices.edit', $invoice) }}" class="btn btn-warning btn-sm">تعديل</a>
                                        <a href="{{ route('sales-invoices.print', $invoice) }}" class="btn btn-secondary btn-sm" target="_blank">طباعة</a>
                                        <a href="{{ route('sales-returns.create-from-invoice', $invoice) }}" class="btn btn-sm" style="background-color: #ff9800; color: white; border-color: #ff9800;" title="إنشاء مرتجع">
                                            <i class="fas fa-undo"></i> مرتجع
                                        </a>
                                        <form action="{{ route('sales-invoices.destroy', $invoice) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذه الفاتورة؟')">حذف</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">لا توجد فواتير بيع</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
                        <div class="mb-2 mb-md-0 text-muted small">
                            عرض {{ $salesInvoices->firstItem() ?? 0 }} - {{ $salesInvoices->lastItem() ?? 0 }} من {{ $salesInvoices->total() }} فاتورة
                        </div>
                        <nav>
                            {{ $salesInvoices->links('pagination::bootstrap-4') }}
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
