@extends('layouts.app')

@section('title', 'نقطة البيع - الكافيه')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Products Panel -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <select class="form-select" id="categoryFilter">
                                <option value="">كل التصنيفات</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="productSearch" placeholder="بحث عن منتج...">
                        </div>
                        <div class="col-md-3 text-end">
                            <span class="badge bg-warning" id="shiftStatus">
                                @if($currentShift)
                                شيفت مفتوح
                                @else
                                لا يوجد شيفت
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row" id="productsGrid">
                        @foreach($products as $categoryId => $categoryProducts)
                        @foreach($categoryProducts as $product)
                        <div class="col-md-3 col-6 mb-3 product-item" data-category="{{ $product->category_id }}">
                            <div class="card product-card h-100" onclick="addToOrder({{ $product->id }}, '{{ $product->product_name }}', {{ $product->selling_price }})">
                                <div class="card-body text-center p-2">
                                    <i class="fas fa-coffee fa-2x mb-2 text-muted"></i>
                                    <h6 class="mb-1">{{ $product->product_name }}</h6>
                                    <p class="text-primary mb-0">{{ number_format($product->selling_price, 2) }} ج.م</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Panel -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <div class="row">
                        <div class="col-6">
                            <h5 class="mb-0">الطلب</h5>
                            <small id="tableInfo"></small>
                        </div>
                        <div class="col-6 text-end">
                            <button class="btn btn-sm btn-light" onclick="newOrder()">
                                <i class="fas fa-plus"></i> طلب جديد
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <!-- Order Type & Table -->
                    <div class="p-3 border-bottom">
                        <div class="row">
                            <div class="col-6">
                                <label>نوع الطلب</label>
                                <select class="form-select form-select-sm" id="orderType" onchange="updateOrderType()">
                                    <option value="dine_in">داخل الصالة</option>
                                    <option value="take_away">تيك أواي</option>
                                    <option value="delivery">دليفري</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label>الطاولة</label>
                                <select class="form-select form-select-sm" id="tableSelect" onchange="updateTable()">
                                    <option value="">اختر طاولة</option>
                                    @foreach($tables as $table)
                                    <option value="{{ $table->id }}">{{ $table->table_number }} ({{ $table->chairs }} كرسي)</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div id="orderItems" style="max-height: 300px; overflow-y: auto;">
                        <div class="text-center text-muted p-4">
                            <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                            <p>اختر منتجات لإضافتها للطلب</p>
                        </div>
                    </div>

                    <!-- Totals -->
                    <div class="border-top p-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>المجموع:</span>
                            <span id="subtotal">0.00 ج.م</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>الضريبة ({{ $settings->tax_percentage }}%):</span>
                            <span id="tax">0.00 ج.م</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>الخدمة ({{ $settings->service_charge_percentage }}%):</span>
                            <span id="service">0.00 ج.م</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>الخصم (@if($settings->auto_discount > 0){{ $settings->auto_discount }}% @else(يدوي)@endif):</span>
                            <span id="discount">0.00 ج.م</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>الإجمالي:</strong>
                            <strong id="total" class="text-success">0.00 ج.م</strong>
                        </div>

                        <!-- Notes -->
                        <div class="mb-2">
                            <input type="text" class="form-control form-control-sm" id="orderNotes" placeholder="ملاحظات على الطلب">
                        </div>

                        <!-- Payment Buttons -->
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary btn-lg" onclick="showPaymentModal()">
                                <i class="fas fa-credit-card"></i> دفع
                            </button>
                            <button class="btn btn-warning" onclick="printKitchen()">
                                <i class="fas fa-print"></i> طباعة للمطبخ
                            </button>
                            <button class="btn btn-outline-danger" onclick="cancelOrder()">
                                <i class="fas fa-times"></i> إلغاء الطلب
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">الدفع</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>طريقة الدفع</label>
                    <select class="form-select" id="paymentMethod">
                        <option value="cash">كاش</option>
                        <option value="visa">فيزا</option>
                        <option value="wallet">محفظة</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>المبلغ المدفوع</label>
                    <input type="number" class="form-control" id="amountPaid" step="0.01">
                </div>
                <div class="alert alert-info">
                    <strong>الإجمالي: </strong> <span id="modalTotal">0.00</span> ج.م
                </div>
                <div class="alert alert-success d-none" id="changeAlert">
                    <strong>الباقي: </strong> <span id="changeAmount">0.00</span> ج.م
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" onclick="processPayment()">تأكيد الدفع</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.product-card {
    cursor: pointer;
    transition: transform 0.2s;
}
.product-card:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>
@endpush

@push('scripts')
<script>
let currentOrderId = null;
let orderItems = [];
let taxRate = {{ $settings->tax_percentage / 100 }};
let serviceRate = {{ $settings->service_charge_percentage / 100 }};
let autoDiscountRate = {{ $settings->auto_discount / 100 }};

function addToOrder(productId, productName, price) {
    const existingItem = orderItems.find(item => item.productId === productId);
    
    if (existingItem) {
        existingItem.quantity++;
    } else {
        orderItems.push({
            productId: productId,
            name: productName,
            price: price,
            quantity: 1
        });
    }

    updateOrderItems();

    // لا يتم حفظ الطلب في قاعدة البيانات إلا عند الضغط على "طلب جديد" (للطاولات) أو "دفع" (للتيك أواي والدليفري)
    // يتم حفظ المنتجات في قاعدة البيانات فقط في هذه الحالات
}

function updateOrderItems() {
    const container = document.getElementById('orderItems');
    
    if (orderItems.length === 0) {
        container.innerHTML = '<div class="text-center text-muted p-4"><i class="fas fa-shopping-cart fa-3x mb-3"></i><p>اختر منتجات لإضافتها للطلب</p></div>';
    } else {
        let html = '';
        orderItems.forEach((item, index) => {
            html += '<div class="d-flex justify-content-between align-items-center p-2 border-bottom"><div><strong>' + item.name + '</strong><br><small class="text-muted">' + item.price + ' ج.م × ' + item.quantity + '</small></div><div class="d-flex align-items-center"><button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity(' + index + ', -1)">-</button><span class="mx-2">' + item.quantity + '</span><button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity(' + index + ', 1)">+</button><button class="btn btn-sm btn-outline-danger ms-2" onclick="removeItem(' + index + ')"><i class="fas fa-trash"></i></button></div></div>';
        });
        container.innerHTML = html;
    }

    calculateTotals();
}

function updateQuantity(index, change) {
    const item = orderItems[index];
    if (!item) return;
    
    item.quantity += change;
    if (item.quantity <= 0) {
        orderItems.splice(index, 1);
    }

    // لا يتم حفظ الطلب في قاعدة البيانات إلا عند الضغط على "طلب جديد"
    updateOrderItems();
}

function removeItem(index) {
    const item = orderItems[index];
    if (!item) return;

    orderItems.splice(index, 1);
    
    // لا يتم حفظ الطلب في قاعدة البيانات إلا عند الضغط على "طلب جديد"
    updateOrderItems();
}

function calculateTotals() {
    let subtotal = 0;
    orderItems.forEach(item => {
        subtotal += item.price * item.quantity;
    });

    const autoDiscount = subtotal * autoDiscountRate;
    const tax = subtotal * taxRate;
    const service = subtotal * serviceRate;
    const total = subtotal + tax + service - autoDiscount;

    document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' ج.م';
    document.getElementById('tax').textContent = tax.toFixed(2) + ' ج.م';
    document.getElementById('service').textContent = service.toFixed(2) + ' ج.م';
    document.getElementById('discount').textContent = autoDiscount.toFixed(2) + ' ج.م';
    document.getElementById('total').textContent = total.toFixed(2) + ' ج.م';

    return total;
}

async function showPaymentModal() {
    // تحقق من وجود منتجات في الطلب
    if (orderItems.length === 0) {
        alert('الرجاء إضافة منتجات للطلب');
        return;
    }

    const total = calculateTotals();
    const safeTotal = Math.ceil(total * 100) / 100;
    document.getElementById('modalTotal').textContent = safeTotal.toFixed(2);
    document.getElementById('amountPaid').value = safeTotal.toFixed(2);
    new bootstrap.Modal(document.getElementById('paymentModal')).show();
}

async function processPayment() {
    const orderType = document.getElementById('orderType').value;
    const tableId = document.getElementById('tableSelect').value;

    if (orderItems.length === 0) {
        alert('الطلب فارغ، لا يمكن إتمام الدفع');
        return;
    }

    const paymentMethod = document.getElementById('paymentMethod').value;
    const amountPaid = parseFloat(document.getElementById('amountPaid').value);

    if (isNaN(amountPaid) || amountPaid <= 0) {
        alert('يرجى إدخال مبلغ صحيح');
        return;
    }
    
    if (amountPaid < parseFloat(document.getElementById('modalTotal').textContent)) {
        alert('يرجى إدخال مبلغ صحيح');
        return;
    }

    const confirmBtn = document.querySelector('#paymentModal .btn-primary');
    const originalText = confirmBtn.textContent;
    confirmBtn.disabled = true;
    confirmBtn.textContent = 'جاري المعالجة...';

    // للطلبات (تيك أواي، دليفري) أو الطلبات (داخل الصالة) التي لم يتم حفظها،
    // يتم إنشاء الطلب وحفظ المنتجات أولاً ثم إتمام عملية الدفع.
    if (!currentOrderId) {
        if (orderType === 'dine_in' && !tableId) {
            alert('الرجاء اختيار طاولة للطلبات داخل الصالة');
            confirmBtn.disabled = false;
            confirmBtn.textContent = originalText;
            return;
        }

        try {
            // 1. إنشاء الطلب
            const createResponse = await fetch('{{ route("cafe.pos.create-order") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ table_id: tableId || null, order_type: orderType })
            });

            if (!createResponse.ok) throw new Error('فشل إنشاء الطلب');
            const orderData = await createResponse.json();
            currentOrderId = orderData.id;

            // 2. إضافة جميع المنتجات للطلب
            for (const item of orderItems) {
                await fetch('{{ route("cafe.pos.add-item", ["orderId" => ":orderId"]) }}'.replace(':orderId', currentOrderId), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        order_id: currentOrderId,
                        product_id: item.productId,
                        quantity: item.quantity
                    })
                });
            }
            
            // تعطيل تغيير نوع الطلب بعد الإنشاء
            document.getElementById('orderType').disabled = true;
            if (orderType === 'dine_in') {
                document.getElementById('tableSelect').disabled = true;
            }

        } catch (error) {
            console.error('Order Creation Error:', error);
            alert('خطأ في إنشاء الطلب: ' + error.message);
            confirmBtn.disabled = false;
            currentOrderId = null; // إعادة تعيين الرقم التعريفي عند الفشل
            confirmBtn.textContent = originalText;
            return;
        }
    }

    fetch('{{ route("cafe.pos.payment", ["orderId" => ":orderId"]) }}'.replace(':orderId', currentOrderId), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            payment_method: paymentMethod,
            amount_paid: amountPaid
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('حدث خطأ في الخادم (' + response.status + ')');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            printKitchen(); // استدعاء الطباعة تلقائياً عند نجاح الدفع
            alert('تم الدفع بنجاح!');
            resetUI();
            const modal = bootstrap.Modal.getInstance(document.getElementById('paymentModal'));
            if (modal) modal.hide();
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Payment Error:', error);
        alert('خطأ: ' + error.message);
    })
    .finally(() => {
        confirmBtn.disabled = false;
        confirmBtn.textContent = originalText;
    });
}

async function newOrder() {
    const orderType = document.getElementById('orderType').value;
    const tableId = document.getElementById('tableSelect').value;
    
    // منطق الطاولات (Dine-in): زر "طلب جديد" يقوم بحفظ الطلب الحالي وإرساله للمطبخ ثم يمسح الشاشة
    if (orderType === 'dine_in') {
        // إذا لم يكن هناك منتجات، فقط امسح الشاشة
        if (orderItems.length === 0) {
             resetUI();
             return;
        }

        if (orderType === 'dine_in' && !tableId) {
            alert('الرجاء اختيار طاولة للطلبات داخل الصالة');
            return;
        }
        
        const newOrderBtn = document.querySelector('button[onclick="newOrder()"]');
        const originalHtml = newOrderBtn.innerHTML;
        newOrderBtn.disabled = true;
        newOrderBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';

        try {
            // 1. إنشاء الطلب
            const createResponse = await fetch('{{ route("cafe.pos.create-order") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ table_id: tableId || null, order_type: orderType })
            });

            if (!createResponse.ok) throw new Error('فشل إنشاء الطلب');
            const orderData = await createResponse.json();
            const newOrderId = orderData.id;

            // 2. إضافة جميع المنتجات للطلب الذي تم إنشاؤه
            for (const item of orderItems) {
                await fetch('{{ route("cafe.pos.add-item", ["orderId" => ":orderId"]) }}'.replace(':orderId', newOrderId), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        order_id: newOrderId,
                        product_id: item.productId,
                        quantity: item.quantity
                    })
                });
            }
            
            // 3. عرض رسالة نجاح وإعادة تعيين الواجهة لطلب جديد
            const tableSelect = document.getElementById('tableSelect');
            const selectedTable = tableId ? tableSelect.options[tableSelect.selectedIndex].text : null;
            
            showSuccessMessage('تم حفظ الطلب للطاولة: ' + selectedTable);
            resetUI();
            
        } catch (error) {
            console.error('Error creating order:', error);
            alert('خطأ في إنشاء الطلب: ' + error.message);
        } finally {
            newOrderBtn.disabled = false;
            newOrderBtn.innerHTML = originalHtml;
        }
    } 
    // منطق التيك أواي والدليفري: زر "طلب جديد" لا يحفظ الطلب، ويمنع إنشاء طلب جديد إذا كان هناك طلب حالي غير مدفوع
    else {
        if (orderItems.length > 0) {
            alert('لا يمكن عمل طلب جديد قبل دفع الطلب الحالي. يرجى الدفع أولاً أو إلغاء الطلب.');
            return;
        }
        // إذا لم يكن هناك منتجات، فقط امسح الشاشة
        resetUI();
    }
}

function resetUI() {
    currentOrderId = null;
    orderItems = [];
    document.getElementById('orderType').disabled = false;
    document.getElementById('tableSelect').disabled = false;
    document.getElementById('orderNotes').value = '';
    document.getElementById('tableInfo').innerHTML = '';
    updateOrderItems();
}


// دالة لإظهار رسائل النجاح
function showSuccessMessage(message) {
    // إنشاء عنصر الإشعار
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alertDiv.innerHTML = `
        <i class="fas fa-check-circle"></i> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);
    
    // إخفاء الإشعار بعد 3 ثوانٍ
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

function cancelOrder() {
    if (!currentOrderId) {
        resetUI();
        return;
    }
    
    if (confirm('هل أنت متأكد من إلغاء الطلب؟')) {
        fetch('{{ route("cafe.pos.cancel", ["orderId" => ":orderId"]) }}'.replace(':orderId', currentOrderId), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                newOrder();
            }
        });
    }
}

function printKitchen() {
    if (!currentOrderId) {
        alert('لا يوجد طلب نشط لطباعته');
        return;
    }
    
    fetch('{{ route("cafe.pos.print", ["orderId" => ":orderId"]) }}'.replace(':orderId', currentOrderId), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        alert('تم إرسال الطلب للمطبخ');
    });
}

function updateOrderType() {
    // يمكن إضافة منطق هنا لتحديث نوع الطلب في الخادم إذا لزم الأمر
    if (currentOrderId) {
        alert('لا يمكن تغيير نوع الطلب بعد بدء الطلب.');
    }
}

function updateTable() {
    // يمكن إضافة منطق هنا لتحديث الطاولة في الخادم إذا لزم الأمر
    if (currentOrderId) {
        alert('لا يمكن تغيير الطاولة بعد بدء الطلب.');
    }
}

document.getElementById('productSearch').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    document.querySelectorAll('.product-item').forEach(item => {
        const name = item.textContent.toLowerCase();
        item.style.display = name.includes(searchTerm) ? '' : 'none';
    });
});

document.getElementById('categoryFilter').addEventListener('change', function(e) {
    const categoryId = e.target.value;
    document.querySelectorAll('.product-item').forEach(item => {
        if (!categoryId || item.dataset.category === categoryId) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
});
</script>
@endpush
