@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>تعديل الفاتورة</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('invoices.update', $invoice) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="supplier_id">المورد</label>
                            <select name="supplier_id" class="form-control" required>
                                <option value="">اختر مورد</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ $invoice->supplier_id == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>المنتجات</label>
                            <button type="button" id="add-item" class="btn btn-secondary mb-2">إضافة منتج</button>
                            <div id="items">
                                @foreach($invoice->items as $index => $item)
                                <div class="item-row row mb-2">
                                    <div class="col-md-4">
                                        <select name="items[{{ $index }}][inventory_id]" class="form-control inventory-select" required>
                                            <option value="">اختر منتج</option>
                                            @foreach($inventories as $inventory)
                                                <option value="{{ $inventory->id }}" data-price="{{ $inventory->purchase_price }}" data-selling-price="{{ $inventory->selling_price }}" data-wholesale-price="{{ $inventory->wholesale_price }}" {{ $item->inventory_id == $inventory->id ? 'selected' : '' }}>{{ $inventory->product_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" step="0.01" name="items[{{ $index }}][quantity]" class="form-control quantity-input" placeholder="الكمية" value="{{ $item->quantity }}" required>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" step="0.01" name="items[{{ $index }}][price]" class="form-control price-input" placeholder="سعر الشراء" value="{{ $item->price }}" required>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" step="0.01" name="items[{{ $index }}][selling_price]" class="form-control selling-price-input" placeholder="سعر البيع" value="{{ optional($item->inventory)->selling_price ?? '' }}">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" step="0.01" name="items[{{ $index }}][wholesale_price]" class="form-control wholesale-price-input" placeholder="سعر الجملة" value="{{ optional($item->inventory)->wholesale_price ?? '' }}">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="date" name="items[{{ $index }}][production_date]" class="form-control" value="{{ optional($item->invoice->created_at)->format('Y-m-d') }}" placeholder="تاريخ الإنتاج">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="date" name="items[{{ $index }}][expiry_date]" class="form-control" value="{{ optional(App\Models\ProductBatch::where('invoice_item_id', $item->id)->first())->expiry_date ? App\Models\ProductBatch::where('invoice_item_id', $item->id)->first()->expiry_date->format('Y-m-d') : '' }}" placeholder="تاريخ الصلاحية">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" name="items[{{ $index }}][batch_number]" class="form-control" value="{{ optional(App\Models\ProductBatch::where('invoice_item_id', $item->id)->first())->batch_number }}" placeholder="رقم التشغيلة">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" step="0.01" name="items[{{ $index }}][total]" class="form-control total-input" placeholder="المجموع" value="{{ $item->total }}" readonly>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger remove-item">حذف</button>
                                    </div>
                                </div>
                                @endforeach
                                <div class="item-row-template row mb-2" style="display: none;">
                                    <div class="col-md-4">
                                        <select name="items[template][inventory_id]" class="form-control inventory-select" disabled>
                                            <option value="">اختر منتج</option>
                                            @foreach($inventories as $inventory)
                                                <option value="{{ $inventory->id }}" data-price="{{ $inventory->purchase_price }}" data-selling-price="{{ $inventory->selling_price }}" data-wholesale-price="{{ $inventory->wholesale_price }}">{{ $inventory->product_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" step="0.01" name="items[template][quantity]" class="form-control quantity-input" placeholder="الكمية" disabled>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" step="0.01" name="items[template][price]" class="form-control price-input" placeholder="سعر الشراء" disabled>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" step="0.01" name="items[template][selling_price]" class="form-control selling-price-input" placeholder="سعر البيع" disabled>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" step="0.01" name="items[template][wholesale_price]" class="form-control wholesale-price-input" placeholder="سعر الجملة" disabled>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="date" name="items[template][production_date]" class="form-control" placeholder="تاريخ الإنتاج" disabled>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="date" name="items[template][expiry_date]" class="form-control" placeholder="تاريخ الصلاحية" disabled>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" name="items[template][batch_number]" class="form-control" placeholder="رقم التشغيلة" disabled>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" step="0.01" name="items[template][total]" class="form-control total-input" placeholder="المجموع" readonly disabled>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger remove-item">حذف</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="paid">المدفوع</label>
                            <input type="number" step="0.01" name="paid" class="form-control" value="{{ $invoice->paid }}">
                        </div>
                        <div class="form-group">
                            <label for="due_date">تاريخ الاستحقاق</label>
                            <input type="date" name="due_date" class="form-control" value="{{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '' }}">
                        </div>
                        <div class="form-group">
                            <label for="status">الحالة</label>
                            <select name="status" class="form-control" required>
                                <option value="pending" {{ $invoice->status == 'pending' ? 'selected' : '' }}>معلق</option>
                                <option value="paid" {{ $invoice->status == 'paid' ? 'selected' : '' }}>مدفوع</option>
                                <option value="overdue" {{ $invoice->status == 'overdue' ? 'selected' : '' }}>متأخر</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" id="update-btn">تحديث</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemIndex = {{ count($invoice->items) }};

    function renumberItems() {
        const rows = document.querySelectorAll('.item-row');
        rows.forEach((row, index) => {
            row.querySelectorAll('input, select').forEach(el => {
                el.name = el.name.replace(/items\[\d+\]/, `items[${index}]`);
            });
        });
        itemIndex = rows.length;
    }

    document.getElementById('add-item').addEventListener('click', function() {
        const itemsDiv = document.getElementById('items');
        let templateRow = document.querySelector('.item-row');
        if (!templateRow) {
            templateRow = document.querySelector('.item-row-template');
        }
        const newRow = templateRow.cloneNode(true);
        newRow.classList.remove('item-row-template');
        newRow.classList.add('item-row');
        newRow.style.display = '';
        newRow.querySelectorAll('input, select').forEach(el => {
            el.name = el.name.replace(/\[template\]|\[\d+\]/, '[' + itemIndex + ']');
            el.value = '';
            el.disabled = false;
            if (el.tagName === 'SELECT') {
                el.selectedIndex = 0;
            }
        });
        itemsDiv.appendChild(newRow);
        renumberItems();
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('.item-row').remove();
            renumberItems();
        }
    });

    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('inventory-select')) {
            const row = e.target.closest('.item-row');
            const selectedOption = e.target.options[e.target.selectedIndex];
            const priceInput = row.querySelector('.price-input');
            const sellingInput = row.querySelector('.selling-price-input');
            const wholesaleInput = row.querySelector('.wholesale-price-input');

            if (priceInput) {
                priceInput.value = selectedOption.getAttribute('data-price') || 0;
            }
            if (sellingInput) {
                sellingInput.value = selectedOption.getAttribute('data-selling-price') || '';
            }
            if (wholesaleInput) {
                wholesaleInput.value = selectedOption.getAttribute('data-wholesale-price') || '';
            }

            calculateRowTotal(row);
        }
    });

    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity-input') || e.target.classList.contains('price-input')) {
            calculateRowTotal(e.target.closest('.item-row'));
        }
    });

    function calculateRowTotal(row) {
        const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const total = quantity * price;
        row.querySelector('.total-input').value = total.toFixed(2);
    }

    // Initial renumber to ensure sequential indices
    renumberItems();
});
</script>
