@extends('layouts.app')

@push('styles')
<style>
    .category-form {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 30px;
    }
    
    .categories-table {
        margin-top: 20px;
    }
    
    .btn-edit {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    
    .btn-delete {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    
    .edit-mode input {
        padding: 0.375rem 0.75rem;
        font-size: 0.9rem;
    }
    
    .category-name {
        vertical-align: middle;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Form for adding new category -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">إضافة تصنيف جديد</h5>
                </div>
                <div class="card-body category-form">
                    <form method="POST" action="{{ route('categories.store') }}" id="create-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-9">
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" 
                                       placeholder="أدخل اسم التصنيف" required autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    ➕ إضافة
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Table of all categories -->
            <div class="card categories-table">
                <div class="card-header">
                    <h5 class="mb-0">جميع التصنيفات
                        <span class="badge bg-info float-end">{{ $categories->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if($categories->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 10%">#</th>
                                        <th style="width: 60%">اسم التصنيف</th>
                                        <th style="width: 30%" class="text-center">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($categories as $index => $category)
                                        <tr id="category-row-{{ $category->id }}">
                                            <td>{{ $index + 1 }}</td>
                                            <td class="category-name-cell">
                                                <span class="category-display" data-id="{{ $category->id }}">
                                                    {{ $category->name }}
                                                </span>
                                                <input type="text" class="form-control form-control-sm d-none category-edit-input" 
                                                       data-id="{{ $category->id }}" value="{{ $category->name }}" 
                                                       style="display: none;">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-warning btn-sm btn-edit-category" 
                                                        data-id="{{ $category->id }}" title="تعديل">
                                                    ✏️ تعديل
                                                </button>
                                                <button type="button" class="btn btn-success btn-sm btn-save-category d-none" 
                                                        data-id="{{ $category->id }}" title="حفظ">
                                                    ✓ حفظ
                                                </button>
                                                <button type="button" class="btn btn-secondary btn-sm btn-cancel-category d-none" 
                                                        data-id="{{ $category->id }}" title="إلغاء">
                                                    ✕ إلغاء
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm btn-delete-category" 
                                                        data-id="{{ $category->id }}" title="حذف">
                                                    🗑️ حذف
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            <p class="mb-0">لا توجد تصنيفات حالياً. قم بإنشاء تصنيف جديد من الأعلى.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('inventories.index') }}" class="btn btn-secondary">
                    ← رجوع
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('=== Categories Page Loaded ===');
    
    // Get CSRF token and base URL
    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : null;
    const baseUrl = '{{ url('') }}';
    console.log('CSRF Token found:', !!csrfToken);
    
    if (!csrfToken) {
        console.error('❌ CSRF Token is missing!');
    }

    // Edit button listeners
    document.querySelectorAll('.btn-edit-category').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const categoryId = this.getAttribute('data-id');
            console.log('Edit clicked for:', categoryId);
            
            const row = document.getElementById('category-row-' + categoryId);
            if (!row) {
                console.error('Row not found:', 'category-row-' + categoryId);
                return;
            }
            
            const display = row.querySelector('.category-display');
            const input = row.querySelector('.category-edit-input');
            const editBtn = this;
            const saveBtn = row.querySelector('.btn-save-category');
            const cancelBtn = row.querySelector('.btn-cancel-category');
            const deleteBtn = row.querySelector('.btn-delete-category');
            
            if (display) display.classList.add('d-none');
            if (input) {
                input.classList.remove('d-none');
                input.style.display = '';
            }
            if (editBtn) editBtn.classList.add('d-none');
            if (deleteBtn) deleteBtn.classList.add('d-none');
            if (saveBtn) saveBtn.classList.remove('d-none');
            if (cancelBtn) cancelBtn.classList.remove('d-none');
            
            if (input) {
                input.focus();
                input.select();
            }
        });
    });

    // Cancel edit
    document.querySelectorAll('.btn-cancel-category').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const categoryId = this.dataset.id;
            const row = document.getElementById(`category-row-${categoryId}`);
            const display = row.querySelector('.category-display');
            const input = row.querySelector('.category-edit-input');
            
            display.classList.remove('d-none');
            input.classList.add('d-none');
            row.querySelector('.btn-edit-category').classList.remove('d-none');
            row.querySelector('.btn-delete-category').classList.remove('d-none');
            this.classList.add('d-none');
            row.querySelector('.btn-save-category').classList.add('d-none');
        });
    });

    // Save edit
    document.querySelectorAll('.btn-save-category').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const categoryId = this.dataset.id;
            const row = document.getElementById(`category-row-${categoryId}`);
            const input = row.querySelector('.category-edit-input');
            const newName = input.value.trim();
            
            if (!newName) {
                alert('يرجى إدخال اسم صحيح للتصنيف');
                return;
            }
            
            console.log('Saving category:', { id: categoryId, name: newName });
            
            this.disabled = true;
            const btnText = this.textContent;
            this.textContent = '⏳ جاري...';
            
            fetch(`${baseUrl}/categories/${categoryId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ _method: 'PUT', name: newName })
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response:', data);
                this.disabled = false;
                this.textContent = btnText;
                
                if (data.success) {
                    const display = row.querySelector('.category-display');
                    display.textContent = newName;
                    
                    // Hide edit mode
                    display.classList.remove('d-none');
                    input.classList.add('d-none');
                    row.querySelector('.btn-edit-category').classList.remove('d-none');
                    row.querySelector('.btn-delete-category').classList.remove('d-none');
                    this.classList.add('d-none');
                    row.querySelector('.btn-cancel-category').classList.add('d-none');
                    
                    showAlert('✓ تم تحديث التصنيف بنجاح', 'success');
                } else {
                    showAlert('❌ ' + (data.message || 'حدث خطأ في التحديث'), 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.disabled = false;
                this.textContent = btnText;
                showAlert('❌ خطأ: ' + error.message, 'danger');
            });
        });
    });

    // Delete button
    document.querySelectorAll('.btn-delete-category').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const categoryId = this.dataset.id;
            const row = document.getElementById(`category-row-${categoryId}`);
            const categoryName = row.querySelector('.category-display').textContent;
            
            if (confirm(`هل أنت متأكد من حذف "${categoryName}"؟`)) {
                console.log('Deleting category:', categoryId);
                
                this.disabled = true;
                const btnText = this.textContent;
                this.textContent = '⏳ جاري...';
                
                fetch(`${baseUrl}/categories/${categoryId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ _method: 'DELETE' })
                })
                .then(response => {
                    console.log('Delete response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Delete response:', data);
                    
                    if (data.success) {
                        row.style.opacity = '0';
                        row.style.transition = 'opacity 0.3s';
                        setTimeout(() => row.remove(), 300);
                        showAlert('✓ تم حذف التصنيف بنجاح', 'success');
                    } else {
                        this.disabled = false;
                        this.textContent = btnText;
                        showAlert('❌ ' + (data.message || 'حدث خطأ في الحذف'), 'danger');
                    }
                })
                .catch(error => {
                    console.error('Delete error:', error);
                    this.disabled = false;
                    this.textContent = btnText;
                    showAlert('❌ خطأ: ' + error.message, 'danger');
                });
            }
        });
    });

    function showAlert(message, type) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        const container = document.querySelector('.container');
        const firstCard = container?.querySelector('.card');
        
        if (firstCard && firstCard.parentElement) {
            const div = document.createElement('div');
            div.innerHTML = alertHtml;
            firstCard.parentElement.insertBefore(div.firstElementChild, firstCard);
        } else {
            // Fallback: just show at the top of body
            const div = document.createElement('div');
            div.innerHTML = alertHtml;
            document.body.insertBefore(div.firstElementChild, document.body.firstChild);
        }
    }
});
</script>
@endpush
