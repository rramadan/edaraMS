@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">تقرير المصروفات</h1>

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
                <label>نوع المصروف</label>
                <select name="category_id" class="form-control">
                    <option value="">جميع الأنواع</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name_ar }}</option>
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
                    <h5>إجمالي المصروفات</h5>
                    <h3>{{ number_format($totalExpenses, 2) }}ج.م</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>عدد المصروفات</h5>
                    <h3>{{ $expenses->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <canvas id="expensesChart" height="100"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <!--<a href="{{ route('reports.expenses.export-pdf') }}" class="btn btn-danger">PDF</a>-->
                 
                <a href="{{ route('reports.expenses.export-excel') }}" class="btn btn-success">Excel</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>المبلغ</th>
                            <th>الوصف</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                        <tr>
                            <td>{{ $expense->date->format('Y-m-d') }}</td>
                            <td>{{ $expense->category->name }}</td>
                            <td>{{ number_format($expense->amount, 2) }}</td>
                            <td>{{ $expense->description }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">لا توجد بيانات</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $expenses->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var ctx = document.getElementById('expensesChart').getContext('2d');
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: [@foreach($categories as $cat) '{{ $cat->name }}', @endforeach],
        datasets: [{
            data: [@foreach($categoryTotals as $total) {{ $total }}, @endforeach],
        }]
    }
});
</script>
@endpush

