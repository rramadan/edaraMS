@extends('layouts.app')

@section('content')
<style>
/* Searchable Dropdown Styles */
.searchable-dropdown {
    position: relative;
    width: 100%;
}

.searchable-dropdown-input {
    width: 100%;
    padding: 10px 35px 10px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    direction: rtl;
    background-color: #fff;
    cursor: pointer;
    transition: border-color 0.3s ease;
}

.searchable-dropdown-input:focus {
    outline: none;
    border-color: #4a90d9;
    box-shadow: 0 0 0 3px rgba(74, 144, 217, 0.1);
}

.searchable-dropdown-list {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    max-height: 250px;
    overflow-y: auto;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    z-index: 9999;
    display: none;
    direction: rtl;
    margin-top: 2px;
}

.searchable-dropdown-list.show {
    display: block;
}

.searchable-dropdown-item {
    padding: 12px;
    cursor: pointer;
    transition: background-color 0.2s ease;
    border-bottom: 1px solid #f0f0f0;
    display: block;
}

.searchable-dropdown-item:last-child {
    border-bottom: none;
}

.searchable-dropdown-item:hover {
    background-color: #f8f9fa;
}

.searchable-dropdown-item.selected {
    background-color: #e3f2fd;
    color: #1976d2;
}

.searchable-dropdown-item .item-name {
    font-weight: 600;
    color: #2c3e50;
    display: block;
    margin-bottom: 4px;
    font-size: 14px;
}

.searchable-dropdown-item .item-details {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    align-items: center;
}

.searchable-dropdown-item .item-price {
    color: #27ae60;
    font-weight: bold;
    background: #eafaf1;
    padding: 2px 6px;
    border-radius: 4px;
}

.searchable-dropdown-item .item-quantity {
    color: #7f8c8d;
}

.searchable-dropdown-no-results {
    padding: 15px;
    text-align: center;
    color: #999;
    font-style: italic;
}

.searchable-dropdown-arrow {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
    pointer-events: none;
}

/* Custom scrollbar for dropdown */
.searchable-dropdown-list::-webkit-scrollbar {
    width: 6px;
}

.searchable-dropdown-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.searchable-dropdown-list::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.searchable-dropdown-list::-webkit-scrollbar-thumb:hover {
    background: #a1a1a1;
}

/* Modern Table Styles */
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
        <h2 class="h4 mb-0 text-primary"><i class="fas fa-file-invoice-dollar ml-2"></i>إضافة فاتورة بيع جديدة</h2>
        <a href="{{ route('sales-invoices.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right ml-1"></i> العودة للقائمة
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm border-0">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li><i class="fas fa-exclamation-triangle ml-2"></i>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales-invoices.store') }}" method="POST" id="main-invoice-form">
        @csrf
        <div class="row">
            <!-- Invoice Info Card -->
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
                                    <select name="branch_id" id="branch_id" class="form-control select2" required {{ !Auth::user()->is_owner ? 'disabled' : '' }}>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ (isset($selectedBranch) && $selectedBranch->id == $branch->id) ? 'selected' : '' }}>{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                    @if(!Auth::user()->is_owner && isset($selectedBranch))
                                        <input type="hidden" name="branch_id" value="{{ $selectedBranch->id }}">
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="employee_id">الموظف <span class="text-danger">*</span></label>
                                    <select name="employee_id" id="employee_id" class="form-control select2" required>
                                        <option value="">اختر الموظف</option>
                                        @foreach($employees as $employee)
                                            <option value="{{ $employee->id }}" {{ isset($selectedEmployee) && $selectedEmployee->id == $employee->id ? 'selected' : '' }}>{{ $employee->user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="customer_id">العميل</label>
                                    <select name="customer_id" id="customer_id" class="form-control select2">
                                        <option value="">بدون عميل</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Debt Box -->
                        <div id="customer-debt-box" style="display: none;" class="alert alert-light border-warning mt-2">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0 text-warning-d">بيانات العميل المالية:</h6>
                                <button type="button" id="show-statement" class="btn btn-outline-info btn-xs">كشف حساب</button>
                            </div>
                            <div id="debt-limit-alert" class="alert alert-danger py-1 px-2 mb-2 small" style="display:none;">
                                <i class="fas fa-exclamation-triangle"></i> العميل تجاوز الحد الائتماني، لابد من دفع مبلغ من المديونية السابقة.
                            </div>
                            <div class="row text-center small">
                                <div class="col-md-2 border-left">
                                    <div class="text-muted">المديونية</div>
                                    <div class="font-weight-bold h6 mb-0 text-danger"><span id="customer-debt">0</span> ج.م</div>
                                    <div id="debt-after-payment" class="text-success x-small" style="display:none;">بعد الدفع: <span id="new-debt">0</span></div>
                                </div>
                                <div class="col-md-2 border-left">
                                    <div class="text-muted">نوع العميل</div>
                                    <div class="font-weight-bold h6 mb-0 text-info"><span id="customer-type-display">قطاعي</span></div>
                                </div>
                                <div class="col-md-2 border-left">
                                    <div class="text-muted">فواتير معلقة</div>
                                    <div class="font-weight-bold h6 mb-0"><span id="unpaid-count">0</span></div>
                                </div>
                                <div class="col-md-3 border-left">
                                    <div class="text-muted">آخر بيع</div>
                                    <div class="font-weight-bold mb-0 text-truncate"><span id="last-sale">-</span></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-muted">الحد الائتماني</div>
                                    <div class="font-weight-bold h6 mb-0 text-primary"><span id="credit-limit">0</span> ج.م</div>
                                    <span id="credit-warning" class="badge badge-danger x-small" style="display:none;">تجاوز الحد!</span>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <div class="form-group mb-md-0">
                                    <label for="barcode-input"><i class="fas fa-barcode"></i> مسح الباركود</label>
                                    <input type="text" id="barcode-input" class="form-control border-primary" placeholder="اضغط هنا ثم امسح بالليزر">
                                </div>
                            </div>
                            <div class="col-md-8 text-left">
                                <button type="button" id="add-item" class="btn btn-success">
                                    <i class="fas fa-plus"></i> إضافة منتج يدوي
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-white font-weight-bold d-flex justify-content-between">
                        <span><i class="fas fa-shopping-cart text-success ml-1"></i> المنتجات المختارة</span>
                        <span class="text-muted small">عدد السلع: <span id="items-count">1</span></span>
                    </div>
                    <div class="table">
                        <table class="table items-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 35%">المنتج</th>
                                    <th style="width: 15%">الوحدة</th>
                                    <th style="width: 12%">الكمية</th>
                                    <th style="width: 18%">السعر</th>
                                    <th style="width: 18%">الإجمالي</th>
                                    <th style="width: 5%"></th>
                                </tr>
                            </thead>
                            <tbody id="items-container">
                                <tr class="item-row">
                                    <td>
                                        <div class="searchable-dropdown">
                                            <div class="position-relative">
                                                <input type="text" class="form-control searchable-dropdown-input" placeholder="بحث بالاسم أو الباركود..." autocomplete="off">
                                                <i class="fas fa-search searchable-dropdown-arrow" style="right: 12px; left: auto;"></i>
                                            </div>
                                            <div class="searchable-dropdown-list"></div>
                                            <input type="hidden" name="items[0][inventory_id]" class="inventory-id-input" required>
                                        </div>
                                    </td>
                                    <td>
                                        <select name="items[0][unit_id]" class="form-control unit-select" style="font-size: 12px; padding: 4px;">
                                            <option value="">-- الوحدة الأساسية --</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" value="1" name="items[0][quantity]" class="form-control quantity-input text-center" step="1" min="1" required>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
    <input type="number" class="form-control price-input text-center" readonly style="background: #f8f9fa !important;">
                                            <!--<div class="input-group-append"><span class="input-group-text">ج.م</span></div>-->
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input type="number" class="form-control total-input text-center font-weight-bold" readonly>
                                            <!--<div class="input-group-append"><span class="input-group-text">ج.م</span></div>-->
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <i class="fas fa-times-circle btn-remove" title="حذف"></i>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Summary & Payment Sidebar -->
            <div class="col-lg-4">
                <div class="card shadow-sm summary-card">
                    <div class="card-header bg-white font-weight-bold text-center py-3">
                        <h5 class="mb-0">ملخص الحساب</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <div class="form-group">
                                    <label for="payment_method">طريقة الدفع</label>
                                    <select name="payment_method" id="payment_method" class="form-control" required>
                                        <option value="cash">نقدي</option>
                                        <option value="electronic">إلكتروني</option>
                                        <option value="installment">آجل/تقسيط</option>
                                    </select>
                                </div>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">الخصم (ج.م)</span>
                            <input type="number" name="discount" id="discount" class="form-control form-control-sm w-50 text-center" step="0.01" min="0" value="0">
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">الضريبة (ج.م)</span>
                            <input type="number" name="tax" id="tax" class="form-control form-control-sm w-50 text-center" step="0.01" min="0" value="0">
                        </div>
                        
                        <div class="d-flex justify-content-between mb-4 border-top pt-2">
                            <span class="font-weight-bold">الإجمالي النهائي</span>
                            <h4 class="mb-0 text-primary font-weight-bold"><span id="final-total-display">0.00</span> ج.م</h4>
                            <input type="hidden" name="final_total" id="final-total" value="0">
                        </div>

                        <div class="alert alert-danger mb-3 py-2 shadow-sm" id="total-with-debt-row" style="display:none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="font-weight-bold">المطلوب سداده (فاتورة + مديونية):</span>
                                <span class="font-weight-bold h5 mb-0"><span id="total-with-debt-display">0.00</span> ج.م</span>
                            </div>
                        </div>

                        <div class="form-group border-top pt-3">
                            <label for="paid_amount_display" class="font-weight-bold">المبلغ المدفوع حالياً</label>
                            <div class="input-group">
                                <input type="number" id="paid_amount_display" class="form-control form-control-lg border-success font-weight-bold" step="0.01" min="0">
                                <input type="hidden" name="paid_amount" id="paid_amount" value="0">
                                <div class="input-group-append">
                                    <button type="button" id="pay-full-btn" class="btn btn-outline-success btn-sm" title="دفع الإجمالي كاملاً">
                                        <i class="fas fa-check-double"></i> كامل
                                    </button>
                                </div>
                            </div>
                        </div>

<div class="form-group mt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>المتبقي من الفاتورة:</span>
                                <span class="font-weight-bold"><span id="preview-remaining">0.00</span> ج.م</span>
                                <input type="hidden" name="remaining_balance" id="remaining_balance" value="0">
                                <input type="hidden" name="prior_debt_payment" id="prior_debt_payment" value="0">
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <span>حالة الدفع:</span>
                                <span id="preview-status" class="badge badge-secondary badge-status">تحت الحساب</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg" id="submit-btn">
                            <i class="fas fa-save"></i> حفظ وطباعة الفاتورة
                        </button>
                        <div id="submit-warning" class="alert alert-warning mt-2 small" style="display: none;"></div>
                    </div>
                </div>
            </div>
        </div>

        <script>
        // Form validation before submit
        document.getElementById('submit-btn').addEventListener('click', function(e) {
            const finalTotal = parseFloat(document.getElementById('final-total').value) || 0;
            const paidAmount = parseFloat(document.getElementById('paid_amount_display').value) || 0;
            const rows = document.querySelectorAll('.item-row');
            
            if (rows.length === 0 || finalTotal === 0) {
                e.preventDefault();
                alert('يجب إضافة منتجات واحدة على الأقل.');
                return;
            }
            
            const hasInvalidItems = Array.from(rows).some(row => {
                const invId = row.querySelector('.inventory-id-input').value;
                return !invId;
            });
            
            if (hasInvalidItems) {
                e.preventDefault();
                alert('يجب اختيار منتج صحيح لكل صف.');
                return;
            }
            
            document.getElementById('submit-warning').style.display = 'none';
        });
        </script>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemIndex = 1;
    let currentCustomerType = 'retail';
    const allShopInventories = @json($allShopInventories);
    const productUnits = @json($productUnits);
    const baseUnits = @json($units ?? []);
    
    // Select2 Initialization (if library exists)
    if(typeof jQuery !== 'undefined' && jQuery.fn.select2) {
        $('.select2').select2({ dir: 'rtl', width: '100%' });
    }

    // Customer debt AJAX
    document.getElementById('customer_id').addEventListener('change', function() {
        const customerId = this.value;
        const debtBox = document.getElementById('customer-debt-box');
        const paymentMethod = document.getElementById('payment_method');
        const debtLimitAlert = document.getElementById('debt-limit-alert');

        if (customerId) {
            paymentMethod.value = 'installment'; // آجل/تقسيط عند اختيار عميل
            fetch('{{ route("sales-invoices.customer-info") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ customer_id: customerId })
            }).then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.error) {
                    return;
                }
                // معالجة المديونية والحد الائتماني بشكل صحيح
                const debtVal = parseFloat(data.debt) || 0;
                const limitVal = parseFloat(data.credit_limit) || 0;
                
                document.getElementById('customer-debt').textContent = debtVal.toLocaleString('ar-EG', { minimumFractionDigits: 2 });
                document.getElementById('customer-debt').dataset.value = debtVal;
                document.getElementById('unpaid-count').textContent = data.unpaid_count || '-';
                document.getElementById('credit-limit').textContent = limitVal.toLocaleString('ar-EG', { minimumFractionDigits: 2 });

                // تحديث نوع العميل وتعديل الأسعار في الجدول
                currentCustomerType = data.type || 'retail';
                document.getElementById('customer-type-display').textContent = currentCustomerType === 'wholesale' ? 'جملة' : 'قطاعي';
                refreshAllRowPrices();

                // إظهار تنبيه الحد الائتماني
                const warning = document.getElementById('credit-warning');
                if (limitVal > 0 && debtVal >= limitVal) {
                    debtLimitAlert.style.display = 'block';
                } else {
                    debtLimitAlert.style.display = 'none';
                }

                if (debtVal > limitVal * 0.8) {
                    warning.style.display = 'inline';
                } else {
                    warning.style.display = 'none';
                }
                debtBox.style.display = 'block';
                updatePaymentPreview();
            })
            .catch(error => {
                console.error('Customer AJAX Error:', error);
                debtBox.style.display = 'none';
            });
        } else {
            paymentMethod.value = 'cash'; // نقدي عند اختيار بدون عميل
            currentCustomerType = 'retail';
            document.getElementById('customer-type-display').textContent = 'قطاعي';
            refreshAllRowPrices();
            // تصفير بيانات المديونية عند اختيار بدون عميل
            document.getElementById('customer-debt').textContent = '0';
            document.getElementById('customer-debt').dataset.value = 0;
            document.getElementById('unpaid-count').textContent = '0';
            document.getElementById('credit-limit').textContent = '0';
            debtBox.style.display = 'none';
            debtLimitAlert.style.display = 'none';
        }
                
        handlePaymentMethodChange.call(paymentMethod);

        calculateTotal(); // تحديث الإجماليات والملخص المالي فوراً
    });

    // --- INITIALIZATION ---
    function initializeRow(row) {
        // تمت إزالة التعبئة المسبقة لتحسين الأداء
        calculateRowTotal(row);
    }

    initializeRow(document.querySelector('.item-row'));
    calculateTotal();

    // --- EVENT LISTENERS ---
    document.getElementById('add-item').addEventListener('click', function() {
        const container = document.getElementById('items-container');
        const newRow = container.children[0].cloneNode(true);
        newRow.querySelectorAll('input, select').forEach(el => {
            const nameMatch = el.name.match(/\[(\d+)\]/);
            if (nameMatch) {
                el.name = el.name.replace(nameMatch[0], '[' + itemIndex + ']');
            }
            if (el.type !== 'button') {
                 el.value = '';
            }
            el.classList.remove('selected');
        });

        newRow.querySelector('.quantity-input').value = '1';
        container.appendChild(newRow);
        initializeRow(newRow);
        itemIndex++;
        updateItemsCount();
    });

    document.getElementById('items-container').addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-remove')) {
            const rows = document.querySelectorAll('.item-row');
            if(rows.length > 1) {
                e.target.closest('.item-row').remove();
                calculateTotal();
                updateItemsCount();
            } else {
                alert('يجب أن تحتوي الفاتورة على منتج واحد على الأقل.');
            }
        }
    });

    document.getElementById('items-container').addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity-input')) {
            const row = e.target.closest('.item-row');
            validateQuantity(row);
            calculateRowTotal(row);
        }
    });

    // Unit selection handler - updates price and validates quantity
function handleUnitChange(selectElement) {
    console.log('🔧 Unit change triggered:', { 
        unitValue: selectElement.value, 
        customerType: currentCustomerType,
        inventoryId: selectElement.closest('.item-row').querySelector('.inventory-id-input').value 
    });
        const row = selectElement.closest('.item-row');
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const priceInput = row.querySelector('.price-input');
        const inventoryId = row.querySelector('.inventory-id-input').value;
        
        if (!inventoryId) return;
        
        const inventory = allShopInventories.find(item => item.id == inventoryId);
        if (!inventory) return;
        
        let newPrice;
        
        console.log('Unit selected:', {unitId: selectedOption.value, hasDatasetPrice: !!selectedOption.dataset.price});
        
        // إذا تم اختيار وحدة فرعية من الجدول product_units
        if (selectedOption.value && selectedOption.dataset.price !== '' && selectedOption.dataset.price !== 'NaN') {
            const retailPrice = parseFloat(selectedOption.dataset.price);
            const wholesalePrice = parseFloat(selectedOption.dataset.wholesalePrice);
            
            console.log('Unit prices:', {retailPrice, wholesalePrice, isValidRetail: !isNaN(retailPrice), customerType: currentCustomerType});
            
            // تحديد السعر بناءً على نوع العميل (قطاعي = سعر البيع دائماً)
            if (currentCustomerType === 'wholesale' && !isNaN(wholesalePrice) && wholesalePrice > 0) {
                newPrice = wholesalePrice;
            } else {
                newPrice = !isNaN(retailPrice) && retailPrice > 0 ? retailPrice : newPrice; // Fallback to inventory.selling_price
            }
        } else {
            // الوحدة الأساسية - استخدام سعر المنتج الأساسي
        newPrice = (currentCustomerType === 'wholesale' && inventory.wholesale_price != null) 
                ? parseFloat(inventory.wholesale_price) 
                : parseFloat(inventory.selling_price);
        console.log('💰 Price calculated:', { customerType: currentCustomerType, newPrice, inventorySelling: inventory.selling_price, inventoryWholesale: inventory.wholesale_price });
        }
        
        if (isNaN(newPrice) || newPrice <= 0) {
            newPrice = parseFloat(inventory.selling_price) || 0;
            console.warn('🛡️ NaN/Zero price fallback to inventory.selling_price:', newPrice);
        }
        priceInput.value = newPrice.toFixed(2);
        console.log('📝 Price SET to input:', newPrice.toFixed(2), 'Input value:', priceInput.value);
        validateQuantity(row);
        calculateRowTotal(row);
    }

    // Attach via event delegation for dynamically added rows
    document.getElementById('items-container').addEventListener('change', function(e) {
        if (e.target.classList.contains('unit-select')) {
            handleUnitChange(e.target);
        }
    });

    // --- Searchable Dropdown Logic ---
    let isProgrammaticUpdate = false;
    
    document.getElementById('items-container').addEventListener('input', function(e) {
        if (e.target.classList.contains('searchable-dropdown-input') && !isProgrammaticUpdate) {
            filterDropdown(e.target);
        }
    });

     document.getElementById('items-container').addEventListener('focusin', function(e) {
        if (e.target.classList.contains('searchable-dropdown-input')) {
            e.target.closest('.searchable-dropdown').querySelector('.searchable-dropdown-list').classList.add('show');
        }
    });

    document.getElementById('items-container').addEventListener('click', function(e) {
        const itemEl = e.target.closest('.searchable-dropdown-item');
        if (itemEl) {
            selectDropdownItem(itemEl);
        }
    });

    // Global click to hide dropdown
    document.addEventListener('click', function(e) {
        const openDropdownList = document.querySelector('.searchable-dropdown-list.show');
        if (openDropdownList && !openDropdownList.closest('.searchable-dropdown').contains(e.target)) {
            openDropdownList.classList.remove('show');
        }
    });

    // --- Other Form Logic ---
    document.getElementById('payment_method').addEventListener('change', handlePaymentMethodChange);
    document.getElementById('branch_id').addEventListener('change', handleBranchChange);
    document.getElementById('barcode-input').addEventListener('keypress', function(e) {
        if(e.key === 'Enter') {
            e.preventDefault();
            handleBarcodeScan(e);
        }
    });

    // Live calculation listeners
    ['discount', 'tax', 'paid_amount_display'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('input', () => {
            calculateTotal();
            updatePaymentPreview();
        });
    });


    // --- CORE FUNCTIONS ---

    function filterDropdown(input) {
        const searchTerm = input.value.toLowerCase().trim();
        const dropdown = input.closest('.searchable-dropdown');
        const list = dropdown.querySelector('.searchable-dropdown-list');
        const branchId = document.getElementById('branch_id').value;

        if (searchTerm.length < 1) {
            list.classList.remove('show');
            return;
        }

        // فلترة البيانات في الذاكرة لسرعة الاستجابة
        const filtered = allShopInventories.filter(item => 
            item.branch_id == branchId && 
            (item.product_name.toLowerCase().includes(searchTerm) || 
             (item.barcode && item.barcode.toLowerCase().includes(searchTerm)))
        ).slice(0, 15); // عرض أول 15 نتيجة فقط للأداء

        list.innerHTML = '';
        if (filtered.length === 0) {
            list.innerHTML = '<div class="searchable-dropdown-no-results">لا توجد نتائج مطابقة</div>';
        } else {
            filtered.forEach(item => {
                const itemEl = document.createElement('div');
                itemEl.className = 'searchable-dropdown-item';
                itemEl.dataset.value = item.id;
                itemEl.dataset.price = item.selling_price;
                itemEl.dataset.wholesalePrice = item.wholesale_price || item.selling_price;
                itemEl.dataset.quantity = item.quantity;
                itemEl.dataset.name = item.product_name;
                itemEl.dataset.barcode = item.barcode || '';
                
                itemEl.innerHTML = `
                    <span class="item-name">${item.product_name}</span>
                    <div class="item-details">
                        <span class="item-price">${parseFloat(item.selling_price).toFixed(2)} ج.م</span>
                        <span class="item-quantity">المخزن: ${item.quantity}</span>
                        <span class="badge badge-info py-0 px-1" style="font-size:9px">${item.unit || 'قطعة'}</span>
                        ${item.barcode ? `<span class="badge badge-light text-muted" style="font-size:9px">${item.barcode}</span>` : ''}
                    </div>
                `;
                list.appendChild(itemEl);
            });
        }
        list.classList.add('show');
    }

    function selectDropdownItem(item) {
        const dropdown = item.closest('.searchable-dropdown');
        const list = dropdown.querySelector('.searchable-dropdown-list');
        const invId = item.dataset.value;
        const inventory = allShopInventories.find(i => i.id == invId);

        if (inventory) {
            updateRowWithInventory(dropdown.closest('.item-row'), inventory);
        }
        list.classList.remove('show');
    }

    function updateRowWithInventory(row, inventory) {
        isProgrammaticUpdate = true;
        row.querySelector('.searchable-dropdown-input').value = inventory.product_name;
        row.querySelector('.inventory-id-input').value = inventory.id;
        
        // Populate unit dropdown
        const unitSelect = row.querySelector('.unit-select');
        
        // البحث عن ID الوحدة الأساسية من خلال اسمها الموجود في جدول المخزون
        const foundUnit = baseUnits.find(u => u.name === inventory.unit);
        const baseUnitId = foundUnit ? foundUnit.id : '';
        const basicUnitName = inventory.unit || 'قطعة';
        unitSelect.innerHTML = `<option value="${baseUnitId}">${basicUnitName} (أساسية)</option>`;
        
        const units = productUnits[inventory.id] || [];
        units.forEach(unit => {
            const option = document.createElement('option');
            option.value = unit.id;
            option.textContent = unit.unit_name + ' (' + unit.conversion_factor + 'x)';
            
            // تخزين أسعار الوحدة من جدول product_units، مع استخدام أسعار المنتج كاحتياط
            // Force different prices for units to test change detection
            // إصلاح نهائي: السعر دائماً مختلف لكل وحدة للاختبار
            const baseRetail = parseFloat(inventory.selling_price) || 10;
            const baseWholesale = parseFloat(inventory.wholesale_price) || 12;
            // قطاعي/بدون عميل = selling_price الوحدة، جملة = wholesale_price
            const unitRetail = unit.selling_price && !isNaN(parseFloat(unit.selling_price)) ? parseFloat(unit.selling_price) : parseFloat(inventory.selling_price);
            const unitWholesale = unit.wholesale_price && !isNaN(parseFloat(unit.wholesale_price)) ? parseFloat(unit.wholesale_price) : parseFloat(inventory.wholesale_price || inventory.selling_price);
            console.log(`✅ Unit ${unit.id}: RAW selling_price="${unit.selling_price}", PARSED retail=${unitRetail.toFixed(2)}, wholesale=${unitWholesale.toFixed(2)}`);
            option.dataset.price = unitRetail.toFixed(2);
            option.dataset.wholesalePrice = unitWholesale.toFixed(2);
            console.log(`✅ Unit ${unit.id} (${unit.unit_name}): RAW=${unit.price}, PARSED=${unitRetail.toFixed(2)}, wholesale=${unitWholesale.toFixed(2)}`);
            
            option.dataset.factor = unit.conversion_factor;
            unitSelect.appendChild(option);
        });

        // استدعاء دالة تغيير الوحدة لتحديد السعر الأولي بناءً على نوع العميل والوحدة الافتراضية
        handleUnitChange(unitSelect);

        isProgrammaticUpdate = false;
    }

    function refreshAllRowPrices() {
        const rows = document.querySelectorAll('.item-row');
        rows.forEach(row => {
            const unitSelect = row.querySelector('.unit-select');
            if (unitSelect) {
                handleUnitChange(unitSelect);
            }
        });
    }

    function calculateRowTotal(row) {
        const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        row.querySelector('.total-input').value = (quantity * price).toFixed(2);
        calculateTotal();
    }

    function calculateTotal() {
        let subtotal = 0;
        const rows = document.querySelectorAll('.item-row');
        rows.forEach(row => {
            subtotal += parseFloat(row.querySelector('.total-input').value) || 0;
        });

        const discount = parseFloat(document.getElementById('discount').value) || 0;
        const tax = parseFloat(document.getElementById('tax').value) || 0;
        const finalTotal = subtotal - discount + tax;
        
        document.getElementById('final-total-display').textContent = finalTotal.toLocaleString('ar-EG', { minimumFractionDigits: 2 });
        document.getElementById('final-total').value = finalTotal.toFixed(2);
        document.getElementById('remaining_balance').value = Math.max(0, finalTotal - (parseFloat(document.getElementById('paid_amount').value) || 0)).toFixed(2);

        // حساب المديونية لتحديث المبلغ المدفوع تلقائياً إذا لزم الأمر
        const customerDebtEl = document.getElementById('customer-debt');
        let currentDebt = 0;
        if (customerDebtEl && document.getElementById('customer-debt-box').style.display !== 'none') {
            currentDebt = parseFloat(customerDebtEl.dataset.value) || 0;
        }

        // Auto-fill paid_amount for Cash/Electronic (Invoice + Debt)
        const method = document.getElementById('payment_method').value;
        if((method === 'cash' || method === 'electronic') && !document.getElementById('paid_amount_display').dataset.userModified) {
            document.getElementById('paid_amount_display').value = (finalTotal + currentDebt).toFixed(2);
        }
        
        updatePaymentPreview();
    }
    
    document.getElementById('paid_amount_display').addEventListener('input', function() {
        this.dataset.userModified = "true";
    });

    function updatePaymentPreview() {
        const finalTotal = parseFloat(document.getElementById('final-total').value) || 0;
        const totalPaidInput = parseFloat(document.getElementById('paid_amount_display').value) || 0;
        const paymentMethod = document.getElementById('payment_method').value;

        const customerDebtEl = document.getElementById('customer-debt');
        let currentDebt = 0;
        const isDebtVisible = document.getElementById('customer-debt-box').style.display !== 'none';
        if (customerDebtEl && isDebtVisible) {
            currentDebt = parseFloat(customerDebtEl.dataset.value) || 0;
        }

        // Logic to split payment between current invoice and prior debt
        let paidForInvoice = 0;
        let paidForPriorDebt = 0;

        if (totalPaidInput >= finalTotal) {
            paidForInvoice = finalTotal;
            paidForPriorDebt = totalPaidInput - finalTotal;
        } else {
            paidForInvoice = totalPaidInput;
            paidForPriorDebt = 0;
        }

        document.getElementById('paid_amount').value = paidForInvoice.toFixed(2);
        document.getElementById('prior_debt_payment').value = paidForPriorDebt.toFixed(2);

        const totalRequired = currentDebt + finalTotal;
        const totalRemaining = totalRequired - totalPaidInput;
        
        // المتبقي بناءً على إجمالي المطلوب (الفاتورة + المديونية)
        document.getElementById('preview-remaining').textContent = totalRemaining.toFixed(2) + ' ج.م';
        
        // المتبقي من الفاتورة الحالية فقط (للحفظ في قاعدة البيانات)
        const remainingOnInvoice = finalTotal - paidForInvoice;
        document.getElementById('remaining_balance').value = remainingOnInvoice.toFixed(2);

        const statusEl = document.getElementById('preview-status');
        let statusText = 'تحت الحساب', statusClass = 'badge-secondary';
        if (remainingOnInvoice === 0 && finalTotal > 0) {
            statusText = 'مدفوعة كاملاً';
            statusClass = 'badge-success';
        } else if (paymentMethod === 'installment') {
            statusText = 'آجل/تقسيط';
            statusClass = 'badge-warning text-dark';
        } else if (totalPaidInput > 0 && remainingOnInvoice > 0) {
            statusText = 'مدفوعة جزئياً';
            statusClass = 'badge-info';
        }
        statusEl.textContent = statusText;
        statusEl.className = `badge badge-status ${statusClass}`;

        const debtAfterEl = document.getElementById('debt-after-payment');
        const newDebtEl = document.getElementById('new-debt');

        if (customerDebtEl && customerDebtEl.textContent !== '-' && isDebtVisible) {
            const totalRow = document.getElementById('total-with-debt-row');
            
            if (currentDebt !== 0) {
                totalRow.style.display = 'flex';
                document.getElementById('total-with-debt-display').textContent = totalRequired.toLocaleString('ar-EG', { minimumFractionDigits: 2 });
            } else {
                totalRow.style.display = 'none';
            }
            
            debtAfterEl.style.display = 'inline';
            newDebtEl.textContent = totalRemaining.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            
            // تغيير اللون بناءً على الحالة (أحمر إذا زادت، أخضر إذا نقصت)
            if (totalRemaining > currentDebt) {
                newDebtEl.className = 'text-danger font-weight-bold';
            } else {
                newDebtEl.className = 'text-success font-weight-bold';
            }
        }
    }

    function parseValue(text) {
        if (!text) return 0;
        let cleaned = text.toString().replace(/,/g, '').replace(/[^\d.]/g, '');
        return parseFloat(cleaned) || 0;
    }

    function validateQuantity(row) {
        const quantityInput = row.querySelector('.quantity-input');
        const inventoryId = row.querySelector('.inventory-id-input').value;
        if (!inventoryId) return;

        const inventory = allShopInventories.find(item => item.id == inventoryId);
        const availableBaseQuantity = parseFloat(inventory.quantity);
        const unitSelect = row.querySelector('.unit-select');
        const selectedOption = unitSelect.options[unitSelect.selectedIndex];
        const factor = selectedOption && selectedOption.dataset.factor ? parseFloat(selectedOption.dataset.factor) : 1;
        const availableInUnit = Math.floor(availableBaseQuantity / factor);
        const currentQuantity = parseFloat(quantityInput.value);

        if (currentQuantity > availableInUnit) {
            alert(`الكمية المطلوبة (${currentQuantity} ${selectedOption && selectedOption.text ? selectedOption.text.split(' ')[0] : inventory.unit}) تجاوزت الكمية المتاحة (${availableInUnit})`);
            quantityInput.value = availableInUnit;
        }
        calculateRowTotal(row);
    }

    function handlePaymentMethodChange() {
        const method = this.value;
        const paidAmountInput = document.getElementById('paid_amount_display');

        if (method === 'cash' || method === 'electronic') {
            paidAmountInput.readOnly = true;
            delete paidAmountInput.dataset.userModified; // السماح للنظام بتحديث القيمة تلقائياً
        } else {
            paidAmountInput.readOnly = false;
        }

        const isInstallment = method === 'installment';
        if (isInstallment && !document.getElementById('customer_id').value) {
            alert('يجب اختيار عميل أولاً للدفع بالقسط.');
            this.value = 'cash'; // Revert
            handlePaymentMethodChange.call(this);
            return;
        }
        calculateTotal();
    }

    function handleBranchChange() {
        const container = document.getElementById('items-container');
        while (container.children.length > 1) {
            container.removeChild(container.lastChild);
        }
        const firstRow = document.querySelector('.item-row');
        firstRow.querySelectorAll('input').forEach(input => {
            if(input.name !== 'items[0][quantity]') input.value = '';
        });
        firstRow.querySelectorAll('select').forEach(select => {
            select.innerHTML = '<option value="">-- الوحدة الأساسية --</option>';
        });
        firstRow.querySelector('.quantity-input').value = '1';

        initializeRow(firstRow);
        calculateTotal();
        updateItemsCount();
    }

    function handleBarcodeScan(e) {
        const barcode = e.target.value.trim();
        if (!barcode) return;
        
        const branchId = document.getElementById('branch_id').value; // This is correct for sales-invoices
        const inventoryItem = allShopInventories.find(item => item.barcode === barcode && item.branch_id == branchId);

        if (inventoryItem) {
            addProductByInventory(inventoryItem);
            e.target.value = ''; // Clear input
        }
    }

    function addProductByInventory(inventoryItem) {
        let existingRow = null;
        document.querySelectorAll('.item-row').forEach(row => {
            if (row.querySelector('.inventory-id-input').value == inventoryItem.id) {
                existingRow = row;
            }
        }); 

        if (existingRow) {
            const quantityInput = existingRow.querySelector('.quantity-input');
            quantityInput.value = (parseFloat(quantityInput.value) || 0) + 1;
            validateQuantity(existingRow);
            calculateRowTotal(existingRow);
        } else {
            const firstRow = document.querySelector('.item-row');
            const firstInput = firstRow.querySelector('.inventory-id-input');
            if (!firstInput.value) {
                updateRowWithInventory(firstRow, inventoryItem);
            } else {
                document.getElementById('add-item').click();
                const newRow = document.querySelector('#items-container .item-row:last-child');
                updateRowWithInventory(newRow, inventoryItem);
            }
        }
    }
    
    function updateItemsCount() {
        document.getElementById('items-count').textContent = document.querySelectorAll('.item-row').length;
    }

    document.getElementById('pay-full-btn').addEventListener('click', function() {
        const finalTotal = parseFloat(document.getElementById('final-total').value) || 0;
        const currentDebt = parseFloat(document.getElementById('customer-debt').dataset.value) || 0;
        document.getElementById('paid_amount_display').value = (finalTotal + currentDebt).toFixed(2);
        updatePaymentPreview();
    });

    // تفعيل زر كشف الحساب
    document.getElementById('show-statement').addEventListener('click', function() {
        const customerId = document.getElementById('customer_id').value;
        if (customerId) {
            // فتح صفحة العميل أو كشف الحساب في نافذة جديدة
            window.open('{{ url("customers") }}/' + customerId, '_blank');
        } else {
            alert('يرجى اختيار عميل أولاً لعرض كشف الحساب.');
        }
    });

    // Initialize payment method state on load
    handlePaymentMethodChange.call(document.getElementById('payment_method'));
});
</script>
@endsection
