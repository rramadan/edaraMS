@extends('layouts.app')

@section('title', 'عرض نوع المصروف - ' . $category->name_ar)

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right float-right">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('expenses.categories.index') }}">أنواع المصروفات</a></li>
                        <li class="breadcrumb-item active">عرض نوع المصروف</li>
                    </ol>
                </div>
                <h4 class="page-title">عرض نوع المصروف</h4>
            </div>
        </div>
    </div>

    <!-- Category Details Card -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8">
                            <h4 class="card-title mb-4">{{ $category->name_ar }}</h4>
                            
                            <!-- Basic Info -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="text-muted">الاسم:</h6>
                                        <p class="mb-0 font-weight-bold">{{ $category->name_ar }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="text-muted">الحالة:</h6>
                                        <span class="badge badge-{{ $category->status ? 'success' : 'danger' }} badge-lg">
                                            {{ $category->status ? 'مفعل' : 'غير مفعل' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            @if($category->description)
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="info-item">
                                        <h6 class="text-muted">الوصف:</h6>
                                        <p class="mb-0">{{ $category->description }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Target -->
                            @if($category->target)
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="info-item">
                                        <h6 class="text-muted">الهدف:</h6>
                                        <p class="mb-0">{{ $category->target }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Dates -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="text-muted">تاريخ الإنشاء:</h6>
                                        <p class="mb-0">{{ $category->created_at->format('Y-m-d H:i') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="text-muted">آخر تحديث:</h6>
                                        <p class="mb-0">{{ $category->updated_at->format('Y-m-d H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="col-lg-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-3">الإجراءات</h5>
                                    
                                    <a href="{{ route('expenses.categories.edit', $category) }}" class="btn btn-warning btn-block mb-2">
                                        <i class="fas fa-edit mr-2"></i>تعديل
                                    </a>
                                    
                                    <a href="{{ route('expenses.categories.index') }}" class="btn btn-secondary btn-block mb-2">
                                        <i class="fas fa-arrow-left mr-2"></i>العودة للقائمة
                                    </a>

                                    @if($category->expenses()->count() > 0)
                                    <a href="{{ route('expenses.index', ['category_id' => $category->id]) }}" 
                                       class="btn btn-info btn-block">
                                        <i class="fas fa-receipt mr-2"></i>
                                        المصروفات ({{ $category->expenses()->count() }})
                                    </a>
                                    @else
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        لا توجد مصروفات في هذا النوع
                                    </div>
                                    @endif

                                    {{-- Delete Button with confirmation --}}
                                    <button type="button" class="btn btn-danger btn-block mt-3" 
                                            onclick="confirmDelete({{ $category->id }})">
                                        <i class="fas fa-trash mr-2"></i>حذف
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Form (Hidden) -->
    <form id="delete-form-{{ $category->id }}" action="{{ route('expenses.categories.destroy', $category) }}" 
          method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="deleteModal{{ $category->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تأكيد الحذف</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                هل أنت متأكد من حذف نوع المصروف <strong>{{ $category->name_ar }}</strong>؟
                <br><small class="text-danger">هذا الإجراء لا يمكن التراجع عنه</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger" onclick="deleteCategory({{ $category->id }})">حذف نهائياً</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function confirmDelete(id) {
    $('#deleteModal' + id).modal('show');
}

function deleteCategory(id) {
    $('#delete-form-' + id).submit();
}
</script>
@endpush>

