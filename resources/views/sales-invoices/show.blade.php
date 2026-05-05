@extends('layouts.app')

@section('content')
<style>
    /* حل مشكلة العرض الكلي ومنع التمرير الأفقي */
    #printableInvoice { box-sizing: border-box; }
    html, body { overflow-x: hidden; width: 100%; }
    #printableInvoice * { color: #000 !important; }

    .invoice-header { background: #f8f9fa; border-radius: 10px; padding: 8px 10px; border-left: 5px solid #4a90d9; border-right: none; }
    .invoice-header .col-md-4 { padding-top: 4px; padding-bottom: 4px; }
    .invoice-header .mb-3 { margin-bottom: 0.25rem !important; }
    .invoice-header h4 { margin-bottom: 0.2rem; font-size: 1rem; }
    .invoice-header p { margin-bottom: 0; }
    .invoice-header .info-row { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.25rem; }
    .invoice-header .info-row .info-label { margin-bottom: 0; }
    .invoice-header .info-row .info-value, .invoice-header .info-row .badge { white-space: nowrap; }
    .info-label { color: #000; font-size: 0.82rem; margin-bottom: 0.2rem; }
    .info-value { font-weight: bold; color: #000; }
    .amount-card { border-radius: 1px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .compact-summary { padding: 0.8rem 0.9rem; margin-bottom: 1rem; }
    .compact-summary .row { margin: 0; }
    .compact-summary .col-md-4 { padding-left: 0.55rem; padding-right: 0.55rem; }
    .compact-summary .small { font-size: 0.78rem; }
    .compact-summary .h6 { font-size: 1rem; margin-bottom: 0; }
    .compact-summary small { display: block; margin-top: 0.3rem; }
    .table thead th { background-color: #f1f4f9; border-bottom: 2px solid #dee2e6; }
    
    /* Print Styles */
    @media print {
        /* إخفاء كل شيء في الصفحة */
        html, body { margin: 0 !important; padding: 0 !important; height: auto; width: 100%; }
        body * { visibility: hidden; }
        /* إظهار منطقة الفاتورة فقط ومحتوياتها */
        #printableInvoice, #printableInvoice * { visibility: visible; }
        #printableInvoice { position: absolute; left: 0; top: 0; width: 100%; border: none !important; }
        
        .no-print, .main-sidebar, .main-header, .navbar, .footer { display: none !important; }
        .container, .container-fluid { width: 100% !important; max-width: 100% !important; padding: 0 !important; margin: 0 !important; position: static !important; }
        .card-body { padding: 0 !important; }
        .invoice-header { border: 1px solid #ddd !important; background: #fff !important; margin-bottom: 20px !important; }
        .table-bordered th, .table-bordered td { border: 1px solid #000 !important; }
    }
    /* تنسيقات خاصة للمقاس الحراري 80 مم */
    @media print {
        body.thermal-80mm .row { margin-left: 0 !important; margin-right: 0 !important; }
        body.thermal-80mm .invoice-header { 
            flex-direction: column !important; 
            text-align: center !important; 
            border: none !important;
            border-bottom: 1px dashed #000 !important;
            padding: 1px 0 !important;
        }
        body.thermal-80mm .invoice-header .col-md-4 { 
            width: 100% !important; 
            border: none !important;
        } 
        body.thermal-80mm .table { font-size: 11px !important; width: 100% !important; border-collapse: collapse; }
        body.thermal-80mm .col-md-7, body.thermal-80mm .col-md-5 { 
            width: 100% !important;
            flex: 0 0 100% !important; 
            max-width: 100% !important;
        }
        body.thermal-80mm .alert { border: 1px solid #000 !important; margin-bottom: 10px !important; color: #000 !important; }
        body.thermal-80mm * { color: #000 !important; }
        .badge { color: #000 !important; }
        .text-muted { color: #000 !important; }
        .table { color: #000; }
        body.thermal-80mm .h6, body.thermal-80mm h5 { font-size: 14px !important; }
        /* إزالة الهوامش الزائدة في الورق الحراري */
        @page { margin: 0; }
    }
</style>

<div class="container">
    <!-- Actions Bar (Hidden in Print) -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h2 class="h4 mb-0"><i class="fas fa-file-invoice ml-2 text-primary"></i> فاتورة بيع رقم: {{ $salesInvoice->invoice_number }}</h2>
        </div>
        <div class="btn-group">
            <!-- تم إلغاء مقاس A4 وجعل الزر مخصصاً للطباعة الحرارية مباشرة -->
            <button class="btn btn-dark" onclick="printInvoice()">
                <i class="fas fa-print ml-1"></i> طباعة حرارية (80مم)
            </button>
            <a href="{{ route('sales-invoices.print', $salesInvoice) }}" class="btn btn-outline-info" target="_blank">
                <i class="fas fa-file-pdf ml-1"></i> نسخة الـ PDF
            </a>
            <a href="{{ route('sales-returns.create-from-invoice', $salesInvoice) }}" class="btn btn-warning" style="background-color: #ff9800; border-color: #ff9800; color: white;">
                <i class="fas fa-undo ml-1"></i> مرتجع
            </a>
            <a href="{{ route('sales-invoices.edit', $salesInvoice) }}" class="btn btn-primary">
                <i class="fas fa-edit ml-1"></i> تعديل
            </a>
            <a href="{{ route('sales-invoices.index') }}" class="btn btn-secondary">العودة</a>
        </div>
    </div>

    <div class="card shadow-sm" id="printableInvoice">
        <div class="card-body">
            <!-- Invoice Header Section -->
            <div class="row mb-3 invoice-header">
                <div class="col-md-4 border-right">
                    <div class="mb-3">
                        <h4 class="font-weight-bold">{{ Auth::user()->shop->name }}</h4>
                        <p class="text-muted small mb-0">{{ $salesInvoice->branch?->name }}</p>
                    </div>
                    <div class="info-row" style="text-align: center; justify-content: center;">
                        <div>
                            <div class="info-label">تاريخ الفاتورة:</div>
                            <div class="info-value">{{ $salesInvoice->created_at->format('Y-m-d h:i A') }}</div>
                        </div>
                    </div>
                    <div class="info-row" style="justify-content: center;">
                        <div>
                            <div class="info-label">العميل:</div>
                            <div class="info-value h6">{{ $salesInvoice->customer ? $salesInvoice->customer->name : 'عميل نقدي' }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 border-right">
                    <div class="info-row">
                        <div>
                            <div class="info-label">طريقة الدفع:</div>
                            <span class="badge badge-outline-dark border">
                                {{ $salesInvoice->payment_method == 'cash' ? 'نقدي' : ($salesInvoice->payment_method == 'electronic' ? 'إلكتروني' : 'آجل / تقسيط') }}
                            </span>
                        </div>
                        <div>
                            <div class="info-label">الموظف المسؤول:</div>
                            <div class="info-value small">{{ $salesInvoice->employee?->user?->name ?? 'غير محدد' }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-row">
                        <div>
                            <div class="info-label">حالة الفاتورة:</div>
                            <div>
                                @if($salesInvoice->status == 'pending')
                                    <span class="badge badge-pill badge-warning px-3 py-2 text-dark">بانتظار التأكيد</span>
                                @elseif($salesInvoice->status == 'paid')
                                    <span class="badge badge-pill badge-success px-3 py-2">مدفوعة بالكامل</span>
                                @elseif($salesInvoice->status == 'cancelled')
                                    <span class="badge badge-pill badge-danger px-3 py-2">ملغاة</span>
                                @else
                                    <span class="badge badge-pill badge-secondary px-3 py-2">{{ $salesInvoice->status }}</span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="info-label">نوع العملية:</div>
                            <div class="info-value text-uppercase">{{ in_array($salesInvoice->payment_method, ['cash', 'electronic']) ? 'بيع نقدي' : 'بيع آجل' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial Summary Box -->
            @if($salesInvoice->customer && $salesInvoice->payment_method == 'installment')
            <div class="alert alert-light border-warning mb-4">
                <div class="row text-center">
                    <div class="col-md-4 border border-dark d-flex justify-content-between align-items-center">
                        <div class="small text-muted">مديونية سابقة</div>
                        <div class="h6 mb-0">{{ number_format($salesInvoice->prior_debt, 2) }} ج.م</div>
                    </div>
                    <div class="col-md-4 border border-dark d-flex justify-content-between align-items-center">
                        <div class="small text-muted">المدفوع حالياً</div>
                        <div class="h6 mb-0 font-weight-bold">{{ number_format($salesInvoice->payment_amount + $salesInvoice->prior_debt_payment, 2) }} ج.م</div>
                        @if($salesInvoice->prior_debt_payment > 0)
                            <small class="d-block text-center">(شامل {{ number_format($salesInvoice->prior_debt_payment, 2) }} من القديم)</small>
                        @endif
                    </div>
                    <div class="col-md-4 border border-dark d-flex justify-content-between align-items-center">
                        <div class="small text-muted">إجمالي المديونية الحالية</div>
                        <div class="h6 mb-0 font-weight-bold">
                            {{ number_format($salesInvoice->prior_debt - $salesInvoice->prior_debt_payment + $salesInvoice->remaining_balance, 2) }} ج.م
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Items Table -->
            <h5 class="mb-3 font-weight-bold"><i class="fas fa-list ml-1"></i> محتويات الفاتورة</h5>
            <div class="table-responsive">
                <table class="table table-hover table-bordered text-center">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th class="text-left">المنتج / البيان</th>
                            <th style="width: 90px;">الوحدة</th>
                            <th style="width: 100px;">الكمية</th>
                            <th style="width: 150px;">السعر</th>
                            <th style="width: 150px;">الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalQty = 0; @endphp
                        @forelse($salesInvoice->items as $index => $item)
                            @php $totalQty += $item->quantity; @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="text-left font-weight-bold">{{ $item->inventory?->name ?? 'منتج غير متوفر' }}</td>
<td>
                                    @if($item->productUnit)
                                        {{ $item->productUnit->unit->name ?? $item->productUnit->unit_name ?? 'الوحدة الأساسية' }}
                                    @else
                                        {{ $item->inventory->unit ?? 'الوحدة الأساسية' }}
                                    @endif
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->price, 2) }}</td>
                                <td>{{ number_format($item->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-muted">لا توجد عناصر في هذه الفاتورة</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-light font-weight-bold">
                            <td colspan="3" class="text-left">المجموع الكلي للكميات</td>
                            <td>{{ $totalQty }}</td>
                            <td class="text-left">إجمالي المنتجات</td>
                            <td>{{ number_format($salesInvoice->items->sum('total'), 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Footer Summary -->
            <div class="row mt-4">
                <div class="col-md-7">
                    @if($salesInvoice->notes)
                        <div class="p-3 bg-light rounded" style="min-height: 100px;">
                            <h6 class="text-muted border-bottom pb-2">ملاحظات الفاتورة:</h6>
                            <p class="mb-0">{{ $salesInvoice->notes }}</p>
                        </div>
                    @endif
                </div>
                <div class="col-md-5">
                    <div class="card bg-light border-0">
                        <div class="card-body p-0">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="pr-3">الخصم الممنوح:</td>
                                    <td class="text-left pl-3 font-weight-bold">- {{ number_format($salesInvoice->discount, 2) }} ج.م</td>
                                </tr>
                                <tr>
                                    <td class="pr-3">الضريبة المضافة:</td>
                                    <td class="text-left pl-3 font-weight-bold">+ {{ number_format($salesInvoice->tax, 2) }} ج.م</td>
                                </tr>
                                <tr class="border-top" style="font-size: 1.2rem;">
                                    <td class="pr-3 font-weight-bold">الإجمالي النهائي:</td>
                                    <td class="text-left pl-3 font-weight-bold">{{ number_format($salesInvoice->total, 2) }} ج.م</td>
                                </tr>
                                
                                <tr class="border-top bg-white">
                                    <td class="pr-3 font-weight-bold">المبلغ المدفوع:</td>
                                    <td class="text-left pl-3 font-weight-bold">
                                        {{ in_array($salesInvoice->payment_method, ['cash', 'electronic']) ? number_format($salesInvoice->total, 2) : number_format($salesInvoice->payment_amount, 2) }} ج.م
                                    </td>
                                </tr>
                                
                                @if($salesInvoice->remaining_balance > 0)
                                <tr class="bg-white">
                                    <td class="pr-3 font-weight-bold">المتبقي (آجل):</td>
                                    <td class="text-left pl-3 font-weight-bold">{{ number_format($salesInvoice->remaining_balance, 2) }} ج.م</td>
                                </tr>
                                @endif

                                @if($salesInvoice->customer && $salesInvoice->payment_method == 'installment')
                                <tr class="border-top">
                                    <td class="pr-3 text-muted small">المديونية قبل هذه الفاتورة:</td>
                                    <td class="text-left pl-3 small">{{ number_format($salesInvoice->prior_debt, 2) }} ج.م</td>
                                </tr>
                                <tr class="bg-white border-top">
                                    <td class="pr-3 font-weight-bold ">إجمالي المديونية الكلية:</td>
                                    <td class="text-left pl-3 font-weight-bold">{{ number_format($salesInvoice->prior_debt - $salesInvoice->prior_debt_payment + $salesInvoice->remaining_balance, 2) }} ج.م</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer for Print -->
        <div class="mt-5 text-center d-none d-print-block">
            <hr>
            <p>شكراً لتعاملكم معنا - نأمل رؤيتكم مرة أخرى</p>
            <div class="small text-muted">نظام إدارة edaraMS - طبع في {{ date('Y-m-d H:i') }}</div>
            <div class="small text-muted">تصميم المهندس رمضان ممدوح :: 01029493005</div>
        </div>
    </div>
</div>

<script>
/**
 * تقوم الدالة بتطبيق تنسيق الـ 80 مم تلقائياً قبل الطباعة
 */
printInvoice();
function printInvoice() {
    document.body.classList.add('thermal-80mm');
    window.print();
    
    // تنظيف التنسيق بعد ظهور نافذة الطباعة للحفاظ على شكل الموقع
    setTimeout(() => { document.body.classList.remove('thermal-80mm'); }, 500);
}
</script>
@endsection
