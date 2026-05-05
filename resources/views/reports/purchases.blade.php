@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">تقرير المشتريات</h1>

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
            <div class="col-md-3">
                <label>المورد</label>
                <select name="supplier_id" class="form-control">
                    <option value="">جميع الموردين</option>
                    @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary mt-4">فلترة</button>
            </div>
        </div>
    </form>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>إجمالي المشتريات</h5>
                    <h3>{{ number_format($totalPurchases, 2) }} ج.م</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>عدد أوامر الشراء</h5>
                    <h3>{{ $purchaseCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <canvas id="topSuppliersChart" height="100"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5>تفاصيل أوامر الشراء</h5>
            <div>
                <!--<a href="{{ route('reports.purchases.export-pdf', request()->query()) }}" class="btn btn-danger">PDF</a>-->
                <a href="{{ route('reports.purchases.export-excel', request()->query()) }}" class="btn btn-success">Excel</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>رقم الطلب</th>
                            <th>المورد</th>
                            <th>التاريخ</th>
                            <th>الإجمالي</th>
                            <th>المنتجات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($purchases as $purchase)
                        <tr>
                            <td>{{ $purchase->id }}</td>
                            <td>{{ $purchase->supplier->name }}</td>
                            <td>{{ $purchase->created_at->format('Y-m-d') }}</td>
                            <td>{{ number_format($purchase->total, 2) }}</td>
                            <td>
                                @foreach($purchase->items as $item)
                                    {{ $item->inventory->product_name }} ({{ $item->quantity }})
                                @endforeach
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">لا توجد بيانات</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $purchases->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var ctx = document.getElementById('topSuppliersChart').getContext('2d');
var chart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: [@foreach($topSuppliers as $supplier) '{{ $supplier->supplier->name }}', @endforeach],
        datasets: [{
            data: [@foreach($topSuppliers as $supplier) {{ $supplier->total }}, @endforeach],
            backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0']
        }]
    },
});
</script>
@endpush
