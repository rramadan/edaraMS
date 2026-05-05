@extends('layouts.app')

@section('title', 'إدارة الطاولات - الكافيه')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="mb-0">إدارة الطاولات</h4>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTableModal">
                                <i class="fas fa-plus"></i> إضافة طاولة
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Table Grid -->
                    <div class="row" id="tablesGrid">
                        @foreach($tables as $table)
                        <div class="col-md-3 col-sm-6 mb-4">
                            <div class="card table-card {{ $table->status === 'occupied' ? 'border-danger' : ($table->status === 'reserved' ? 'border-warning' : 'border-success') }}">
                                <div class="card-header bg-{{ $table->status === 'occupied' ? 'danger' : ($table->status === 'reserved' ? 'warning' : 'success') }} text-white text-center">
                                    <h5 class="mb-0">طاولة {{ $table->table_number }}</h5>
                                </div>
                                <div class="card-body text-center">
                                    <i class="fas fa-chair fa-3x mb-3 text-muted"></i>
                                    <p class="mb-1">{{ $table->chairs }} كرسي</p>
                                    <span class="badge bg-{{ $table->status === 'occupied' ? 'danger' : ($table->status === 'reserved' ? 'warning' : 'success') }}">
                                        {{ $table->status === 'occupied' ? 'مشغولة' : ($table->status === 'reserved' ? 'محجوزة' : 'فارغة') }}
                                    </span>
                                    
                                    @if($table->currentOrder)
                                    <div class="mt-2">
                                        <small class="text-muted">طلب #{{ $table->currentOrder->order_number }}</small>
                                        <br>
                                        <strong>{{ number_format($table->currentOrder->total, 2) }} ج.م</strong>
                                    </div>
                                    @endif
                                </div>
                                <div class="card-footer">
                                    <div class="btn-group w-100">
                                        @if($table->status === 'empty')
                                        <button class="btn btn-sm btn-success" onclick="changeStatus({{ $table->id }}, 'occupied')">
                                            <i class="fas fa-check"></i> تشغيل
                                        </button>
                                        <button class="btn btn-sm btn-warning" onclick="changeStatus({{ $table->id }}, 'reserved')">
                                            <i class="fas fa-calendar"></i> حجز
                                        </button>
                                        @else
                                        <button class="btn btn-sm btn-outline-secondary" onclick="changeStatus({{ $table->id }}, 'empty')">
                                            <i class="fas fa-check"></i> إفراغ
                                        </button>
                                        @endif
                                        <button class="btn btn-sm btn-outline-primary" onclick="editTable({{ $table->id }})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteTable({{ $table->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    <!-- View Orders Button -->
                                    <button class="btn btn-sm btn-info w-100 mt-2" onclick="viewTableOrders({{ $table->id }}, '{{ $table->table_number }}')">
                                        <i class="fas fa-list"></i> الطلبات
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Table Modal -->
<div class="modal fade" id="addTableModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('cafe.tables.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">إضافة طاولة جديدة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>رقم الطاولة</label>
                        <input type="text" class="form-control" name="table_number" required>
                    </div>
                    <div class="mb-3">
                        <label>عدد الكراسي</label>
                        <input type="number" class="form-control" name="chairs" required min="1" value="4">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn btn-primary">إضافة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Table Orders Modal -->
<div class="modal fade" id="tableOrdersModal" tabindex="-1" style="z-index: 1055;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">طلبات طاولة <span id="modalTableNumber"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="tableOrdersContent">
                <div class="text-center">
                    <i class="fas fa-spinner fa-spin fa-3x"></i>
                    <p>جاري تحميل الطلبات...</p>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <div>
                    <button type="button" class="btn btn-success" id="payAllBtn" onclick="showBulkPaymentModal()" style="display: none;">
                        <i class="fas fa-money-bill-wave"></i> دفع الكل
                    </button>
                    <button type="button" class="btn btn-warning ms-2" id="printAllBtn" onclick="printTableOrders()" style="display: none;">
                        <i class="fas fa-print"></i> طباعة
                    </button>
                </div>
                <div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="tablePaymentModal" tabindex="-1" style="z-index: 1060;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">دفع الطلب #<span id="paymentOrderNumber"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>طريقة الدفع</label>
                    <select class="form-select" id="tablePaymentMethod">
                        <option value="cash">كاش</option>
                        <option value="visa">فيزا</option>
                        <option value="wallet">محفظة</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>المبلغ المدفوع</label>
                    <input type="number" class="form-control" id="tableAmountPaid" step="0.01">
                </div>
                <div class="alert alert-info">
                    <strong>الإجمالي: </strong> <span id="tableModalTotal">0.00</span> ج.م
                </div>
                <div class="alert alert-success d-none" id="tableChangeAlert">
                    <strong>الباقي: </strong> <span id="tableChangeAmount">0.00</span> ج.م
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" id="processTablePaymentBtn" onclick="processTablePayment()">تأكيد الدفع</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentTableId = null;
let currentOrderId = null;
let currentOrderTotal = 0;
let currentOrdersTotal = 0;

function changeStatus(tableId, status) {
    fetch(`{{ route('cafe.tables.status') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            table_id: tableId,
            status: status
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function editTable(tableId) {
    // Implementation for edit modal
    alert('تحرير الطاولة: ' + tableId);
}

function deleteTable(tableId) {
    if (confirm('هل أنت متأكد من حذف هذه الطاولة؟')) {
        fetch(`/cafe/tables/${tableId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'لا يمكن حذف الطاولة');
            }
        });
    }
}

function viewTableOrders(tableId, tableNumber) {
    currentTableId = tableId;
    document.getElementById('modalTableNumber').textContent = tableNumber;
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('tableOrdersModal'));
    modal.show();
    
    // Load orders
    fetch(`{{ route('cafe.tables.orders', ['id' => ':tableId']) }}`.replace(':tableId', tableId), {
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        displayOrders(data);
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('tableOrdersContent').innerHTML = 
            '<div class="alert alert-danger">حدث خطأ في تحميل الطلبات</div>';
    });
}

function displayOrders(data) {
    const container = document.getElementById('tableOrdersContent');
    const { orders, settings } = data;
    
    // Reset totals
    currentOrdersTotal = 0;
    document.getElementById('payAllBtn').style.display = 'none';
    document.getElementById('printAllBtn').style.display = 'none';
    
    if (!orders || orders.length === 0) {
        container.innerHTML = '<div class="text-center text-muted p-4"><i class="fas fa-inbox fa-3x mb-3"></i><p>لا توجد طلبات غير مدفوعة لهذا اليوم</p></div>';
        return;
    }
    
    let html = '';
    
    orders.forEach(order => {
        const statusClass = getStatusClass(order.payment_status);
        const statusText = getStatusText(order.payment_status, order.status);
        
        html += `
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <strong>طلب #${order.order_number}</strong>
                        <small class="text-muted">${new Date(order.created_at).toLocaleString('ar-EG')}</small>
                    </div>
                    <div>
                        <span class="badge ${statusClass}">${statusText}</span>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>المنتج</th>
                                <th>السعر</th>
                                <th>الكمية</th>
                                <th>الإجمالي</th>
                            </tr>
                        </thead>
                        <tbody>
        `;
        
        if (order.items && order.items.length > 0) {
            order.items.forEach(item => {
                const productName = item.product ? item.product.product_name : 'منتج محذوف';
                html += `
                    <tr>
                        <td>${productName}</td>
                        <td>${parseFloat(item.unit_price).toFixed(2)} ج.م</td>
                        <td>${item.quantity}</td>
                        <td>${parseFloat(item.total_price).toFixed(2)} ج.م</td>
                    </tr>
                `;
            });
        } else {
            html += '<tr><td colspan="4" class="text-center text-muted">لا توجد أصناف</td></tr>';
        }
        
        html += `
                        </tbody>
                    </table>
                    <div class="border-top pt-2">
                        <div class="d-flex justify-content-between">
                            <span>المجموع:</span>
                            <span>${parseFloat(order.subtotal).toFixed(2)} ج.م</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>الضريبة (${settings.tax_percentage}%):</span>
                            <span>${parseFloat(order.tax_amount || 0).toFixed(2)} ج.م</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>الخدمة (${settings.service_charge_percentage}%):</span>
                            <span>${parseFloat(order.service_charge || 0).toFixed(2)} ج.م</span>
                        </div>
                        ${order.discount_amount > 0 ? `
                        <div class="d-flex justify-content-between">
                            <span>الخصم:</span>
                            <span>-${parseFloat(order.discount_amount).toFixed(2)} ج.م</span>
                        </div>
                        ` : ''}
                        <div class="d-flex justify-content-between fw-bold">
                            <span>الإجمالي:</span>
                            <span class="text-success">${parseFloat(order.total_with_extras || order.total).toFixed(2)} ج.م</span>
                        </div>
                    </div>
                </div>
        `;
        
        // Add payment button for unpaid orders
        if (order.payment_status !== 'paid') {
            const orderTotal = parseFloat(order.total_with_extras || order.total);
            currentOrdersTotal += orderTotal;
            
            html += `
                <div class="card-footer">
                    <button class="btn btn-primary w-100" onclick="showPaymentModal(${order.id}, ${orderTotal}, '${order.order_number}')">
                        <i class="fas fa-credit-card"></i> دفع الآن
                    </button>
                </div>
            `;
        }
        
        html += '</div>';
    });
    
    // Fix precision issues
    currentOrdersTotal = Math.round(currentOrdersTotal * 100) / 100;
    
    // Add total and pay all button if there are unpaid orders
    if (currentOrdersTotal > 0) {
        html += `
            <div class="card bg-light mt-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <strong>إجمالي الطلبات: </strong>
                        <span class="text-success fs-5">${currentOrdersTotal.toFixed(2)} ج.م</span>
                    </div>
                </div>
            </div>
        `;
        document.getElementById('payAllBtn').style.display = 'inline-block';
        document.getElementById('printAllBtn').style.display = 'inline-block';
    }
    
    container.innerHTML = html;
}

function getStatusClass(paymentStatus) {
    switch(paymentStatus) {
        case 'paid': return 'bg-success';
        case 'partial': return 'bg-warning';
        default: return 'bg-danger';
    }
}

function getStatusText(paymentStatus, orderStatus) {
    if (paymentStatus === 'paid') return 'مدفوع';
    if (paymentStatus === 'partial') return 'مدفوع جزئياً';
    if (orderStatus === 'cancelled') return 'ملغى';
    return 'غير مدفوع';
}

function showPaymentModal(orderId, total, orderNumber) {
    currentOrderId = orderId;
    currentOrderTotal = Math.round(parseFloat(total) * 100) / 100;
    
    document.getElementById('paymentOrderNumber').textContent = orderNumber;
    document.getElementById('tableModalTotal').textContent = currentOrderTotal.toFixed(2);
    document.getElementById('tableAmountPaid').value = currentOrderTotal.toFixed(2);
    document.getElementById('tableChangeAlert').classList.add('d-none');
    
    // Close orders modal and open payment modal
    const ordersModal = bootstrap.Modal.getInstance(document.getElementById('tableOrdersModal'));
    ordersModal.hide();
    
    setTimeout(() => {
        const paymentModal = new bootstrap.Modal(document.getElementById('tablePaymentModal'));
        paymentModal.show();
    }, 300);
}

function processTablePayment() {
    const paymentMethod = document.getElementById('tablePaymentMethod').value;
    const amountPaid = parseFloat(document.getElementById('tableAmountPaid').value);
    const totalAmount = currentOrderTotal;
    
    if (isNaN(amountPaid) || amountPaid <= 0) {
        alert('يرجى إدخال مبلغ صحيح');
        return;
    }
    
    // Client-side validation: check if amount paid is sufficient (with small tolerance for floating point)
    const tolerance = 0.05;
    if (amountPaid + tolerance < totalAmount) {
        alert('المبلغ المدفوع أقل من الإجمالي!\nالمطلوب: ' + totalAmount.toFixed(2) + ' ج.م\nالمدفوع: ' + amountPaid.toFixed(2) + ' ج.م');
        return;
    }
    
    const btn = document.getElementById('processTablePaymentBtn');
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'جاري المعالجة...';
    
    fetch(`{{ route('cafe.tables.payment', ['orderId' => ':orderId']) }}`.replace(':orderId', currentOrderId), {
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
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            printTableOrders(currentOrderId); // استدعاء الطباعة تلقائياً مع رقم الطلب
            alert('تم الدفع بنجاح!' + (data.change > 0 ? '\nالباقي: ' + data.change.toFixed(2) + ' ج.م' : ''));
            
            // Close payment modal
            const paymentModal = bootstrap.Modal.getInstance(document.getElementById('tablePaymentModal'));
            paymentModal.hide();
            
            // Reload orders
            viewTableOrders(currentTableId, document.getElementById('modalTableNumber').textContent);
        } else {
            alert(data.message || 'حدث خطأ');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ في الخادم');
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = originalText;
    });
}

// Calculate change when amount paid changes
document.getElementById('tableAmountPaid').addEventListener('input', function() {
    const amountPaid = parseFloat(this.value) || 0;
    const change = amountPaid - currentOrderTotal;
    
    const changeAlert = document.getElementById('tableChangeAlert');
    if (change > 0) {
        document.getElementById('tableChangeAmount').textContent = change.toFixed(2);
        changeAlert.classList.remove('d-none');
    } else {
        changeAlert.classList.add('d-none');
    }
});

function showBulkPaymentModal() {
    if (currentOrdersTotal <= 0) {
        alert('لا توجد طلبات للدفع');
        return;
    }
    
    document.getElementById('paymentOrderNumber').textContent = 'جميع الطلبات';
    document.getElementById('tableModalTotal').textContent = currentOrdersTotal.toFixed(2);
    document.getElementById('tableAmountPaid').value = currentOrdersTotal.toFixed(2);
    document.getElementById('tableChangeAlert').classList.add('d-none');
    
    // Change button text for bulk payment
    const btn = document.getElementById('processTablePaymentBtn');
    btn.setAttribute('data-bulk', 'true');
    btn.textContent = 'دفع الكل';
    btn.onclick = processBulkPayment;
    
    // Close orders modal and open payment modal
    const ordersModal = bootstrap.Modal.getInstance(document.getElementById('tableOrdersModal'));
    ordersModal.hide();
    
    setTimeout(() => {
        const paymentModal = new bootstrap.Modal(document.getElementById('tablePaymentModal'));
        paymentModal.show();
    }, 300);
}

function processBulkPayment() {
    const paymentMethod = document.getElementById('tablePaymentMethod').value;
    const amountPaid = parseFloat(document.getElementById('tableAmountPaid').value);
    const totalAmount = currentOrdersTotal;
    
    if (isNaN(amountPaid) || amountPaid <= 0) {
        alert('يرجى إدخال مبلغ صحيح');
        return;
    }
    
    // Client-side validation: check if amount paid is sufficient (with small tolerance for floating point)
    const tolerance = 0.05;
    if (amountPaid + tolerance < totalAmount) {
        alert('المبلغ المدفوع أقل من الإجمالي!\nالمطلوب: ' + totalAmount.toFixed(2) + ' ج.م\nالمدفوع: ' + amountPaid.toFixed(2) + ' ج.م');
        return;
    }
    
    const btn = document.getElementById('processTablePaymentBtn');
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'جاري المعالجة...';
    
    fetch(`{{ route('cafe.tables.bulk-payment') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            table_id: currentTableId,
            payment_method: paymentMethod,
            amount_paid: amountPaid
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            printTableOrders(null, data.paid_order_ids); // استدعاء الطباعة تلقائياً للطلبات المدفوعة فقط
            alert('تم دفع ' + data.orders_count + ' طلبات بنجاح!' + (data.change > 0 ? '\nالباقي: ' + data.change.toFixed(2) + ' ج.م' : ''));
            
            // Close payment modal
            const paymentModal = bootstrap.Modal.getInstance(document.getElementById('tablePaymentModal'));
            paymentModal.hide();
            
            // Reset button for single payment
            btn.removeAttribute('data-bulk');
            btn.textContent = 'تأكيد الدفع';
            btn.onclick = processTablePayment;
            
            // Reload page to get updated table status
            location.reload();
        } else {
            alert(data.message || 'حدث خطأ');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ في الخادم');
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = originalText;
    });
}

function printTableOrders(orderId = null, orderIds = null) {
    if (!currentTableId) return;
    
    let url = `{{ url('cafe/tables') }}/${currentTableId}/print?include_paid=1`;
    if (orderId) {
        url += `&order_id=${orderId}`;
    } else if (orderIds) {
        url += `&order_ids=${Array.isArray(orderIds) ? orderIds.join(',') : orderIds}`;
    }
    window.open(url, '_blank', 'width=800,height=600');
}
</script>
@endpush

<style>
.table-card {
    transition: transform 0.2s;
}
.table-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
</style>
