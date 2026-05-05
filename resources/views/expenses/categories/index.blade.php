@extends('layouts.app')

@section('title', 'أنواع المصروفات')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>💰 أنواع المصروفات</h2>
                <a href="{{ route('expenses.categories.create') }}" class="btn btn-primary">
                    ➕ إضافة نوع جديد
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="mb-0">القائمة الكاملة</h5>
                    <form method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control form-control-sm me-2" 
                               placeholder="البحث بالاسم..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>الاسم</th>
                                    <th>الوصف</th>
                                    <th>الحالة</th>
                                    <th>الهدف</th>
                                    <th>التاريخ</th>
                                    <th>إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $index => $category)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $category->name_ar }}</strong></td>
                                        <td>{{ $category->description ?: '-' }}</td>
                                        <td>
                                            @if($category->status)
                                                <span class="badge bg-success">مفعل</span>
                                            @else
                                                <span class="badge bg-secondary">معطل</span>
                                            @endif
                                        </td>
                                        <td>{{ $category->target ?: '-' }}</td>
                                        <td>{{ $category->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            <a href="{{ route('expenses.categories.edit', $category) }}" class="btn btn-sm btn-primary">
                                                تعديل
                                            </a>
                                            <a href="{{ route('expenses.categories.show', $category) }}" class="btn btn-sm btn-info">
                                                عرض
                                            </a>
                                            @if($category->expenses->count() == 0)
                                                <form method="POST" action="{{ route('expenses.categories.destroy', $category) }}" class="d-inline" 
                                                      onsubmit="return confirm('هل أنت متأكد؟')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            لا توجد أنواع مصروفات. 
                                            <a href="{{ route('expenses.categories.create') }}">ابدأ بإضافة نوع جديد</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $categories->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

