@extends("layouts.app")

@section("content")
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>تفاصيل المورد</h2>
                <div>
                    <a href="{{ route("suppliers.edit", $supplier->id) }}" class="btn btn-primary">تعديل</a>
                    <a href="{{ route("suppliers.index") }}" class="btn btn-secondary">رجوع</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">المعلومات الاساسية</div>
                <div class="card-body">
                    <p><strong>الاسم:</strong> {{ $supplier->name }}</p>
                    <p><strong>الهاتف:</strong> {{ $supplier->phone ?? "غير متوفر" }}</p>
                    <p><strong>البريد الاكتروني:</strong> {{ $supplier->email ?? "غير متوفر" }}</p>
                    <p><strong>العنوان:</strong> {{ $supplier->address ?? "غير متوفر" }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-header bg-success text-white">حالة المديونية</div>
                <div class="card-body">
                    <p><strong>إجمالي المشتريات:</strong> {{ number_format($totalPurchases, 2) }} ج.م</p>
                    <p><strong>إجمالي المدفوع بالفواتير:</strong> {{ number_format($totalPaid, 2) }} ج.م</p>
                    <p><strong>إجمالي التحصيلات النقدية:</strong> {{ number_format($totalCashCollections, 2) }} ج.م</p>
                    <hr>
                    <p class="{{ $netDebt > 0 ? 'text-danger' : ($netDebt < 0 ? 'text-success' : 'text-dark') }}">
                        <strong>الرصيد الحالي:</strong> {{ number_format($netDebt, 2) }} ج.م
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-info">
                <div class="card-header bg-info text-white">البيانات البنكية</div>
                <div class="card-body">
                    @if($bankAccounts->count() > 0)
                        @foreach($bankAccounts as $bank)
                            <p><strong>البنك:</strong> {{ $bank->bank_name }}</p>
                            <p><strong>الفرع:</strong> {{ $bank->branch_name }}</p>
                            <p><strong>رقم الحساب:</strong> {{ $bank->account_number }}</p>
                            <p><strong>IBAN:</strong> {{ $bank->iban }}</p>
                        @endforeach
                    @else
                        <p class="text-muted">لا توجد بيانات بنكية مسجلة</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>الفواتير</span>
                    <div class="btn-group" role="group" aria-label="supplier actions">
                        <a href="{{ route('suppliers.cash-collections', $supplier->id) }}" class="btn btn-primary btn-sm">عرض التحصيلات النقدية</a>
                        <a href="{{ route('suppliers.add-cash-collection', $supplier->id) }}" class="btn btn-success btn-sm">اضافة تحصيل نقدي</a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>التاريخ</th>
                                <th>المبلغ الاجمالي</th>
                                <th>المدفوع</th>
                                <th>المتبقي</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoices as $invoice)
                                <tr>
                                    <td>{{ $invoice->id }}</td>
                                    <td>{{ $invoice->created_at->format("Y-m-d") }}</td>
                                    <td>{{ number_format($invoice->total, 2) }} ج.م</td>
                                    <td>{{ number_format($invoice->paid, 2) }} ج.م</td>
                                    <td>{{ number_format($invoice->total - $invoice->paid, 2) }} ج.م</td>
                                    <td>
                                        @if($invoice->status == "paid")
                                            <span class="badge badge-success">مدفوع</span>
                                        @else
                                            <span class="badge badge-danger">غير مدفوع</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">لا توجد فواتير</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    {{ $invoices->links() }}
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>آخر التحصيلات النقدية</span>
                    <a href="{{ route('suppliers.cash-collections', $supplier->id) }}" class="btn btn-secondary btn-sm">عرض جميع التحصيلات</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>المبلغ</th>
                                    <th>اسم المخرج</th>
                                    <th>تاريخ التحصيل</th>
                                    <th>الفرع</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cashCollections as $collection)
                                    <tr>
                                        <td>{{ $collection->id }}</td>
                                        <td>{{ number_format($collection->amount, 2) }} ج.م</td>
                                        <td>{{ $collection->payer_name }}</td>
                                        <td>{{ $collection->collection_date }}</td>
                                        <td>{{ optional($collection->branch)->name ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">لا توجد تحصيلات نقدية حديثة</td>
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
@endsection
