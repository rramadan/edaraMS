@extends('layouts.app')

@push('styles')
<style>
    :root {
        --primary-color: #2563eb;
        --primary-light: #eff6ff;
        --success-color: #059669;
        --danger-color: #dc2626;
        --warning-color: #d97706;
        --text-main: #1f2937;
        --text-muted: #6b7280;
        --border-color: #e5e7eb;
        --bg-light: #f9fafb;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    /* Pagination Styles */
    .pagination .page-link {
        font-size: 0.75rem !important;
        padding: 0.45rem 0.7rem !important;
        line-height: 1.25 !important;
        color: #0ea5e9;
        border: 1.5px solid #e8eef7;
        transition: var(--transition-smooth);
        border-radius: 6px;
        font-weight: 600;
    }
    .pagination .page-link:hover {
        background: var(--primary-gradient);
        border-color: transparent;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.2);
    }
    .pagination .page-item.active .page-link {
        background: var(--primary-gradient);
        border-color: transparent;
        color: white;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
    }
    .pagination .page-item {
        margin: 0 3px;
    }

    /* Editable Input Styles */
    .editable-input {
        width: 100%;
        padding: 8px 10px;
        border: 1.5px solid #dee2e6;
        border-radius: 6px;
        font-size: 0.9rem;
        text-align: center;
        transition: all 0.3s ease;
        background-color: #fff;
        box-sizing: border-box; 
        overflow: hidden;
        text-overflow: ellipsis;
        color: var(--text-main);
        font-weight: 500;
    }
    .editable-input:hover {
        border-color: #007bff;
        background-color: #f8f9fa;
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.1);
    }
    .editable-input:focus {
        border-color: #007bff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.15);
        background-color: #fff;
        overflow: visible;
    }
    .editable-input.updating {
        background: #fff3cd;
        border-color: #ffc107;
        color: #856404;
        font-weight: 600;
    }
    .editable-input.updated {
        background: #d4edda;
        border-color: #28a745;
        color: #155724;
        font-weight: 600;
    }
    .editable-input.error {
        background: #f8d7da;
        border-color: #dc3545;
        color: #721c24;
        font-weight: 600;
    } 
    select.editable-input {
        cursor: pointer;
    }

    /* Table Styles */
    .overlay-loader {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.95);
        z-index: 20;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 8px;
        backdrop-filter: blur(4px);
    }
    
    .overlay-loader .spinner-border {
        border: 4px solid #e9ecef;
        border-top-color: #007bff;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    .table-responsive {
        position: relative;
        min-height: 100%;
        border-radius: 8px;
        overflow-x: auto;
        overflow-y: auto;
        border: 1px solid var(--border-color);
        background: #ffffff;
        box-shadow: var(--shadow-sm);
    }
    
    .table-responsive::-webkit-scrollbar {
        height: 8px;
    }
    
    .table-responsive::-webkit-scrollbar-track {
        background: #f8f9fa;
        border-radius: 8px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb {
        background: #6c757d;
        border-radius: 8px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #495057;
    }
    
    .inventory-table {
        border-collapse: collapse;
        border-spacing: 0; 
        table-layout: fixed;
        width: 100%;
        min-width: 150%;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }
    
    .inventory-table thead {
        background-color: var(--bg-light);
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .inventory-table thead th {
        padding: 12px 16px;
        font-weight: 700;
        text-align: center;
        font-size: 0.85rem;
        border: none;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--text-muted);
        border-bottom: 1px solid var(--border-color);
    }

    .inventory-table tbody tr {
        border-bottom: 1px solid var(--border-color);
        transition: all 0.3s ease;
    }
    
    .inventory-table tbody tr:hover {
        background-color: var(--primary-light);
    }
    
    .inventory-table tbody td {
        padding: 12px 16px;
        vertical-align: middle;
        border: none;
        font-size: 0.875rem;
        word-break: break-word;
        color: var(--text-main);
    }

    /* Column Width Management */
    .inventory-table thead th:nth-child(1) { width: 40px; }
    .col-image { width: 70px; }
    .col-product-name { width: 180px; }
    .col-category { width: 120px; }
    .col-unit { width: 80px; }
    .col-purchase { width: 100px; }
    .col-selling { width: 100px; }
    .col-wholesale { width: 100px; }
    .col-stock { width: 90px; }
    .col-alert { width: 80px; }
    .col-barcode { width: 120px; }
    .col-actions { width: 140px; }
    .col-product-name { width: 25%; }
    .col-category { width: 15%; }
    .col-unit { width: 10%; }
    .col-purchase { width: 12%; }
    .col-selling { width: 12%; }
    .col-wholesale { width: 12%; }
    .col-actions { width: 14%; }

    /* Product Image */
    .product-image-cell {
        text-align: center;
        padding: 10px 0 !important;
    }
    .product-image {
        width: 55px;
        height: 55px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
    }
    .product-image:hover {
        border-color: #007bff;
        transform: scale(1.05);
        box-shadow: 0 4px 16px rgba(0, 123, 255, 0.2);
    }

    /* Price Cells */
    .price-cell {
        text-align: center;
        font-weight: 600;
        color: var(--text-main);
    }
    .price-cell.high {
        color: var(--success-color);
    }
    .price-cell.low {
        color: var(--danger-color);
    }

    /* Stock Badge */
    .stock-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 9999px;
        font-weight: 700;
        font-size: 0.75rem;
        text-align: center;
    }
    .stock-badge.danger {
        background: #fee2e2;
        color: #991b1b;
    }
    .stock-badge.warning {
        background: #fef3c7;
        color: #92400e;
    }
    .stock-badge.success {
        background: #d1fae5;
        color: #065f46;
    }

    /* Alert Badge */
    .alert-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .alert-badge.alert-high {
        background: #fee2e2;
        color: #ef4444;
        border: 1px solid #fca5a5;
    }
    .alert-badge.alert-normal {
        background: #f3f4f6;
        color: #4b5563;
        border: 1px solid #d1d5db;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .action-buttons .btn-sm {
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: none;
        transition: transform 0.2s;
        padding: 5px 12px;
        font-size: 0.85rem;
        font-weight: 600;
        gap: 6px;
        white-space: nowrap;
    }
    
    .action-buttons .btn-sm:hover {
        transform: scale(1.1);
    }

    .action-buttons .btn-info { background: #3b82f6; color: white; }
    .action-buttons .btn-warning { background: #f59e0b; color: white; }
    .action-buttons .btn-danger { background: #ef4444; color: white; }

    /* Responsive Design */
    @media (max-width: 768px) {
    }
</style>
@endpush


@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">بحث وتصفية المخزون</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('inventories.index') }}" method="GET" id="search-form">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="product_name" class="form-label">اسم المنتج</label>
                                <input type="text" class="form-control" id="product_name" name="product_name" value="{{ request('product_name') }}" placeholder="اسم المنتج...">
                            </div>
                            <div class="col-md-3">
                                <label for="barcode" class="form-label">الباركود</label>
                                <input type="text" class="form-control" id="barcode" name="barcode" value="{{ request('barcode') }}" placeholder="الباركود...">
                            </div>
                            <div class="col-md-2">
                                <label for="unit" class="form-label">وحدة القياس</label>
                                <input type="text" class="form-control" id="unit" name="unit" value="{{ request('unit') }}" placeholder="وحدة القياس">
                            </div>
                            <div class="col-md-2">
                                <label for="quantity" class="form-label">الكمية</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" value="{{ request('quantity') }}" placeholder="الكمية">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="low_stock" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }}>
                                    <label class="form-check-label text-danger fw-bold" for="low_stock">
                                        تنبيه نفاذ الكمية
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="category_id" class="form-label">التصنيف</label>
                                <select class="form-control" id="category_id" name="category_id">
                                    <option value="">كل التصنيفات</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="min_price" class="form-label">أقل سعر</label>
                                <input type="number" step="0.01" class="form-control" id="min_price" name="min_price" value="{{ request('min_price') }}" placeholder="0.00">
                            </div>
                            <div class="col-md-3">
                                <label for="max_price" class="form-label">أعلى سعر</label>
                                <input type="number" step="0.01" class="form-control" id="max_price" name="max_price" value="{{ request('max_price') }}" placeholder="0.00">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">بحث</button>
                                <button type="button" id="reset-btn" class="btn btn-secondary">إعادة تعيين</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>إدارة المنتجات</h4>
                    <a href="{{ route('categories.create') }}" class="btn btn-secondary">إضافة تصنيف</a>
                    <a href="{{ route('units.create') }}" class="btn btn-secondary">إضافة وحدة قياس</a>
                    <a href="{{ route('inventories.create') }}" class="btn btn-primary">إضافة منتج جديد</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    <div class="table-responsive">
                        <!-- Loader -->
                        <div id="loading-spinner" class="overlay-loader" style="display: none;">
                            <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                                <span class="visually-hidden">جاري التحميل...</span>
                            </div>
                        </div>

                        <table class="table inventory-table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>صورة</th>
                                    <th>اسم المنتج</th>
                                    <th>التصنيف</th>
                                    <th>الوحدة</th>
                                    <th>شراء</th>
                                    <th>بيع</th>
                                    <th>جملة</th>
                                    <th>المخزون</th>
                                    <th>تنبيه</th>
                                    <th>باركود</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody id="inventory-table-body">
                                @include('inventories.partials.rows', ['inventories' => $inventories, 'categories' => $categories, 'units' => $units ?? []])
                            </tbody>
                        </table>
                    </div>

                    <div id="pagination-container" class="d-flex justify-content-center mt-3">
                        {{-- إضافة appends لضمان بقاء بارامترات البحث عند الانتقال للصفحة التالية --}}
                        {{ $inventories->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // تهيئة حقول التعديل السريع عند تحميل الصفحة
    initializeEditableInputs();

    const searchForm = document.getElementById('search-form');
    const resetBtn = document.getElementById('reset-btn');
    const tableBody = document.getElementById('inventory-table-body');
    const paginationContainer = document.getElementById('pagination-container');
    const loader = document.getElementById('loading-spinner');

    // التعامل مع نموذج البحث
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        fetchResults(this.action + '?' + new URLSearchParams(new FormData(this)).toString());
    });

    // التعامل مع زر إعادة التعيين
    resetBtn.addEventListener('click', function() {
        searchForm.reset();
        // إزالة التحديد من checkbox يدوياً لأن reset() قد لا يزيل السمة checked إذا كانت موجودة في HTML
        searchForm.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
        fetchResults(searchForm.action);
    });

    // التعامل مع روابط التصفح (Pagination) عبر AJAX
    document.addEventListener('click', function(e) {
        if (e.target.closest('.pagination .page-link')) {
            e.preventDefault();
            const url = e.target.closest('.page-link').getAttribute('href');
            if (url) {
                fetchResults(url);
            }
        }
    });

    // دالة جلب النتائج
    function fetchResults(url) {
        loader.style.display = 'flex';
        
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            // تحديث الجدول
            // Clean up existing initialized inputs to prevent double listeners
            document.querySelectorAll('.js-initialized').forEach(el => el.classList.remove('js-initialized'));
            
            tableBody.innerHTML = data.html;
            
            // تحديث التصفح
            if (data.pagination) {
                paginationContainer.innerHTML = data.pagination;
            } else {
                paginationContainer.innerHTML = '';
            }

            // إعادة تهيئة مستمعات الأحداث للعناصر الجديدة
            initializeEditableInputs();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('حدث خطأ أثناء البحث. يرجى المحاولة مرة أخرى.');
        })
        .finally(() => {
            loader.style.display = 'none';
        });
    }

    // دالة تهيئة حقول التعديل السريع (تم فصلها لاستدعائها بعد كل عملية بحث)
    function initializeEditableInputs() {
        const inputs = document.querySelectorAll('.editable-input:not(.js-initialized)');
    
        inputs.forEach(input => {
            input.classList.add('js-initialized');

            // Save on blur (when user leaves the field)
            if (input.tagName !== 'SELECT' && input.type !== 'file') {
                input.addEventListener('blur', function() {
                    updateField(this);
                });
            }
            
            // Save on Enter key
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    this.blur();
                }
            });

            // Save on change (for select and file elements)
            if (input.tagName === 'SELECT' || input.type === 'file') {
                input.addEventListener('change', function() {
                    console.log('SELECT CHANGED:', this.name, this.value);
                    updateField(this);
                });
            }
        });
    }
    
    function updateField(input) {
        const url = input.getAttribute('data-url');
        const field = input.getAttribute('data-field');
        let value = input.value;

        console.log('updateField called:', { field, value, tagName: input.tagName });

        // Get original value
        let originalValue = input.getAttribute('data-original-value');
        
        // Ensure both values are strings for comparison
        originalValue = String(originalValue || '');
        value = String(value || '');
        
        console.log('Comparing values:', { value, originalValue });

        // Don't update if value hasn't changed (skip for files)
        if (input.type !== 'file' && value === originalValue) {
            console.log('Value unchanged, returning');
            return;
        }
        
        // Validate value
        if (input.type === 'number' && (value === '' || value < 0)) {
            input.classList.add('error');
            setTimeout(() => input.classList.remove('error'), 1500);
            return;
        }
        
        // Show updating state
        if(input.type !== 'file') input.classList.add('updating');
        
        // Prepare Data
        let bodyData;
        let headers = {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                            document.querySelector('input[name="_token"]')?.value,
            'Accept': 'application/json'
        };

        if (input.type === 'file') {
            const formData = new FormData();
            formData.append('field', field);
            if (input.files.length > 0) {
                formData.append('value', input.files[0]);
            }
            bodyData = formData;
            // Note: Content-Type header is not set manually for FormData to allow browser to set boundary
        } else {
            headers['Content-Type'] = 'application/json';
            bodyData = JSON.stringify({
                field: field,
                value: value
            });
        }
        
        console.log('Sending request:', { url, field, value });
        
        
        // Send AJAX request
        fetch(url, {
            method: 'POST',
            headers: headers,
            body: bodyData
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json().then(data => {
                return { status: response.status, data: data };
            });
        })
        .then(({ status, data }) => {
            console.log('Response received:', { status, data });
            input.classList.remove('updating');
            
            if (status >= 200 && status < 300 && data.success) {
                console.log('Update successful');
                if (input.type !== 'file') {
                    input.classList.add('updated');
                 //   input.value = value;
                input.setAttribute('data-original-value', value || '');
                input.value = value; // Ensure value is set consistently
                setTimeout(() => input.classList.remove('updated'), 1500);
                } else if (input.type === 'file') {
                    // For file upload success visual feedback + preview
                    const label = input.nextElementSibling;
                    const img = label.querySelector('img');
                    if (data.image_url && img) {
                        img.src = data.image_url + '?t=' + new Date().getTime(); // Bust cache
                    }
                    const originalBorder = label.style.border;
                    label.style.border = "2px solid #28a745";
                    setTimeout(() => label.style.border = originalBorder, 1500);
                }
            } else {
                console.error('Update failed:', data);
                input.classList.add('error');
                console.log('Error message:', data.message, data.errors);
                 setTimeout(() => input.classList.remove('error'), 1500);
                // Revert to original value
               // if (input.type !== 'file') input.value = originalValue;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            input.classList.remove('updating');
            input.classList.add('error');
            setTimeout(() => input.classList.remove('error'), 1500);
            // Revert to original value on error (except file)
            if (input.type !== 'file') {
                input.value = originalValue;
            }
        });
    }
});
</script>
@endpush
