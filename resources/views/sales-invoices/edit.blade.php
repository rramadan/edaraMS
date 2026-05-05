@extends('layouts.app')

@section('content')
<style>
.items-table th {
    background-color: #f8f9fa;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
}
.item-row:hover {
    background-color: #fcfcfc;
}
.summary-card {
    border-top: 3px solid #4a90d9;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}
.badge-status {
    padding: 8px 12px;
    border-radius: 20px;
    font-weight: 600;
}
.btn-remove {
    color: #dc3545;
    cursor: pointer;
    transition: color 0.2s;
}
.btn-remove:hover {
    color: #a71d2a;
}
</style>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 mb-0 text-primary"><i class="fas fa-file-invoice-dollar ml-2"></i> تعديل فاتورة بيع</h2>
        <a href="{{ route('sales-invoices.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right ml-1"></i> العودة للقائمة
        </a>
    </div>

    <form action="{{ route('sales-invoices.update', $salesInvoice) }}" method="POST" id="main-invoice-form">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $formItems = old('items', $salesInvoice->items->map(function($item) {
                return [
                    'inventory_id' => $item->inventory_id,
                    'product_unit_id' => $item->product_unit_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $item->total,
                ];
            })->toArray());

            $selectedCustomer = old('customer_id', $salesInvoice->customer_id);
            $selectedPaymentMethod = old('payment_method', $salesInvoice->payment_method);
            $selectedStatus = old('status', $salesInvoice->status);
            $discountValue = old('discount', $salesInvoice->discount);
            $taxValue = old('tax', $salesInvoice->tax);
            $paidAmountValue = old('paid_amount', $salesInvoice->payment_amount ?? 0);
            $remainingBalanceValue = old('remaining_balance', $salesInvoice->remaining_balance ?? 0);
            $priorDebtPaymentValue = old('prior_debt_payment', $salesInvoice->prior_debt_payment ?? 0);
        @endphp

        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-white font-weight-bold">
                        <i class="fas fa-info-circle text-primary ml-1"></i> البيانات الأساسية
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="branch_id">الفرع <span class="text-danger">*</span></label>
                                    <select name="branch_id" id="branch_id" class="form-control" disabled>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ isset($selectedBranch) && $selectedBranch->id == $branch->id ? 'selected' : ($salesInvoice->branch_id == $branch->id ? 'selected' : '') }}>{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="branch_id" value="{{ $salesInvoice->branch_id }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="employee_id">الموظف <span class="text-danger">*</span></label>
                                    <select name="employee_id" id="employee_id" class="form-control" disabled>
                                        @foreach($employees as $employee)
                                            <option value="{{ $employee->id }}" {{ isset($selectedEmployee) && $selectedEmployee->id == $employee->id ? 'selected' : ($salesInvoice->employee_id == $employee->id ? 'selected' : '') }}>{{ $employee->user->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="employee_id" value="{{ $salesInvoice->employee_id }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="customer_id">العميل</label>
                                    <select name="customer_id" id="customer_id" class="form-control">
                                        <option value="">بدون عميل</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}" {{ $selectedCustomer == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_method">طريقة الدفع</label>
                                    <select name="payment_method" id="payment_method" class="form-control" required>
                                        <option value="cash" {{ $selectedPaymentMethod == 'cash' ? 'selected' : '' }}>نقدي</option>
                                        <option value="electronic" {{ $selectedPaymentMethod == 'electronic' ? 'selected' : '' }}>إلكتروني</option>
                                        <option value="installment" {{ $selectedPaymentMethod == 'installment' ? 'selected' : '' }}>آجل/تقسيط</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">الحالة</label>
                                    <select name="status" id="status" class="form-control" required>
                                        <option value="pending" {{ $selectedStatus == 'pending' ? 'selected' : '' }}>معلق</option>
                                        <option value="paid" {{ $selectedStatus == 'paid' ? 'selected' : '' }}>مدفوع</option>
                                        <option value="partial" {{ $selectedStatus == 'partial' ? 'selected' : '' }}>مدفوع جزئياً</option>
                                        <option value="cancelled" {{ $selectedStatus == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-white font-weight-bold d-flex justify-content-between">
                        <span><i class="fas fa-shopping-cart text-success ml-1"></i> المنتجات المختارة</span>
                        <span class="text-muted small">عدد السلع: <span id="items-count">{{ count($salesInvoice->items) }}</span></span>
                    </div>
                    <div class="table-responsive">
                        <table class="table items-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 40%">المنتج</th>
                                    <th style="width: 15%">الوحدة</th>
                                    <th style="width: 15%">الكمية</th>
                                    <th style="width: 20%">السعر</th>
                                    <th style="width: 20%">الإجمالي</th>
                                    <th style="width: 5%"></th>
                                </tr>
                            </thead>
                            <tbody id="items-container">
                                @foreach($formItems as $index => $item)
                                <tr class="item-row" data-index="{{ $index }}">
                                    <td>
                                        <select name="items[{{ $index }}][inventory_id]" class="form-control inventory-select" required>
                                            <option value="">اختر المنتج</option>
                                            @foreach($inventories as $inventory)
                                                <option value="{{ $inventory->id }}" data-price="{{ $inventory->selling_price }}" data-quantity="{{ $inventory->quantity }}" {{ ($item['inventory_id'] ?? '') == $inventory->id ? 'selected' : '' }}>{{ $inventory->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select name="items[{{ $index }}][product_unit_id]" class="form-control unit-select">
                                            <option value="">الوحدة الأساسية</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $index }}][quantity]" class="form-control quantity-input text-center" step="0.01" min="0.01" value="{{ $item['quantity'] ?? 0 }}" required>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="items[{{ $index }}][price]" class="form-control price-input text-center bg-light" readonly value="{{ $item['price'] ?? 0 }}">
                                            <div class="input-group-append"><span class="input-group-text">ج.م</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="items[{{ $index }}][total]" class="form-control total-input text-center font-weight-bold" readonly value="{{ $item['total'] ?? 0 }}">
                                            <div class="input-group-append"><span class="input-group-text">ج.م</span></div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-remove" title="حذف"><i class="fas fa-times-circle"></i></button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <template id="item-row-template">
                        <tr class="item-row" data-index="__INDEX__">
                            <td>
                                <select name="items[__INDEX__][inventory_id]" class="form-control inventory-select" required>
                                    <option value="">اختر المنتج</option>
                                    @foreach($inventories as $inventory)
                                        <option value="{{ $inventory->id }}" data-price="{{ $inventory->selling_price }}" data-quantity="{{ $inventory->quantity }}">{{ $inventory->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select name="items[__INDEX__][product_unit_id]" class="form-control unit-select">
                                    <option value="">الوحدة الأساسية</option>
                                </select>
                            </td>
                            <td>
                                <input type="number" name="items[__INDEX__][quantity]" class="form-control quantity-input text-center" step="0.01" min="0.01" value="0" required>
                            </td>
                            <td>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="items[__INDEX__][price]" class="form-control price-input text-center bg-light" readonly value="0">
                                    <div class="input-group-append"><span class="input-group-text">ج.م</span></div>
                                </div>
                            </td>
                            <td>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="items[__INDEX__][total]" class="form-control total-input text-center font-weight-bold" readonly value="0">
                                    <div class="input-group-append"><span class="input-group-text">ج.م</span></div>
                                </div>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-remove" title="حذف"><i class="fas fa-times-circle"></i></button>
                            </td>
                        </tr>
                    </template>
                    <div class="card-body">
                        <button type="button" id="add-item" class="btn btn-success"><i class="fas fa-plus"></i> إضافة منتج</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm summary-card">
                    <div class="card-header bg-white font-weight-bold text-center py-3">
                        <h5 class="mb-0">ملخص الفاتورة</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="discount" class="font-weight-bold">الخصم (ج.م)</label>
                            <input type="number" name="discount" id="discount" class="form-control form-control-sm text-center" step="0.01" min="0" value="{{ $discountValue }}">
                        </div>
                        <div class="form-group">
                            <label for="tax" class="font-weight-bold">الضريبة (ج.م)</label>
                            <input type="number" name="tax" id="tax" class="form-control form-control-sm text-center" step="0.01" min="0" value="{{ $taxValue }}">
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 border-top pt-3">
                            <span class="font-weight-bold">الإجمالي النهائي</span>
                            <h4 class="mb-0 text-primary font-weight-bold"><span id="final-total-display">0.00</span> ج.م</h4>
                            <input type="hidden" name="final_total" id="final-total" value="0">
                        </div>
                        <div class="form-group">
                            <label for="paid_amount" class="font-weight-bold">المبلغ المدفوع حالياً</label>
                            <input type="number" name="paid_amount" id="paid_amount" class="form-control form-control-lg border-success font-weight-bold text-center" step="0.01" min="0" value="{{ $paidAmountValue }}">
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>المتبقي من الفاتورة:</span>
                            <span class="font-weight-bold"><span id="preview-remaining">0.00</span> ج.م</span>
                        </div>
                        <input type="hidden" name="remaining_balance" id="remaining_balance" value="{{ $remainingBalanceValue }}">
                        <input type="hidden" name="prior_debt_payment" id="prior_debt_payment" value="{{ $priorDebtPaymentValue }}">
                        <div class="d-flex justify-content-between mt-2">
                            <span>حالة الدفع:</span>
                            <span id="preview-status" class="badge badge-secondary badge-status">تحت الحساب</span>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-lg mt-4" id="submit-btn">
                            <i class="fas fa-save"></i> تحديث الفاتورة
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemIndex = {{ count($formItems) }};

    function calculateTotals() {
        let subtotal = 0;
        document.querySelectorAll('.item-row').forEach(function(row) {
            const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const totalInput = row.querySelector('.total-input');
            const rowTotal = quantity * price;
            totalInput.value = rowTotal.toFixed(2);
            subtotal += rowTotal;
        });

        const discount = parseFloat(document.getElementById('discount').value) || 0;
        const tax = parseFloat(document.getElementById('tax').value) || 0;
        const finalTotal = Math.max(0, subtotal - discount + tax);

        document.getElementById('final-total-display').textContent = finalTotal.toLocaleString('ar-EG', { minimumFractionDigits: 2 });
        document.getElementById('final-total').value = finalTotal.toFixed(2);

        const paymentMethod = document.getElementById('payment_method').value;
        const paidInput = document.getElementById('paid_amount');
        if ((paymentMethod === 'cash' || paymentMethod === 'electronic') && !paidInput.dataset.userModified) {
            if (!paidInput.value || parseFloat(paidInput.value) === 0) {
                paidInput.value = finalTotal.toFixed(2);
            }
        }

        updatePaymentPreview();
    }

    function updatePaymentPreview() {
        const finalTotal = parseFloat(document.getElementById('final-total').value) || 0;
        const paidAmount = parseFloat(document.getElementById('paid_amount').value) || 0;
        const paymentMethod = document.getElementById('payment_method').value;

        const remaining = Math.max(0, finalTotal - paidAmount);
        document.getElementById('preview-remaining').textContent = remaining.toFixed(2);
        document.getElementById('remaining_balance').value = remaining.toFixed(2);

        const statusEl = document.getElementById('preview-status');
        let statusText = 'تحت الحساب';
        let statusClass = 'badge-secondary';

        if (finalTotal === 0) {
            statusText = 'فارغ';
            statusClass = 'badge-secondary';
        } else if ((paymentMethod === 'cash' || paymentMethod === 'electronic') && paidAmount >= finalTotal) {
            statusText = 'مدفوعة كاملاً';
            statusClass = 'badge-success';
        } else if (paymentMethod === 'installment') {
            statusText = 'آجل/تقسيط';
            statusClass = 'badge-warning text-dark';
        } else if (paidAmount > 0 && remaining > 0) {
            statusText = 'مدفوع جزئياً';
            statusClass = 'badge-info';
        } else if (paidAmount === 0) {
            statusText = 'تحت الحساب';
            statusClass = 'badge-secondary';
        }

        statusEl.textContent = statusText;
        statusEl.className = `badge badge-status ${statusClass}`;
    }

    function handlePaymentMethodChange() {
        const method = this.value;
        const paidInput = document.getElementById('paid_amount');
        if (method === 'cash' || method === 'electronic') {
            paidInput.readOnly = true;
            delete paidInput.dataset.userModified;
        } else {
            paidInput.readOnly = false;
        }
        if (method === 'installment' && !document.getElementById('customer_id').value) {
            alert('يجب اختيار عميل أولاً للدفع بالآجل.');
            this.value = 'cash';
            handlePaymentMethodChange.call(this);
            return;
        }
        calculateTotals();
    }

    function addItemRow() {
        const container = document.getElementById('items-container');
        const template = document.getElementById('item-row-template');
        const newRow = template.content.firstElementChild.cloneNode(true);

        newRow.dataset.index = itemIndex;
        newRow.querySelectorAll('[name]').forEach(function(element) {
            const name = element.getAttribute('name');
            if (name) {
                element.setAttribute('name', name.replace(/__INDEX__/g, itemIndex));
            }
        });

        newRow.querySelectorAll('.quantity-input, .price-input, .total-input').forEach(function(element) {
            element.value = 0;
        });

        container.appendChild(newRow);
        itemIndex++;
    }

    document.getElementById('add-item').addEventListener('click', function() {
        addItemRow();
        document.getElementById('items-count').textContent = document.querySelectorAll('.item-row').length;
    });

    document.getElementById('items-container').addEventListener('click', function(e) {
        if (e.target.closest('.btn-remove')) {
            const row = e.target.closest('.item-row');
            if (row) {
                row.remove();
                calculateTotals();
                document.getElementById('items-count').textContent = document.querySelectorAll('.item-row').length;
            }
        }
    });

    document.getElementById('items-container').addEventListener('change', function(e) {
        if (e.target.classList.contains('inventory-select')) {
            const option = e.target.selectedOptions[0];
            const price = option ? option.dataset.price : 0;
            const row = e.target.closest('.item-row');
            if (row) {
                row.querySelector('.price-input').value = price || 0;
                calculateTotals();
            }
        }
    });

    document.getElementById('items-container').addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity-input')) {
            calculateTotals();
        }
    });

    document.getElementById('discount').addEventListener('input', calculateTotals);
    document.getElementById('tax').addEventListener('input', calculateTotals);
    document.getElementById('paid_amount').addEventListener('input', function() {
        this.dataset.userModified = 'true';
        updatePaymentPreview();
    });
    document.getElementById('payment_method').addEventListener('change', handlePaymentMethodChange);
    document.getElementById('customer_id').addEventListener('change', function() {
        if (!this.value && document.getElementById('payment_method').value === 'installment') {
            document.getElementById('payment_method').value = 'cash';
            handlePaymentMethodChange.call(document.getElementById('payment_method'));
        }
    });

    document.getElementById('submit-btn').addEventListener('click', function(e) {
        if (document.querySelectorAll('.item-row').length === 0) {
            e.preventDefault();
            alert('يجب إضافة منتج واحد على الأقل.');
            return;
        }
        calculateTotals();
    });

    calculateTotals();
    handlePaymentMethodChange.call(document.getElementById('payment_method'));
});
</script>
@endpush
