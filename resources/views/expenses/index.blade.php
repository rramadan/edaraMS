@extends('layouts.app')

@section('title', 'المصروفات')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>💰 المصروفات التشغيلية</h2>
                <a href="{{ route('expenses.expenses.create') }}" class="btn btn-success btn-lg">
                    ➕ تسجيل مصروف جديد
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control" placeholder="البحث بالجهة أو النوع..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <select name="category_id" class="form-select">
                                <option value="">كل الأنواع</option>
                                @foreach($categories ?? [] as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name_ar }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-search"></i> فلترة
                            </button>
                        </div>
                        <div class="col-md-5 text-end">
                            <div class="alert alert-info mb-0">
                                <strong>الإجمالي: {{ number_format($total ?? 0, 2) }} جنيه</strong>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>التاريخ</th>
                                    <th>النوع</th>
                                    <th>المبلغ</th>
                                    <th>الفرع</th>
                                    <th>الجهة</th>
                                    <th>الدفع</th>
                                    <th>ملاحظات</th>
                                    <th>إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expenses ?? [] as $expense)
                                    <tr>
                                        <td>{{ $expense->expense_date->format('Y-m-d') }}</td>
                                        <td>{{ $expense->category->name_ar ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-danger fs-6">
                                                {{ number_format($expense->amount, 2) }} جنيه
                                            </span>
                                        </td>
                                        <td>{{ $expense->branch->name ?? '-' }}</td>
                                        <td>{{ $expense->beneficiary }}</td>
                                        <td>
                                            @switch($expense->payment_method)
                                                @case('cash') <span class="badge bg-success">نقدي</span> @break
                                                @case('bank') <span class="badge bg-info">بنكي</span> @break
                                                @case('vault') <span class="badge bg-warning">خزنة</span> @break
                                            @endswitch
                                        </td>
                                        <td>{{ Str::limit($expense->notes, 50) }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                            <a href="{{ route('expenses.expenses.show', $expense) }}" class="btn btn-info">
                                                    عرض
                                                </a>
                                                <a href="{{ route('expenses.expenses.edit', $expense) }}" class="btn btn-warning">
                                                    تعديل
                                                </a>
                                                <form method="POST" action="{{ route('expenses.expenses.destroy', $expense) }}" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('تأكيد الحذف؟')">
                                                        حذف
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="bi bi-wallet2 display-1 text-muted mb-3 d-block"></i>
                                            <h5>لا توجد مصروفات مسجلة</h5>
                                            <a href="{{ route('expenses.expenses.create') }}" class="btn btn-primary">
                                                تسجيل أول مصروف
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ ($expenses ?? collect())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

