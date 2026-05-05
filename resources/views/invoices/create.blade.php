@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fas fa-file-invoice pl-2"></i> إضافة فاتورة مشتريات جديدة</h4>
                    <a href="{{ route('invoices.index') }}" class="btn btn-light btn-sm text-primary">العودة للقائمة</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('invoices.store') }}" method="POST">
                        @csrf
                        
                        <div class="row mb-4 g-3">
                            <div class="col-lg-8">
                                <div class="row g-3 bg-light p-3 rounded">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="supplier_id" class="font-weight-bold">المورد</label>
                                            <select name="supplier_id" id="supplier_id" class="form-control select2" required>
                                                <option value="">اختر مورد</option>
                                                @foreach($suppliers as $supplier)
                                                    <option value="{{ $supplier->id }}" data-balance="{{ $supplier->balance ?? 0 }}">{{ $supplier->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="status" class="font-weight-bold">حالة الفاتورة</label>
                                            <select name="status" id="status" class="form-control" required>
                                                <option value="pending">معلق</option>
                                                <option value="paid">مدفوع</option>
                                                <option value="overdue">متأخر</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="due_date" class="font-weight-bold">تاريخ الاستحقاق</label>
                                            <input type="date" name="due_date" class="form-control" id="due_date">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="card border-primary shadow-sm h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">ملخص الحساب</h5>
                                        <div class="mb-3">
                                            <span class="text-muted">مديونية المورد الحالية</span>
                                            <div id="supplier-current-debt" class="h4 text-danger">0.00</div>
                                        </div>
                                        <div class="mb-3">
                                            <span class="text-muted">إجمالي الفاتورة</span>
                                            <div id="invoice-total-summary" class="h4 text-primary">0.00</div>
                                        </div>
                                        <div class="mb-3">
                                            <span class="text-muted">المديونية بعد الفاتورة</span>
                                            <div id="supplier-new-debt" class="h4 text-warning">0.00</div>
                                        </div>
                                        <div class="mb-3">
                                            <span class="text-muted">المبلغ المدفوع</span>
                                            <div id="paid-summary" class="h4 text-success">0.00</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table ">
                            <table class="table table-bordered table-hover" id="items-table">
                                <thead class="thead-dark text-center">
                                    <tr>
                                        <th style="width: 20%">المنتج</th>
                                        <th style="width: 8%">الكمية</th>
                                        <th style="width: 10%">سعر الشراء</th>
                                        <th style="width: 10%">سعر البيع</th>
                                        <th style="width: 10%">سعر الجملة</th>
                                        <th style="width: 12%">تاريخ الإنتاج</th>
                                        <th style="width: 12%">تاريخ الصلاحية</th>
                                        <th style="width: 10%">التشغيلة</th>
                                        <th style="width: 10%">المجموع</th>
                                        <th style="width: 8%">حذف</th>
                                    </tr>
                                </thead>
                                <tbody id="items">
                                    <tr class="item-row">
                                        <td>
                                            <div class="searchable-dropdown" data-placeholder="اختر منتج">
                                                <select name="items[0][inventory_id]" class="form-control inventory-select" required>
                                                    <option value="">اختر منتج</option>
                                                    @foreach($inventories as $inventory)
                                                        <option value="{{ $inventory->id }}" data-price="{{ $inventory->purchase_price ?? 0 }}" data-selling-price="{{ $inventory->selling_price ?? 0 }}" data-wholesale-price="{{ $inventory->wholesale_price ?? 0 }}">{{ $inventory->product_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" name="items[0][quantity]" class="form-control quantity-input" placeholder="0.00" required>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" name="items[0][price]" class="form-control price-input" placeholder="0.00" required>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" name="items[0][selling_price]" class="form-control selling-price-input" placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" name="items[0][wholesale_price]" class="form-control wholesale-price-input" placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="date" name="items[0][production_date]" class="form-control p-1">
                                        </td>
                                        <td>
                                            <input type="date" name="items[0][expiry_date]" class="form-control p-1">
                                        </td>
                                        <td>
                                            <input type="text" name="items[0][batch_number]" class="form-control" placeholder="رقم">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" name="items[0][total]" class="form-control total-input font-weight-bold bg-light" placeholder="0.00" readonly>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-item mt-1">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="10">
                                            <button type="button" id="add-item" class="btn btn-success btn-sm">
                                                <i class="fas fa-plus pl-1"></i> إضافة منتج جديد
                                            </button>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="row justify-content-end mt-4">
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="font-weight-bold">الإجمالي الكلي:</span>
                                            <span id="grand-total" class="h5 text-primary mb-0 font-weight-bold">0.00</span>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="paid" class="small font-weight-bold">المبلغ المدفوع</label>
                                            <input type="number" step="0.01" name="paid" id="paid" class="form-control form-control-sm" placeholder="أدخل المبلغ">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label class="small font-weight-bold">المديونية المتوقعة بعد الفاتورة</label>
                                            <div id="expected-debt" class="h5 text-warning">0.00</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4 border-top pt-4">
                            <button type="submit" class="btn btn-primary btn-lg px-5 shadow-sm">
                                <i class="fas fa-save pl-2"></i> حفظ الفاتورة بالكامل
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<style>
/* Page Styles */
.table td, .table th { vertical-align: middle; }
.form-control:focus { box-shadow: none; border-color: #0d6efd; }
.btn-lg { font-size: 1.1rem; }

/* Searchable Dropdown Styles */
.searchable-dropdown {
    position: relative;
    width: 100%;
}

.searchable-dropdown .dropdown-input-container {
    position: relative;
}

.searchable-dropdown .dropdown-search-input {
    width: 100%;
    padding: 0.375rem 2.5rem 0.375rem 0.75rem;
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    font-size: 1rem;
    background-color: #fff;
    cursor: pointer;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.searchable-dropdown .dropdown-search-input:focus {
    border-color: #86b7fe;
    outline: 0;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.searchable-dropdown .dropdown-arrow {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    color: #6c757d;
}

.searchable-dropdown .dropdown-list {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    max-height: 250px;
    overflow-y: auto;
    background: #fff;
    border: 1px solid #ced4da;
    border-top: none;
    border-radius: 0 0 0.375rem 0.375rem;
    z-index: 1000;
    display: none;
    margin: 0;
    padding: 0;
    list-style: none;
}

.searchable-dropdown .dropdown-list.show {
    display: block;
}

.searchable-dropdown .dropdown-item {
    padding: 0.5rem 0.75rem;
    cursor: pointer;
    transition: background-color 0.15s ease-in-out;
    border-bottom: 1px solid #f0f0f0;
}

.searchable-dropdown .dropdown-item:last-child {
    border-bottom: none;
}

.searchable-dropdown .dropdown-item:hover {
    background-color: #f8f9fa;
}

.searchable-dropdown .dropdown-item.selected {
    background-color: #e9ecef;
}

.searchable-dropdown .dropdown-item.no-results {
    color: #6c757d;
    text-align: center;
    cursor: default;
    font-style: italic;
}

.searchable-dropdown .dropdown-item.no-results:hover {
    background-color: transparent;
}

/* Hide the original select */
.searchable-dropdown select {
    display: none;
}
</style>

<script>
let itemIndex = 1;

// Searchable Dropdown Class
class SearchableDropdown {
    constructor(container, options = {}) {
        this.container = container;
        this.select = container.querySelector('select');
        this.placeholder = container.dataset.placeholder || 'اختر';
        this.options = Array.from(this.select.options).filter(opt => opt.value !== '');
        this.filteredOptions = [...this.options];
        this.selectedValue = this.select.value;
        
        this.init();
    }
    
    init() {
        // Create dropdown HTML structure
        this.createDropdown();
        
        // Bind events
        this.bindEvents();
        
        // Initialize first selection if exists
        if (this.select.value) {
            this.updateDisplay(this.select.options[this.select.selectedIndex].text);
        }
    }
    
    createDropdown() {
        this.container.innerHTML = `
            <div class="dropdown-input-container">
                <input type="text" 
                       class="dropdown-search-input" 
                       placeholder="${this.placeholder}"
                       autocomplete="off">
                <span class="dropdown-arrow">▼</span>
            </div>
            <ul class="dropdown-list"></ul>
            ${this.select.outerHTML}
        `;
        
        // Re-get reference to select (it's now at the end)
        this.select = this.container.querySelector('select');
        this.input = this.container.querySelector('.dropdown-search-input');
        this.list = this.container.querySelector('.dropdown-list');
        
        // Restore selected value
        if (this.selectedValue) {
            const selectedOption = Array.from(this.select.options).find(opt => opt.value === this.selectedValue);
            if (selectedOption) {
                this.input.value = selectedOption.text;
            }
        }
        
        // Render initial options
        this.renderOptions();
    }
    
    renderOptions(filter = '') {
        this.filteredOptions = this.options.filter(option => {
            return option.text.toLowerCase().includes(filter.toLowerCase());
        });
        
        this.list.innerHTML = '';
        
        if (this.filteredOptions.length === 0) {
            const noResults = document.createElement('li');
            noResults.className = 'dropdown-item no-results';
            noResults.textContent = 'لا توجد نتائج';
            this.list.appendChild(noResults);
        } else {
            this.filteredOptions.forEach(option => {
                const li = document.createElement('li');
                li.className = 'dropdown-item';
                li.textContent = option.text;
                li.dataset.value = option.value;
                li.dataset.price = option.dataset.price || '';
                li.dataset.sellingPrice = option.dataset.sellingPrice || '';
                li.dataset.wholesalePrice = option.dataset.wholesalePrice || '';
                
                if (option.value === this.select.value) {
                    li.classList.add('selected');
                }
                
                this.list.appendChild(li);
            });
        }
    }
    
    bindEvents() {
        // Focus on input
        this.input.addEventListener('focus', () => {
            this.list.classList.add('show');
            this.renderOptions(this.input.value);
        });
        
        // Search/filter on input
        this.input.addEventListener('input', (e) => {
            this.renderOptions(e.target.value);
            this.list.classList.add('show');
        });
        
        // Click on option
        this.list.addEventListener('click', (e) => {
            if (e.target.classList.contains('dropdown-item') && !e.target.classList.contains('no-results')) {
                const value = e.target.dataset.value;
                const price = e.target.dataset.price;
                const text = e.target.textContent;

                this.select.value = value;
                this.input.value = text;
                this.list.classList.remove('show');
                this.input.classList.remove('is-invalid');
                
                this.finalizeSelection(price, e.target.dataset.sellingPrice, e.target.dataset.wholesalePrice);
            }
        });

        // Handle losing focus (Blur) - to allow new tags
        this.input.addEventListener('blur', () => {
            setTimeout(() => {
                this.list.classList.remove('show');
                this.handleCustomTag();
            }, 200);
        });

        // Keyboard navigation
        this.input.addEventListener('keydown', (e) => {
            const items = this.list.querySelectorAll('.dropdown-item:not(.no-results)');
            const currentIndex = Array.from(items).findIndex(item => item.classList.contains('selected'));
            
            switch (e.key) {
                case 'ArrowDown':
                    e.preventDefault();
                    if (currentIndex < items.length - 1) {
                        items.forEach(item => item.classList.remove('selected'));
                        items[currentIndex + 1].classList.add('selected');
                        items[currentIndex + 1].scrollIntoView({ block: 'nearest' });
                    }
                    break;
                case 'ArrowUp':
                    e.preventDefault();
                    if (currentIndex > 0) {
                        items.forEach(item => item.classList.remove('selected'));
                        items[currentIndex - 1].classList.add('selected');
                        items[currentIndex - 1].scrollIntoView({ block: 'nearest' });
                    }
                    break;
                case 'Enter':
                    e.preventDefault();
                    const selectedItem = this.list.querySelector('.dropdown-item.selected');
                    if (selectedItem && !selectedItem.classList.contains('no-results')) {
                        selectedItem.click();
                    } else {
                        this.handleCustomTag();
                        this.input.blur();
                    }
                    break;
                case 'Escape':
                    this.list.classList.remove('show');
                    this.input.blur();
                    break;
            }
        });
    }

async handleCustomTag() {
        const text = this.input.value.trim();
        if (!text) return;

        // Check if text matches any existing option label
        const existingOption = this.options.find(opt => opt.text === text);
        
        if (existingOption) {
            this.select.value = existingOption.value;
            this.finalizeSelection(existingOption.dataset.price, existingOption.dataset.sellingPrice, existingOption.dataset.wholesalePrice);
        } else {
            // It's a new product name - try to create it via API
            try {
                this.input.disabled = true;
                this.input.classList.add('loading');
                
                const response = await fetch('{{ route("api.inventories.search-or-create") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        product_name: text
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Add the new product as an option
                    const newOption = new Option(result.data.product_name, result.data.id, true, true);
                    newOption.dataset.price = result.data.purchase_price || 0;
                    newOption.dataset.sellingPrice = result.data.selling_price || '';
                    newOption.dataset.wholesalePrice = result.data.wholesale_price || '';
                    this.select.appendChild(newOption);
                    this.select.value = result.data.id;
                    
                    this.finalizeSelection(
                        result.data.purchase_price || 0,
                        result.data.selling_price || '',
                        result.data.wholesale_price || ''
                    );
                    
                    // Show notification for new product
                    if (result.data.is_new) {
                        this.showNotification('تم إنشاء منتج جديد: ' + text);
                    }
                } else {
                    alert(result.message || 'حدث خطأ');
                    this.input.classList.add('is-invalid');
                }
            } catch (error) {
                console.error('Error creating product:', error);
                alert('فشل في إنشاء المنتج');
                this.input.classList.add('is-invalid');
            } finally {
                this.input.disabled = false;
                this.input.classList.remove('loading');
            }
        }
    }

    showNotification(message) {
        // Create a simple toast notification
        const notification = document.createElement('div');
        notification.className = 'alert alert-info position-fixed';
        notification.style.top = '20px';
        notification.style.right = '20px';
        notification.style.zIndex = '9999';
        notification.style.minWidth = '250px';
        notification.textContent = message;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    finalizeSelection(price, sellingPrice, wholesalePrice) {
                // Trigger change event on select
                this.select.dispatchEvent(new Event('change', { bubbles: true }));

                // Fill related values directly if available
                const row = this.container.closest('.item-row');
                if (row) {
                    const priceInput = row.querySelector('.price-input');
                    const sellingInput = row.querySelector('.selling-price-input');
                    const wholesaleInput = row.querySelector('.wholesale-price-input');
                    const parsedPrice = parseFloat(price);
                    if (priceInput) {
                        priceInput.value = Number.isFinite(parsedPrice) ? parsedPrice.toFixed(2) : '0.00';
                    }
                    if (sellingInput) {
                        const parsedSelling = parseFloat(sellingPrice);
                        sellingInput.value = Number.isFinite(parsedSelling) ? parsedSelling.toFixed(2) : '';
                    }
                    if (wholesaleInput) {
                        const parsedWholesale = parseFloat(wholesalePrice);
                        wholesaleInput.value = Number.isFinite(parsedWholesale) ? parsedWholesale.toFixed(2) : '';
                    }
                    calculateRowTotal(row);
                }
    }
    
    updateDisplay(text) {
        this.input.value = text;
    }
    
    destroy() {
        // Cleanup if needed
    }
}

// Initialize searchable dropdowns
document.addEventListener('DOMContentLoaded', function() {
    // 1. تهيئة القوائم المنسدلة القابلة للبحث
    const dropdowns = document.querySelectorAll('.searchable-dropdown');
    dropdowns.forEach(dropdown => {
        new SearchableDropdown(dropdown);
    });

    // 2. مستمع زر إضافة منتج جديد (تم نقله هنا لضمان وجود العنصر في الـ DOM)
    const addItemBtn = document.getElementById('add-item');
    if (addItemBtn) {
        addItemBtn.addEventListener('click', function() {
            const itemsDiv = document.getElementById('items');
            if (!itemsDiv) return;

            const firstRow = document.querySelector('.item-row');
            if (!firstRow) return;

            const newRow = firstRow.closest('tr').cloneNode(true);

            // إعادة ضبط القائمة المنسدلة للسطر الجديد
            const dropdownContainer = newRow.querySelector('.searchable-dropdown');
            const originalSelect = dropdownContainer.querySelector('select').cloneNode(true);
            dropdownContainer.innerHTML = '';
            dropdownContainer.appendChild(originalSelect);

            // تفريغ الحقول
            newRow.querySelectorAll('input').forEach(input => input.value = '');

            itemsDiv.appendChild(newRow);
            renumberRows();
            new SearchableDropdown(newRow.querySelector('.searchable-dropdown'));
        });
    }

    // 3. مستمع أحداث التغيير والحساب (حل مشكلة الـ Null pointer)
    const itemsContainer = document.getElementById('items');
    if (itemsContainer) {
        itemsContainer.addEventListener('change', handleRowInteraction);
        itemsContainer.addEventListener('input', handleRowInteraction);
    }

    const supplierSelect = document.getElementById('supplier_id');
    if (supplierSelect) {
        supplierSelect.addEventListener('change', updateSupplierDebtSummary);
    }

    const paidInput = document.getElementById('paid');
    if (paidInput) {
        paidInput.addEventListener('input', updateSupplierDebtSummary);
    }

    updateSupplierDebtSummary();

    // 4. مستمع حذف السطور
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item') || e.target.closest('.remove-item')) {
            if (document.querySelectorAll('.item-row').length > 1) {
                e.target.closest('.item-row').remove();
                renumberRows();
                calculateGrandTotal();
            } else {
                alert('يجب أن تحتوي الفاتورة على منتج واحد على الأقل');
            }
        }
    });
});

// وظيفة إعادة ترقيم المصفوفة لضمان وصول البيانات بشكل صحيح للـ Controller
function renumberRows() {
    const rows = document.querySelectorAll('.item-row');
    rows.forEach((row, index) => {
        row.querySelectorAll('input, select').forEach(el => {
            if (el.name) {
                el.name = el.name.replace(/items\[\d+\]/, `items[${index}]`);
            }
        });
    });
    itemIndex = rows.length;
}

function handleRowInteraction(e) {
    if (e.target.classList.contains('inventory-select') || e.target.classList.contains('quantity-input') || e.target.classList.contains('price-input')) {
        const row = e.target.closest('.item-row');
        if (!row) return;

        if (e.target.classList.contains('inventory-select')) {
            const selectedOption = e.target.options[e.target.selectedIndex];
            const priceInput = row.querySelector('.price-input');
            const sellingInput = row.querySelector('.selling-price-input');
            const wholesaleInput = row.querySelector('.wholesale-price-input');
            const price = parseFloat(selectedOption.getAttribute('data-price'));
            const sellingPrice = parseFloat(selectedOption.getAttribute('data-selling-price'));
            const wholesalePrice = parseFloat(selectedOption.getAttribute('data-wholesale-price'));

            if (priceInput) {
                priceInput.value = Number.isFinite(price) ? price.toFixed(2) : '0.00';
            }
            if (sellingInput) {
                sellingInput.value = Number.isFinite(sellingPrice) ? sellingPrice.toFixed(2) : '';
            }
            if (wholesaleInput) {
                wholesaleInput.value = Number.isFinite(wholesalePrice) ? wholesalePrice.toFixed(2) : '';
            }
        }

        calculateRowTotal(row);
    }
}

function calculateRowTotal(row) {
    if (!row) return;
    const quantityInput = row.querySelector('.quantity-input');
    const priceInput = row.querySelector('.price-input');
    const totalInput = row.querySelector('.total-input');

    if (!quantityInput || !priceInput || !totalInput) return;

    const quantity = parseFloat(quantityInput.value) || 0;
    const price = parseFloat(priceInput.value) || 0;
    const total = quantity * price;
    totalInput.value = Number.isFinite(total) ? total.toFixed(2) : '0.00';
    
    calculateGrandTotal();
}

function calculateGrandTotal() {
    let grandTotal = 0;
    document.querySelectorAll('.total-input').forEach(input => {
        grandTotal += parseFloat(input.value) || 0;
    });
    const display = document.getElementById('grand-total');
    if(display) display.textContent = grandTotal.toFixed(2);
    updateSupplierDebtSummary();
}

function updateSupplierDebtSummary() {
    const supplierSelect = document.getElementById('supplier_id');
    const paidInput = document.getElementById('paid');
    const supplierDebtEl = document.getElementById('supplier-current-debt');
    const invoiceTotalEl = document.getElementById('invoice-total-summary');
    const newDebtEl = document.getElementById('supplier-new-debt');
    const paidSummaryEl = document.getElementById('paid-summary');
    const expectedDebtEl = document.getElementById('expected-debt');

    if (!supplierSelect || !invoiceTotalEl || !newDebtEl || !supplierDebtEl || !paidSummaryEl || !expectedDebtEl) {
        return;
    }

    const selectedOption = supplierSelect.options[supplierSelect.selectedIndex];
    const currentDebt = parseFloat(selectedOption?.dataset?.balance) || 0;
    const total = parseFloat(document.getElementById('grand-total')?.textContent) || 0;
    const paid = parseFloat(paidInput?.value) || 0;
    const remaining = total - paid;

    supplierDebtEl.textContent = currentDebt.toFixed(2);
    invoiceTotalEl.textContent = total.toFixed(2);
    paidSummaryEl.textContent = paid.toFixed(2);
    newDebtEl.textContent = (currentDebt + remaining).toFixed(2);
    expectedDebtEl.textContent = (currentDebt + remaining).toFixed(2);
}
</script>
