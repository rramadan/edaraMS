@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">تقرير حركة الصندوق (Cash Flow)</h1>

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
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary mt-4 w-100">فلترة</button>
            </div>
        </div>
    </form>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center bg-success text-white">
                <div class="card-body">
                    <h5>إيرادات</h5>
                    <h3>{{ number_format($totalIn, 2) }} ج.م</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center bg-danger text-white">
                <div class="card-body">
                    <h5>مصروفات</h5>
                    <h3>{{ number_format($totalOut, 2) }} ج.م</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center bg-info text-white">
                <div class="card-body">
                    <h5>الرصيد</h5>
                    <h3>{{ number_format($balance, 2) }} ج.م</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <canvas id="cashFlowChart" height="100"></canvas>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>الإيرادات (القبض)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>التاريخ</th>
                                    <th>النوع</th>
                                    <th>المبلغ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inflows as $inflow)
                                <tr>
                                    <td>{{ $inflow->date }}</td>
                                    <td>{{ $inflow->type }}</td>
                                    <td>{{ number_format($inflow->amount, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>المصروفات (الصرف)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>التاريخ</th>
                                    <th>النوع</th>
                                    <th>المبلغ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($outflows as $outflow)
                                <tr>
                                    <td>{{ $outflow->date }}</td>
                                    <td>{{ $outflow->type }}</td>
                                    <td>{{ number_format($outflow->amount, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <div>
                <!--<a href="{{ route('reports.cash-flow.export-pdf') }}" class="btn btn-danger">PDF</a>-->
                <a href="{{ route('reports.cash-flow.export-excel') }}" class="btn btn-success">Excel</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var ctx = document.getElementById('cashFlowChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['إيرادات', 'مصروفات', 'صافي الرصيد'],
        datasets: [{
            label: 'القيمة (ج.م)',
            data: [{{ $totalIn ?? 0 }}, {{ $totalOut ?? 0 }}, {{ $balance ?? 0 }}],
            backgroundColor: ['#28a745', '#dc3545', '#17a2b8'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } }
    }
});
</script>
@endpush
