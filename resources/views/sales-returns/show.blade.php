@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header" style="background-color: #ff9800; color: white;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <h4>
                            <i class="fas fa-undo"></i> فاتورة المرتجع - {{ $salesReturn->return_number }}
                        </h4>
                        <div>
                            <a href="{{ route('sales-returns.print', $salesReturn) }}" class="btn btn-light" title="طباعة">
                                <i class="fas fa-print"></i> طباعة
                            </a>
                            <a href="{{ route('sales-returns.export-pdf', $salesReturn) }}" class="btn btn-danger" title="PDF">
                                <i class="fas fa-file-pdf"></i> PDF
                            </a>
                            <a href="{{ route('sales-returns.index') }}" class="btn btn-secondary">العودة</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Info Boxes -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px; border-right: 4px solid #ff9800;">
                                <small class="text-muted">رقم المرتجع</small>
                                <h5 style="color: #ff9800;">{{ $salesReturn->return_number }}</h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px; border-right: 4px solid #28a745;">
                                <small class="text-muted">الفاتورة الأصلية</small>
                                <h5>{{ $salesReturn->originalInvoice->invoice_number }}</h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px; border-right: 4px solid #007bff;">
                                <small class="text-muted">الحالة</small>
                                <h5>
                                    <span class="badge" style="background-color: {{ $salesReturn->status === 'completed' ? '#28a745' : '#ffc107' }};">
                                        {{ $salesReturn->status === 'completed' ? 'مرتجع مكتمل' : 'قيد الانتظار' }}
                                    </span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px; border-right: 4px solid #dc3545;">
                                <small class="text-muted">إجمالي المرتجع</small>
                                <h5 style="color: #dc3545;">{{ number_format($salesReturn->total_return_amount, 2) }} ج.م</h5>
                            </div>
                        </div>
                    </div>

                    <!-- Details Section -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 style="border-bottom: 2px solid #ff9800; padding-bottom: 10px; color: #ff9800;">
                                <i class="fas fa-info-circle"></i> معلومات المرتجع
                            </h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>العميل:</strong></td>
                                    <td>{{ $salesReturn->customer ? $salesReturn->customer->name : 'بدون عميل' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>الفرع:</strong></td>
                                    <td>{{ $salesReturn->branch->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>الموظف:</strong></td>
                                    <td>{{ $salesReturn->employee->user->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>تم الإنشاء من قبل:</strong></td>
                                    <td>{{ $salesReturn->creator->name }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 style="border-bottom: 2px solid #ff9800; padding-bottom: 10px; color: #ff9800;">
                                <i class="fas fa-cog"></i> إعدادات المرتجع
                            </h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>نوع المرتجع:</strong></td>
                                    <td>
                                        <span class="badge" style="background-color: {{ $salesReturn->return_type === 'full' ? '#28a745' : '#ffc107' }};">
                                            {{ $salesReturn->return_type === 'full' ? 'مرتجع كامل' : 'مرتجع جزئي' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>طريقة الاسترجاع:</strong></td>
                                    <td>
                                        {{ $salesReturn->refund_method === 'cash' ? 'نقدي' : ($salesReturn->refund_method === 'credit' ? 'رصيد دائن' : 'استبدال') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>التاريخ:</strong></td>
                                    <td>{{ $salesReturn->created_at->format('Y-m-d H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Reason -->
                    @if($salesReturn->reason)
                        <div class="alert alert-light border" style="border-right: 4px solid #ff9800;">
                            <strong>سبب المرتجع:</strong><br>
                            {{ $salesReturn->reason }}
                        </div>
                    @endif

                    <!-- Items Table -->
                    <h6 style="border-bottom: 2px solid #ff9800; padding-bottom: 10px; color: #ff9800; margin-top: 30px;">
                        <i class="fas fa-boxes"></i> المنتجات المرتجعة
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead style="background-color: #f5f5f5;">
                                <tr>
                                    <th>المنتج</th>
                                    <th>الكمية</th>
                                    <th>السعر</th>
                                    <th>الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($salesReturn->items as $item)
                                    <tr>
                                        <td>{{ $item->product->product_name }}</td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-center">{{ number_format($item->price, 2) }}</td>
                                        <td class="text-center"><strong>{{ number_format($item->subtotal, 2) }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr style="background-color: #f8f9fa;">
                                    <td colspan="3" class="text-right"><strong>الإجمالي:</strong></td>
                                    <td class="text-center"><strong style="color: #dc3545; font-size: 18px;">{{ number_format($salesReturn->total_return_amount, 2) }} ج.م</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            @if(auth()->user()->is_owner || (auth()->user()->employee && in_array(auth()->user()->employee->role_id, [1, 2])))
                                <a href="{{ route('sales-returns.edit', $salesReturn) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>
                            @endif
                            @if(auth()->user()->is_owner)
                                <form method="POST" action="{{ route('sales-returns.destroy', $salesReturn) }}" style="display:inline-block;" onsubmit="return confirm('هل تريد حذف المرتجع؟ سيتم إرجاع المخزون والرصيد.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i> حذف
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('sales-returns.index') }}" class="btn btn-secondary">العودة</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
