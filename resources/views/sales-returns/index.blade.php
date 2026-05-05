@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header" style="background-color: #ff9800; color: white;">
                    <h4>إدارة فواتير المرتجع</h4>
                    <a href="{{ route('sales-invoices.index') }}" class="btn btn-light">إنشاء مرتجع جديد من فاتورة</a>
                </div>
                <div class="card-body">
                    <!-- Search Form -->
                    <form method="GET" action="{{ route('sales-returns.index') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-2">
                                <input type="text" name="search_return_number" class="form-control" placeholder="رقم المرتجع" value="{{ request('search_return_number') }}">
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="search_invoice_number" class="form-control" placeholder="رقم الفاتورة" value="{{ request('search_invoice_number') }}">
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="search_customer" class="form-control" list="customers_list" placeholder="اسم العميل" value="{{ request('search_customer') }}">
                                <datalist id="customers_list">
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->name }}"></option>
                                    @endforeach
                                </datalist>
                            </div>
                            <div class="col-md-2">
                                <select name="return_type" class="form-control">
                                    <option value="">-- نوع المرتجع --</option>
                                    <option value="full" {{ request('return_type') == 'full' ? 'selected' : '' }}>مرتجع كامل</option>
                                    <option value="partial" {{ request('return_type') == 'partial' ? 'selected' : '' }}>مرتجع جزئي</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="date_from" class="form-control" placeholder="من" value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="date_to" class="form-control" placeholder="إلى" value="{{ request('date_to') }}">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">بحث</button>
                                <a href="{{ route('sales-returns.index') }}" class="btn btn-secondary">إعادة تعيين</a>
                            </div>
                        </div>
                    </form>

                    <!-- Summary Card -->
                    <div class="alert alert-info">
                        <strong>إجمالي المرتجعات:</strong> {{ number_format($totalReturnAmount, 2) }} ج.م
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead style="background-color: #f5f5f5;">
                                <tr>
                                    <th>رقم المرتجع</th>
                                    <th>الفاتورة الأصلية</th>
                                    <th>العميل</th>
                                    <th>الفرع</th>
                                    <th>المبلغ</th>
                                    <th>النوع</th>
                                    <th>طريقة الاسترجاع</th>
                                    <th>الموظف</th>
                                    <th>التاريخ</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($salesReturns as $return)
                                    <tr>
                                        <td>
                                            <span class="badge" style="background-color: #ff9800;">{{ $return->return_number }}</span>
                                        </td>
                                        <td>{{ $return->originalInvoice->invoice_number }}</td>
                                        <td>{{ $return->customer ? $return->customer->name : 'بدون عميل' }}</td>
                                        <td>{{ $return->branch->name }}</td>
                                        <td>
                                            <strong>{{ number_format($return->total_return_amount, 2) }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge" style="background-color: {{ $return->return_type === 'full' ? '#28a745' : '#ffc107' }};">
                                                {{ $return->return_type === 'full' ? 'مرتجع كامل' : 'مرتجع جزئي' }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ $return->refund_method === 'cash' ? 'نقدي' : ($return->refund_method === 'credit' ? 'رصيد دائن' : 'استبدال') }}
                                        </td>
                                        <td>{{ $return->employee->user->name }}</td>
                                        <td>{{ $return->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <div class="btn-group" role="group" aria-label="الإجراءات">
                                                <a href="{{ route('sales-returns.show', $return) }}" class="btn btn-sm btn-info" title="عرض المفاصيل">
                                                    <i class="fas fa-eye"></i> عرض
                                                </a>
                                                @if(auth()->user()->is_owner || (auth()->user()->employee && in_array(auth()->user()->employee->role_id, [1, 2])))
                                                    <a href="{{ route('sales-returns.edit', $return) }}" class="btn btn-sm btn-warning" title="تعديل">
                                                        <i class="fas fa-edit"></i> تعديل
                                                    </a>
                                                @endif
                                                <a href="{{ route('sales-returns.print', $return) }}" class="btn btn-sm btn-secondary" title="طباعة" target="_blank">
                                                    <i class="fas fa-print"></i> طباعة
                                                </a>
                                                <a href="{{ route('sales-returns.export-pdf', $return) }}" class="btn btn-sm btn-outline-danger" title="تحميل PDF">
                                                    <i class="fas fa-file-pdf"></i> PDF
                                                </a>
                                                @if(auth()->user()->is_owner)
                                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $return->id }}" title="حذف">
                                                        <i class="fas fa-trash"></i> حذف
                                                    </button>
                                                @endif
                                            </div>

                                            @if(auth()->user()->is_owner)
                                                <!-- Delete Modal -->
                                                <div class="modal fade" id="deleteModal{{ $return->id }}" tabindex="-1">
                                                    <div class="modal-dialog modal-sm">
                                                        <div class="modal-content">
                                                            <div class="modal-header" style="background-color: #dc3545; color: white;">
                                                                <h5 class="modal-title">تأكيد الحذف</h5>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                هل تريد حذف المرتجع <strong>{{ $return->return_number }}</strong>؟
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                                <form method="POST" action="{{ route('sales-returns.destroy', $return) }}" style="display:inline;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger">
                                                                        <i class="fas fa-trash"></i> حذف
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">لا توجد فواتير مرتجعة</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $salesReturns->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
    }
</style>
@endsection
