@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header" style="background-color: #ff9800; color: white;">
                    <h4>تعديل فاتورة المرتجع - {{ $salesReturn->return_number }}</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Invoice Info -->
                    <div class="row mb-4" style="background-color: #f8f9fa; padding: 15px; border-radius: 5px;">
                        <div class="col-md-3">
                            <strong>رقم الفاتورة:</strong> {{ $salesReturn->originalInvoice->invoice_number }}
                        </div>
                        <div class="col-md-3">
                            <strong>التاريخ:</strong> {{ $salesReturn->originalInvoice->created_at->format('Y-m-d') }}
                        </div>
                        <div class="col-md-3">
                            <strong>العميل:</strong> {{ $salesReturn->customer ? $salesReturn->customer->name : 'بدون عميل' }}
                        </div>
                        <div class="col-md-3">
                            <strong>الإجمالي الأصلي:</strong> {{ number_format($salesReturn->originalInvoice->total, 2) }} ج.م
                        </div>
                    </div>

                    <form method="POST" action="{{ route('sales-returns.update', $salesReturn) }}">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="refund_method" class="form-label">طريقة الاسترجاع:</label>
                                <select name="refund_method" id="refund_method" class="form-control" required>
                                    <option value="">-- اختر طريقة الاسترجاع --</option>
                                    <option value="cash" {{ $salesReturn->refund_method === 'cash' ? 'selected' : '' }}>نقدي</option>
                                    <option value="credit" {{ $salesReturn->refund_method === 'credit' ? 'selected' : '' }}>رصيد دائن</option>
                                    <option value="exchange" {{ $salesReturn->refund_method === 'exchange' ? 'selected' : '' }}>استبدال</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="reason" class="form-label">سبب المرتجع:</label>
                                <textarea name="reason" id="reason" class="form-control" rows="3" maxlength="500">{{ $salesReturn->reason }}</textarea>
                                <small class="form-text text-muted">أقصى 500 حرف</small>
                            </div>
                        </div>

                        <!-- Items Selection -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <h5 style="color: #ff9800; border-bottom: 2px solid #ff9800; padding-bottom: 10px;">تعديل المنتجات المرتجعة</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead style="background-color: #f5f5f5;">
                                            <tr>
                                                <th>المنتج</th>
                                                <th>الكمية المباعة</th>
                                                <th>السعر</th>
                                                <th>الكمية المرتجعة</th>
                                                <th>الإجمالي</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($salesReturn->originalInvoice->items as $item)
                                                @php
                                                    $returnedQty = $existingReturns->get($item->inventory_id, collect())->sum('quantity');
                                                    $currentReturnQty = $salesReturn->items()->where('product_id', $item->inventory_id)->first();
                                                    $availableForReturn = $item->quantity - $returnedQty + ($currentReturnQty ? $currentReturnQty->quantity : 0);
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <strong>{{ $item->inventory->product_name }}</strong>
                                                        @if($returnedQty > 0 && !$currentReturnQty)
                                                            <br><small class="text-danger">تم إرجاع: {{ $returnedQty }}</small>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">{{ $item->quantity }}</td>
                                                    <td class="text-center">{{ number_format($item->price, 2) }}</td>
                                                    <td class="text-center">
                                                        <input type="hidden" name="items[{{ $loop->index }}][product_id]" value="{{ $item->inventory_id }}">
                                                        <input type="number" 
                                                               name="items[{{ $loop->index }}][quantity]" 
                                                               class="form-control item-quantity" 
                                                               value="{{ $currentReturnQty ? $currentReturnQty->quantity : 0 }}" 
                                                               min="0" 
                                                               max="{{ $availableForReturn }}"
                                                               step="0.01"
                                                               style="max-width: 100px;">
                                                        <small class="text-muted">متاح: {{ $availableForReturn }}</small>
                                                    </td>
                                                    <td class="text-center item-subtotal">{{ $currentReturnQty ? number_format($currentReturnQty->subtotal, 2) : '0.00' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr style="background-color: #f8f9fa;">
                                                <td colspan="4" class="text-right"><strong>الإجمالي:</strong></td>
                                                <td class="text-center">
                                                    <strong id="total_amount">{{ number_format($salesReturn->total_return_amount, 2) }}</strong>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-success" style="background-color: #ff9800; border-color: #ff9800;">
                                    <i class="fas fa-save"></i> حفظ التعديلات
                                </button>
                                <a href="{{ route('sales-returns.show', $salesReturn) }}" class="btn btn-secondary">إلغاء</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const priceMap = {
        @foreach($salesReturn->originalInvoice->items as $item)
            {{ $item->inventory_id }}: {{ $item->price }},
        @endforeach
    };

    const quantityInputs = document.querySelectorAll('.item-quantity');
    
    function updateTotals() {
        let grandTotal = 0;
        
        document.querySelectorAll('tbody tr').forEach((row, index) => {
            const quantityInput = row.querySelector('.item-quantity');
            const subtotalCell = row.querySelector('.item-subtotal');
            const quantity = parseFloat(quantityInput.value) || 0;
            const productId = parseInt(quantityInput.closest('tr').querySelector('input[type="hidden"]').value);
            const price = priceMap[productId] || 0;
            const subtotal = quantity * price;
            
            subtotalCell.textContent = subtotal.toFixed(2);
            grandTotal += subtotal;
        });

        document.getElementById('total_amount').textContent = grandTotal.toFixed(2);
    }

    quantityInputs.forEach(input => {
        input.addEventListener('change', updateTotals);
        input.addEventListener('keyup', updateTotals);
    });

    // التحقق من الشروط قبل الحفظ
    document.querySelector('form').addEventListener('submit', function(e) {
        const items = Array.from(document.querySelectorAll('.item-quantity'));
        const itemsWithQuantity = items.filter(input => parseFloat(input.value) > 0);
        const returnType = '{{ $salesReturn->return_type }}';
        
        if (itemsWithQuantity.length === 0) {
            e.preventDefault();
            alert('يجب اختيار في الأقل منتج واحد للمرتجع');
            return false;
        }

        if (returnType === 'full') {
            // في المرتجع الكامل: جميع المنتجات يجب أن تكون > 0
            const allItemsHaveQuantity = items.every(input => {
                const quantity = parseFloat(input.value) || 0;
                return quantity > 0;
            });

            if (!allItemsHaveQuantity) {
                e.preventDefault();
                alert('في المرتجع الكامل، يجب إدخال كمية أكبر من صفر لكل منتج');
                return false;
            }
        }
    });
});
</script>
@endsection
