@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">تقرير الموردين</h1>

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
                    <h5>عدد الموردين</h5>
                    <h3>{{ $suppliers->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>إجمالي التعاملات</h5>
                    <h3>{{ number_format($totalTransactions, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <canvas id="suppliersChart" height="100"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <a href="{{ route('reports.suppliers.export-pdf') }}" class="btn btn-danger">PDF</a>
                <a href="{{ route('reports.suppliers.export-excel') }}" class="btn btn-success">Excel</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>المورد</th>
                            <th>عدد التعاملات</th>
                            <th>إجمالي التوريد</th>
                            <th>المديونية</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $supplier)
                        <tr>
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->transactions_count }}</td>
                            <td>{{ number_format($supplier->total_supply, 2) }}</td>
                            <td>{{ number_format($supplier->debt, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">لا توجد بيانات</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $suppliers->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var ctx = document.getElementById('suppliersChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: [@foreach($topSuppliers as $s) '{{ $s->name }}', @endforeach],
        datasets: [{
            data: [@foreach($topSuppliers as $s) {{ $s->total }}, @endforeach],
        }]
    }
});
</script>
@endpush

