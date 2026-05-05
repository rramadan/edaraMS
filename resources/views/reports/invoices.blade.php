@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">تقرير الفواتير</h1>

    <form method="GET" class="mb-4">
        <div class="row">
            <div class="col-md-2">
                <label>الحالة</label>
                <select name="status" class="form-control">
                    <option value="">جميع</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>مدفوعة</option>
                    <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>غير مدفوعة</option>
                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>متأخرة</option>
                </select>
            </div>
            <div class="col-md-2">
                <label>من تاريخ</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label>إلى تاريخ</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label>العميل</label>
                <select name="customer_id" class="form-control">
                    <option value="">جميع</option>
                    @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary mt-4">فلترة</button>
            </div>
        </div>
    </form>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center {{ $paidCount > 0 ? '' : 'border-danger' }}">
                <div class="card-body {{ $paidCount > 0 ? 'bg-success text-white' : 'bg-danger text-white' }}">
                    <h5>مدفوعة</h5>
                    <h3>{{ $paidCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body {{ $unpaidCount > 0 ? 'bg-warning text-dark' : '' }}">
                    <h5>غير مدفوعة</h5>
                    <h3>{{ $unpaidCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body bg-danger text-white">
                    <h5>متأخرة</h5>
                    <h3>{{ $overdueCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <canvas id="invoicesChart" height="100"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <!--<a href="{{ route('reports.invoices.export-pdf') }}" class="btn btn-danger">PDF</a>-->
                <a href="{{ route('reports.invoices.export-excel') }}" class="btn btn-success">Excel</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>رقم</th>
                            <th>العميل</th>
                            <th>التاريخ</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                            <th>المتأخر</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                        <tr class="{{ $invoice->status == 'overdue' ? 'table-danger' : ($invoice->status == 'unpaid' ? 'table-warning' : '') }}">
                            <td>{{ $invoice->id }}</td>
                            <td>{{ $invoice->customer->name ?? 'عميل غير محدد' }}</td>
                            <td>{{ $invoice->created_at->format('Y-m-d') }}</td>
                            <td>{{ number_format($invoice->total, 2) }}</td>
                            <td>
                            @php $status = $invoice->status ?? 'unknown'; @endphp
                                @if($status == 'paid')
                                <span class="badge bg-success">مدفوعة</span>
                                @elseif($status == 'unpaid')
                                <span class="badge bg-warning text-dark">غير مدفوعة</span>
                                @elseif($status == 'overdue')
                                <span class="badge bg-danger">متأخرة</span>
                                @else
                                <span class="badge bg-secondary">غير محدد</span>
                                @endif
                            </td>
                            <td>{{ $invoice->overdue_days ?? 0 }} يوم</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $invoices->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var ctx = document.getElementById('invoicesChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['مدفوعة', 'غير مدفوعة', 'متأخرة'],
        datasets: [{
            data: [{{ $paidCount }}, {{ $unpaidCount }}, {{ $overdueCount }}],
        }]
    }
});
</script>
@endpush
