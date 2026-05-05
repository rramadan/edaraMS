@extends("layouts.app")

@section("title", "إنشاء خطاب إيداع بنكي")

@section("header-title", "خطابات الإيداع للموردين")
@section("header-subtitle", "إنشاء خطابات إيداع بنكي للموردين")

@section("content")
<div class="container-fluid">
    <!-- Header Actions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">إنشاء خطاب إيداع بنكي جديد</h4>
                    <p class="text-muted mb-0">قم باختيار الموردين وإدخال مبالغ الإيداع المطلوبة</p>
                </div>
                <div>
                    <a href="{{ route("suppliers.letters.all") }}" class="btn btn-outline-primary">
                        <i class="fas fa-list-alt me-2"></i>
                        عرض جميع الخطابات
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Supplier Selection -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-users me-2"></i>
                        اختيار الموردين
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Search Box -->
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" id="supplierSearch" class="form-control" 
                                   placeholder="البحث بالاسم أو رقم الهاتف...">
                        </div>
                    </div>

                    <!-- Bank Filter -->
                    <div class="mb-3">
                        <select id="bankFilter" class="form-select">
                            <option value="">الكل - حسب البنك</option>
                        </select>
                    </div>

                    <!-- Suppliers List -->
                    <div id="suppliersList" class="suppliers-list" style="max-height: 400px; overflow-y: auto;">
                        @forelse($suppliers as $supplier)
                        @php
                            $bankAccount = $supplier->bankAccounts->first();
                            $netDebt = $supplier->balance;
                        @endphp
                        <div class="supplier-card mb-2 p-3 border rounded cursor-pointer supplier-item"
                             data-supplier-id="{{ $supplier->id }}"
                             data-supplier-name="{{ $supplier->name }}"
                             data-bank-name="{{ $bankAccount->bank_name ?? 'بدون حساب' }}"
                             data-account-number="{{ $bankAccount->account_number ?? '' }}"
                             data-iban="{{ $bankAccount->iban ?? '' }}"
                             data-net-debt="{{ $netDebt }}"
                             onclick="addSupplierToLetter({{ $supplier->id }}, '{{ $supplier->name }}', '{{ $bankAccount->bank_name ?? 'بدون حساب' }}', '{{ $bankAccount->account_number ?? '' }}', {{ $netDebt }})">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1 fw-bold">{{ $supplier->name }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-university me-1"></i>
                                        {{ $bankAccount->bank_name ?? 'بدون حساب بنكي' }}
                                    </small>
                                    @if($bankAccount)
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-hashtag me-1"></i>
                                        {{ $bankAccount->account_number }}
                                    </small>
                                    @endif
                                </div>
                                <div class="text-end">
                                    @if($netDebt > 0)
                                    <span class="badge bg-danger">مدين</span>
                                    @elseif($netDebt < 0)
                                    <span class="badge bg-success">دائن</span>
                                    @else
                                    <span class="badge bg-secondary">متزن</span>
                                    @endif
                                    <div class="mt-1">
                                        <small class="text-muted">{{ number_format($netDebt, 2) }}ج.م</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-users-slash fa-3x mb-3"></i>
                            <p>لا يوجد موردين</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Selected Suppliers & Form -->
        <div class="col-lg-7 mb-4">
            <form id="letterForm" method="POST" action="{{ route("suppliers.letters.store") }}">
                @csrf
                
                <!-- Selected Suppliers Table -->
                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-clipboard-list me-2"></i>
                            الموردين المختارين
                        </h5>
                        <span class="badge bg-white text-success" id="selectedCount">0</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0" id="selectedSuppliersTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th>المورد</th>
                                        <th>البنك</th>
                                        <th width="20%">مبلغ الإيداع</th>
                                        <th width="25%">السبب/ملاحظات</th>
                                        <th width="5%"></th>
                                    </tr>
                                </thead>
                                <tbody id="selectedSuppliersBody">
                                    <tr id="emptyRow">
                                        <td colspan="6" class="text-center text-muted py-4">
                                            <i class="fas fa-plus-circle fa-2x mb-2"></i>
                                            <p class="mb-0">قم باختيار الموردين من الجهة الأخرى</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Letter Details -->
                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-file-alt me-2"></i>
                            تفاصيل الخطاب
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">إجمالي المبلغ</label>
                                <div class="input-group">
                                    <input type="text" id="totalAmount" class="form-control fw-bold text-end" 
                                           value="0.00" readonly style="font-size: 1.2rem;">
                                    <span class="input-group-text">جنية مصرى</span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="notes" class="form-label fw-bold">ملاحظات</label>
                            <textarea name="notes" id="notes" rows="2" class="form-control" 
                                      placeholder="أي ملاحظات إضافية على الخطاب..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                        <i class="fas fa-redo me-2"></i>
                        إعادة تعيين
                    </button>
                    <button type="submit" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                        <i class="fas fa-save me-2"></i>
                        إنشاء خطاب الإيداع
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">تم إنشاء الخطاب بنجاح</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-check-circle fa-5x text-success mb-3"></i>
                <h4>تم إنشاء خطاب الإيداع</h4>
                <p class="text-muted">رقم الخطاب: <strong id="letterNumber"></strong></p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إنشاء خطاب آخر</button>
                <a href="#" id="printLink" class="btn btn-primary">
                    <i class="fas fa-print me-2"></i>
                    طباعة الخطاب
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@push("scripts")
<script>
    // Selected suppliers array
    let selectedSuppliers = [];
    let counter = 1;

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        populateBankFilter();
        setupSearch();
    });

    // Populate bank filter dropdown
    function populateBankFilter() {
        const banks = new Set();
        document.querySelectorAll('.supplier-item').forEach(item => {
            const bankName = item.dataset.bankName;
            if (bankName && bankName !== 'بدون حساب') {
                banks.add(bankName);
            }
        });
        
        const select = document.getElementById('bankFilter');
        Array.from(banks).sort().forEach(bank => {
            const option = document.createElement('option');
            option.value = bank;
            option.textContent = bank;
            select.appendChild(option);
        });

        // Filter event
        select.addEventListener('change', function() {
            filterSuppliers();
        });
    }

    // Setup search functionality
    function setupSearch() {
        document.getElementById('supplierSearch').addEventListener('input', function() {
            filterSuppliers();
        });
    }

    // Filter suppliers based on search and bank
    function filterSuppliers() {
        const searchTerm = document.getElementById('supplierSearch').value.toLowerCase();
        const selectedBank = document.getElementById('bankFilter').value;

        document.querySelectorAll('.supplier-item').forEach(item => {
            const name = item.dataset.supplierName.toLowerCase();
            const bankName = item.dataset.bankName;
            
            const matchesSearch = name.includes(searchTerm);
            const matchesBank = !selectedBank || bankName === selectedBank;
            
            if (matchesSearch && matchesBank) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // Add supplier to letter
    function addSupplierToLetter(id, name, bankName, accountNumber, netDebt) {
        // Check if already added
        if (selectedSuppliers.find(s => s.id === id)) {
            alert('هذا المورد مضاف بالفعل');
            return;
        }

        const supplier = {
            id: id,
            name: name,
            bankName: bankName,
            accountNumber: accountNumber,
            netDebt: netDebt,
            depositAmount: 0,
            reason: ''
        };

        selectedSuppliers.push(supplier);
        renderSelectedSuppliers();
        updateTotal();
    }

    // Remove supplier from letter
    function removeSupplier(id) {
        selectedSuppliers = selectedSuppliers.filter(s => s.id !== id);
        renderSelectedSuppliers();
        updateTotal();
    }

    // Render selected suppliers table
    function renderSelectedSuppliers() {
        const tbody = document.getElementById('selectedSuppliersBody');
        
        if (selectedSuppliers.length === 0) {
            tbody.innerHTML = `
                <tr id="emptyRow">
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="fas fa-plus-circle fa-2x mb-2"></i>
                        <p class="mb-0">قم باختيار الموردين من الجهة الأخرى</p>
                    </td>
                </tr>
            `;
            document.getElementById('selectedCount').textContent = '0';
            document.getElementById('submitBtn').disabled = true;
            return;
        }

        let html = '';
        selectedSuppliers.forEach((supplier, index) => {
            html += `
                <tr>
                    <td>${index + 1}</td>
                    <td>
                        <strong>${supplier.name}</strong>
                        <input type="hidden" name="suppliers[${index}][supplier_id]" value="${supplier.id}">
                    </td>
                    <td>
                        <small class="text-muted">${supplier.bankName}</small>
                        <br>
                        <small class="text-muted">${supplier.accountNumber || '-'}</small>
                    </td>
                    <td>
                        <div class="input-group input-group-sm">
                            <input type="number" name="suppliers[${index}][deposit_amount]" 
                                   class="form-control text-end deposit-input" 
                                   value="${supplier.depositAmount || ''}"
                                   min="0.01" step="0.01" required
                                   onchange="updateSupplierAmount(${supplier.id}, this.value)">
                            <span class="input-group-text">ج.م</span>
                        </div>
                    </td>
                    <td>
                        <input type="text" name="suppliers[${index}][reason]" 
                               class="form-control form-control-sm" 
                               value="${supplier.reason || ''}"
                               placeholder="سبب الإيداع">
                    </td>
                    <td>
                        <button type="button" class="btn btn-outline-danger btn-sm" 
                                onclick="removeSupplier(${supplier.id})">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        tbody.innerHTML = html;
        document.getElementById('selectedCount').textContent = selectedSuppliers.length;
        
        // Enable submit button if at least one supplier with amount
        const hasValidAmount = selectedSuppliers.some(s => s.depositAmount > 0);
        document.getElementById('submitBtn').disabled = !hasValidAmount;
    }

    // Update supplier amount
    function updateSupplierAmount(id, amount) {
        const supplier = selectedSuppliers.find(s => s.id === id);
        if (supplier) {
            supplier.depositAmount = parseFloat(amount) || 0;
            updateTotal();
        }
    }

    // Update total amount
    function updateTotal() {
        const total = selectedSuppliers.reduce((sum, s) => sum + (s.depositAmount || 0), 0);
        document.getElementById('totalAmount').value = total.toFixed(2);
        
        const hasValidAmount = selectedSuppliers.some(s => s.depositAmount > 0);
        document.getElementById('submitBtn').disabled = !hasValidAmount;
    }

    // Reset form
    function resetForm() {
        selectedSuppliers = [];
        document.getElementById('letterForm').reset();
        renderSelectedSuppliers();
        updateTotal();
    }

    // Form submission
    document.getElementById('letterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        // Validate at least one supplier with amount
        let hasValidSupplier = false;
        for (let [key, value] of formData.entries()) {
            if (key.includes('[deposit_amount]') && parseFloat(value) > 0) {
                hasValidSupplier = true;
                break;
            }
        }

        if (!hasValidSupplier) {
            alert('يرجى إدخال مبلغ إيداع للموردين المختارين');
            return;
        }

        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> جاري الإنشاء...';

        fetch('{{ route("suppliers.letters.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('letterNumber').textContent = data.letter_number;
                document.getElementById('printLink').href = data.redirect;
                
                // Show success modal
                const modal = new bootstrap.Modal(document.getElementById('successModal'));
                modal.show();
                
                // Reset form after success
                resetForm();
            } else {
                alert('حدث خطأ: ' + (data.error || 'يرجى المحاولة مرة أخرى'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('حدث خطأ في الاتصال بالخادم');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-save me-2"></i> إنشاء خطاب الإيداع';
        });
    });

    // Handle modal close to reset
    document.getElementById('successModal').addEventListener('hidden.bs.modal', function() {
        window.location.href = '{{ route("suppliers.letters") }}';
    });
</script>

<style>
.supplier-card {
    transition: all 0.2s ease;
    cursor: pointer;
}
.supplier-card:hover {
    background-color: #f8f9fa;
    border-color: #0d6efd !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.supplier-card.selected {
    background-color: #d1e7dd;
    border-color: #198754 !important;
}
.deposit-input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}
.table > :not(caption) > * > * {
    vertical-align: middle;
}
.card {
    border: none;
    border-radius: 10px;
}
.card-header {
    border-radius: 10px 10px 0 0 !important;
}
#selectedSuppliersTable tbody tr {
    transition: background-color 0.2s;
}
#selectedSuppliersTable tbody tr:hover {
    background-color: #f8f9fa;
}
</style>
@endpush
