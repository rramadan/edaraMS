مش@extends('layouts.app')

@section('title', 'مشتريات وتحصيلات العملاء')
@section('header-title', 'مشتريات وتحصيلات العملاء')
@section('header-subtitle', 'تقرير شامل لمشتريات وتحصيلات العملاء خلال الفترة المحددة')

@section('content')
<style>
@media print {
    @page {
        size: A4 landscape; /* للطباعة على A4 في وضع أفقي للجداول الواسعة */
        margin: 0.5cm; /* هوامش صغيرة */
    }
    body {
        font-size: 10px; /* تقليل حجم الخط لتناسب الصفحة */
        line-height: 1.2;
    }
    .table {
        font-size: 9px; /* حجم خط أصغر للجداول */
        width: 100%;
        margin-bottom: 10px;
    }
    .table th, .table td {
        padding: 4px; /* تقليل الحشو لتوفير المساحة */
        word-wrap: break-word;
    }
    .card {
        margin-bottom: 10px;
        page-break-inside: avoid; /* تجنب قطع البطاقات بين الصفحات */
    }
    .no-print {
        display: none !important;
    }
    .print-show {
        display: block !important;
    }
    .collapse {
        display: block !important;
    }
    /* إذا كان العرض 80 سم مطلوبًا، يمكن تغيير size إلى: size: 80cm auto; لكن landscape أفضل للجداول */
}
</style>
<div class="container">
    <!-- Filters -->
    <div class="card mb-4 no-print">
        <div class="card-header">
            <h5>تصفية التقرير</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="start_date" class="form-label">تاريخ البداية</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <label for="end_date" class="form-label">تاريخ النهاية</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <label for="branch_id" class="form-label">الفرع</label>
                    <select class="form-select" id="branch_id" name="branch_id">
                        <option value="">جميع الفروع</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="payment_method" class="form-label">طريقة الدفع</label>
                    <select class="form-select" id="payment_method" name="payment_method">
                        <option value="">جميع الطرق</option>
                        <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>نقدي</option>
                        <option value="card" {{ request('payment_method') == 'card' ? 'selected' : '' }}>بطاقة</option>
                        <option value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>تحويل بنكي</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="customer_id" class="form-label">عميل محدد</label>
                    <select class="form-select" id="customer_id" name="customer_id">
                        <option value="">جميع العملاء</option>
                        @foreach($allCustomers as $customer)
                            <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="search" class="form-label">البحث بالاسم أو رقم الهاتف</label>
                    <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">تطبيق التصفية</button>
                    <a href="{{ route('reports.customer-purchases-collections') }}" class="btn btn-secondary">إعادة تعيين</a>
                    @if(request('customer_id'))
                        <!--<a href="{{ route('reports.customer-purchases-collections.export-pdf', request()->query()) }}" class="btn btn-danger">طباعة PDF</a>-->
                        <a href="{{ route('reports.customer-purchases-collections.export-excel', request()->query()) }}" class="btn btn-success">طباعة Excel</a>
                    @else
                        <!--<a href="{{ route('reports.customer-purchases-collections.export-pdf', request()->query()) }}" class="btn btn-danger">تصدير PDF</a>-->
                        <a href="{{ route('reports.customer-purchases-collections.export-excel', request()->query()) }}" class="btn btn-success">تصدير Excel</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-primary">{{ number_format($totalCustomers) }}</h5>
                    <p class="card-text">عدد العملاء</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-success">{{ number_format($totalAllPurchases, 2) }}</h5>
                    <p class="card-text">إجمالي المشتريات</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-info">{{ number_format($totalAllCollections, 2) }}</h5>
                    <p class="card-text">إجمالي التحصيلات</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title {{ $totalOutstandingBalance >= 0 ? 'text-danger' : 'text-success' }}">{{ number_format($totalOutstandingBalance, 2) }}</h5>
                    <p class="card-text">الرصيد المستحق</p>
                </div>
            </div>
        </div>
    </div>

    @if(request('customer_id') && $customers->count() == 1)
        @php $selectedCustomer = $customers->first(); @endphp
        <!-- Customer Details -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>تفاصيل العميل: {{ $selectedCustomer['customer']->name }}</h5>
                <button class="btn btn-primary" onclick="window.print()">طباعة</button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>رقم الهاتف:</strong> {{ $selectedCustomer['customer']->phone ?? 'غير محدد' }}</p>
                        <p><strong>عدد الفواتير:</strong> {{ $selectedCustomer['total_invoices'] }}</p>
                        <p><strong>إجمالي المشتريات:</strong> {{ number_format($selectedCustomer['total_purchases'], 2) }}</p>
                        <p><strong>إجمالي الخصومات:</strong> {{ number_format($selectedCustomer['total_discounts'], 2) }}</p>
                        <p><strong>صافي المبيعات:</strong> {{ number_format($selectedCustomer['net_sales'], 2) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>إجمالي التحصيلات:</strong> {{ number_format($selectedCustomer['total_collected'], 2) }}</p>
                        <p><strong>الرصيد:</strong> <span class="{{ $selectedCustomer['balance_status'] == 'debtor' ? 'text-danger' : ($selectedCustomer['balance_status'] == 'creditor' ? 'text-success' : 'text-muted') }}">{{ number_format($selectedCustomer['balance'], 2) }}</span></p>
                        <!--<p><strong>متوسط قيمة الفاتورة:</strong> {{ number_format($selectedCustomer['average_invoice_value'], 2) }}</p>-->
                        <p><strong>آخر شراء:</strong> {{ $selectedCustomer['last_purchase_date'] ? $selectedCustomer['last_purchase_date']->format('Y-m-d') : 'لا توجد' }}</p>
                        <p><strong>آخر تحصيل:</strong> {{ $selectedCustomer['last_collection_date'] ? $selectedCustomer['last_collection_date']->format('Y-m-d') : 'لا توجد' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Invoices Table -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>فواتير العميل</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>رقم الفاتورة</th>
                                <th>تاريخ الفاتورة</th>
                                <th>الفرع</th>
                                <th>إجمالي الفاتورة</th>
                                <th>الخصم</th>
                                <th>الضريبة</th>
                                <th>صافي الفاتورة</th>
                                <th>طريقة الدفع</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($selectedCustomer['customer']->invoices as $invoice)
                                <tr>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#invoice-items-{{ $invoice->id }}" aria-expanded="false" aria-controls="invoice-items-{{ $invoice->id }}">
                                            {{ $invoice->id }}
                                        </button>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($invoice->created_at)->format('Y-m-d') }}</td>
                                    <td>{{ $invoice->branch->name ?? 'غير محدد' }}</td>
                                    <td>{{ number_format($invoice->total, 2) }}</td>
                                    <td>{{ number_format($invoice->discount, 2) }}</td>
                                    <td>{{ number_format($invoice->tax, 2) }}</td>
                                    <td>{{ number_format($invoice->total - $invoice->discount + $invoice->tax, 2) }}</td>
                                    <td>{{ $invoice->payment_method == 'cash' ? 'نقدي' : ($invoice->payment_method == 'card' ? 'بطاقة' : 'تحويل بنكي') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="8" class="p-0">
                                        <div class="collapse" id="invoice-items-{{ $invoice->id }}">
                                            <div class="card card-body m-2">
                                                <h6>محتويات الفاتورة</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>المنتج</th>
                                                                <th>الكمية</th>
                                                                <th>السعر</th>
                                                                <th>الإجمالي</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($invoice->items as $item)
                                                                <tr>
                                                                    <td>{{ $item->inventory->name ?? 'غير محدد' }}</td>
                                                                    <td>{{ $item->quantity }}</td>
                                                                    <td>{{ number_format($item->price, 2) }}</td>
                                                                    <td>{{ number_format($item->total, 2) }}</td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="4" class="text-center">لا توجد عناصر لهذه الفاتورة</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">لا توجد فواتير لهذا العميل في هذه الفترة</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Collections Table -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>تحصيلات العميل</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>تاريخ التحصيل</th>
                                <th>المبلغ</th>
                                <th>طريقة التحصيل</th>
                                <th>ملاحظات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($selectedCustomer['customer']->cashCollections as $collection)
                                <tr>
                                    <td>{{ $collection->collection_date->format('Y-m-d') }}</td>
                                    <td>{{ number_format($collection->amount, 2) }}</td>
                                    <td>{{ $collection->collection_method == 'cash' ? 'نقدي' : ($collection->collection_method == 'bank_transfer' ? 'تحويل بنكي' : 'أخرى') }}</td>
                                    <td>{{ $collection->notes ?? 'لا توجد' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">لا توجد تحصيلات لهذا العميل في هذه الفترة</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <!-- Chart -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>مقارنة المشتريات بالتحصيلات</h5>
            </div>
            <div class="card-body">
                <canvas id="purchasesCollectionsChart" width="400" height="200" style="background-color: #1a1a2e; border-radius: 10px;"></canvas>
            </div>
        </div>

        @push('scripts')
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('purchasesCollectionsChart').getContext('2d');
            const purchasesCollectionsChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['المشتريات', 'التحصيلات'],
                    datasets: [{
                        label: 'المبلغ (جنيه)',
                        data: [{{ $totalAllPurchases }}, {{ $totalAllCollections }}],
                        backgroundColor: [
                            'rgba(0, 212, 255, 0.8)',
                            'rgba(0, 212, 255, 0.8)',
                        ],
                        borderColor: [
                            'rgba(0, 212, 255, 1)',
                            'rgba(0, 212, 255, 1)',
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: '#ffffff'
                            },
                            grid: {
                                color: 'rgba(0, 212, 255, 0.2)'
                            }
                        },
                        x: {
                            ticks: {
                                color: '#ffffff'
                            },
                            grid: {
                                color: 'rgba(0, 212, 255, 0.2)'
                            }
                        }
                    }
                }
            });
        });
        </script>
        @endpush

        <!-- Customers Table -->
    <div class="card">
        <div class="card-header">
            <h5>تفاصيل العملاء</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>اسم العميل</th>
                            <th>رقم الهاتف</th>
                            <th>عدد الفواتير</th>
                            <th>إجمالي المشتريات</th>
                            <th>إجمالي الخصومات</th>
                            <th>صافي المبيعات</th>
                            <th>إجمالي التحصيلات</th>
                            <th>الرصيد</th>
                            <th>متوسط قيمة الفاتورة</th>
                            <th>آخر شراء</th>
                            <th>آخر تحصيل</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customerData)
                            <tr>
                                <td>{{ $customerData['customer']->name }}</td>
                                <td>{{ $customerData['customer']->phone ?? 'غير محدد' }}</td>
                                <td>{{ $customerData['total_invoices'] }}</td>
                                <td>{{ number_format($customerData['total_purchases'], 2) }}</td>
                                <td>{{ number_format($customerData['total_discounts'], 2) }}</td>
                                <td>{{ number_format($customerData['net_sales'], 2) }}</td>
                                <td>{{ number_format($customerData['total_collected'], 2) }}</td>
                                <td class="{{ $customerData['balance_status'] == 'debtor' ? 'text-danger' : ($customerData['balance_status'] == 'creditor' ? 'text-success' : 'text-muted') }}">
                                    {{ number_format($customerData['balance'], 2) }}
                                </td>
                                <td>{{ number_format($customerData['average_invoice_value'], 2) }}</td>
                                <td>{{ $customerData['last_purchase_date'] ? $customerData['last_purchase_date']->format('Y-m-d') : 'لا توجد' }}</td>
                                <td>{{ $customerData['last_collection_date'] ? $customerData['last_collection_date']->format('Y-m-d') : 'لا توجد' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center">لا توجد بيانات للعملاء في هذه الفترة</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endif

@endsection
