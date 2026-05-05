@extends('layouts.app')

@section('title', 'عرض الفاتورة')
@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">فاتورة مشتريات #{{ $invoice->id }}</h2>
                    <p class="text-muted mb-0">تم الإنشاء في {{ $invoice->created_at->format('Y-m-d H:i') }}</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('invoices.index') }}" class="btn btn-secondary">العودة إلى القائمة</a>
                    <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning">تعديل</a>
                    <a href="{{ route('invoices.print', $invoice) }}" class="btn btn-info" target="_blank">طباعة</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title">بيانات الفاتورة</h5>
                    <div class="mb-3"><strong>المورد:</strong> {{ $invoice->supplier->name }}</div>
                    <div class="mb-3"><strong>الحالة:</strong> <span class="badge bg-{{ $invoice->status === 'paid' ? 'success' : ($invoice->status === 'overdue' ? 'danger' : 'warning') }}">{{ $invoice->status }}</span></div>
                    <div class="mb-3"><strong>تاريخ الاستحقاق:</strong> {{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '-' }}</div>
                    <div class="mb-3"><strong>تاريخ الإنشاء:</strong> {{ $invoice->created_at->format('Y-m-d') }}</div>
                    <div class="mb-3"><strong>رقم المورد:</strong> {{ $invoice->supplier->id }}</div>
                    @if($invoice->supplier->phone)
                        <div class="mb-3"><strong>هاتف المورد:</strong> {{ $invoice->supplier->phone }}</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title">الملخص المالي</h5>
                    <div class="d-flex justify-content-between mb-2"><span>إجمالي الفاتورة</span><strong>{{ number_format($invoice->total, 2) }}</strong></div>
                    <div class="d-flex justify-content-between mb-2"><span>المبلغ المدفوع</span><strong>{{ number_format($invoice->paid, 2) }}</strong></div>
                    <div class="d-flex justify-content-between mb-2"><span>المتبقي</span><strong>{{ number_format(max(0, $invoice->total - $invoice->paid), 2) }}</strong></div>
                    <div class="border-top mt-3 pt-3">
                        <div class="d-flex justify-content-between"><span>رصيد المورد الحالي</span><strong>{{ number_format($invoice->supplier->balance ?? 0, 2) }}</strong></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title">تفاصيل إضافية</h5>
                    <div class="mb-3"><strong>عدد المنتجات:</strong> {{ $invoice->items->count() }}</div>
                    <div class="mb-3"><strong>المدفوعات المحتملة:</strong> {{ number_format($invoice->total - $invoice->paid, 2) }}</div>
                    <div class="mb-3"><strong>الحالة العامة:</strong> {{ $invoice->status === 'paid' ? 'مسددة' : ($invoice->status === 'overdue' ? 'متأخرة' : 'معلقة') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title mb-4">المنتجات في الفاتورة</h5>

                    @if($invoice->items && $invoice->items->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th>المنتج</th>
                                        <th>الكمية</th>
                                        <th>السعر</th>
                                        <th>المجموع</th>
                                        <th>تاريخ الإنتاج</th>
                                        <th>تاريخ الصلاحية</th>
                                        <th>التشغيلة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invoice->items as $item)
                                        <tr>
                                            <td>{{ $item->inventory->product_name ?? 'غير معروف' }}</td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td class="text-end">{{ number_format($item->price, 2) }}</td>
                                            <td class="text-end">{{ number_format($item->total, 2) }}</td>
                                            <td class="text-center">{{ optional($item->batch)->production_date?->format('Y-m-d') ?? '-' }}</td>
                                            <td class="text-center">{{ optional($item->batch)->expiry_date?->format('Y-m-d') ?? '-' }}</td>
                                            <td class="text-center">{{ $item->batch->batch_number ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>إجمالي المنتجات:</strong></td>
                                        <td class="text-end"><strong>{{ number_format($invoice->items->sum('total'), 2) }}</strong></td>
                                        <td colspan="3"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">لا توجد منتجات مضافة لهذه الفاتورة.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
