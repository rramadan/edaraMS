@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">تقرير العملاء</h1>

    <form method="GET" class="mb-4">
        <div class="row">
            <div class="col-md-3">
                <label>من تاريخ</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label>إلى تاريخ</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary mt-4 col-md-2">فلترة</button>
        </div>
    </form>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>أفضل العملاء</h5>
                    <h3>{{ $topCustomers->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>غير نشطين</h5>
                    <h3>{{ $inactiveCustomers->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <canvas id="topCustomersChart" height="100"></canvas>
        </div>
    </div>

    <ul class="nav nav-tabs" id="customerTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="top-tab" data-toggle="tab" href="#top" role="tab">أفضل العملاء</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="inactive-tab" data-toggle="tab" href="#inactive" role="tab">غير نشطين</a>
        </li>
    </ul>

    <div class="tab-content" id="customerTabsContent">
        <div class="tab-pane fade show active" id="top" role="tabpanel">
            <div class="card mt-3">
                <div class="card-header">
                    <div>
                        <!-- <a href="{{ route('reports.customers.export-pdf') }}" class="btn btn-danger">PDF</a> -->
                        <a href="{{ route('reports.customers.export-excel') }}" class="btn btn-success">Excel</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>العميل</th>
                                    <th>إجمالي المبيعات</th>
                                    <th>عدد الفواتير</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topCustomers as $customerData)
                                <tr>
                                    <td>{{ $customerData->customer->name ?? 'عميل مجهول' }}</td>
                                    <td>{{ number_format($customerData->total_sales, 2) }}</td>
                                    <td>{{ $customerData->invoice_count }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="inactive" role="tabpanel">
            <div class="card mt-3">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>العميل</th>
                                    <th>آخر نشاط</th>
                                    <th>رقم الهاتف</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inactiveCustomers as $customer)
                                <tr>
                                    <td>{{ $customer->name }}</td>
                                    <td>غير نشط منذ 6 أشهر</td>
                                    <td>{{ $customer->phone }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$('#customerTabs a').on('click', function (e) {
  e.preventDefault()
  $(this).tab('show')
})

var ctx = document.getElementById('topCustomersChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [@foreach($topCustomers as $c) '{{ $c->customer->name ?? 'عميل مجهول' }}', @endforeach],
        datasets: [{
            label: 'المبيعات',
            data: [@foreach($topCustomers as $c) {{ $c->total_sales }}, @endforeach],
            backgroundColor: 'rgba(54, 162, 235, 0.2)'
        }]
    },
});
</script>
@endpush
