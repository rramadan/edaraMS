@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div>
                <h2 class="mb-1">
                    <i class="fas fa-clipboard-list"></i> إدارة العهد
                </h2>
                <p class="text-muted">قائمة العهد والالتزامات المسجلة</p>
            </div>
        </div>
        <div class="col-md-4 text-end">
            @can('hr-manage')
                <a href="{{ route('hr.allowances.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> تسجيل عهدة جديدة
                </a>
            @endcan
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="card-text mb-0">إجمالي العهد</p>
                            <h3 class="mb-0">{{ $statistics['total'] ?? 0 }}</h3>
                        </div>
                        <i class="fas fa-list fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="card-text mb-0">نشطة</p>
                            <h3 class="mb-0">{{ $statistics['active'] ?? 0 }}</h3>
                        </div>
                        <i class="fas fa-check-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="card-text mb-0">مرتجعة</p>
                            <h3 class="mb-0">{{ $statistics['returned'] ?? 0 }}</h3>
                        </div>
                        <i class="fas fa-undo fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="card-text mb-0">مفقودة</p>
                            <h3 class="mb-0">{{ $statistics['missing'] ?? 0 }}</h3>
                        </div>
                        <i class="fas fa-exclamation-triangle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">البحث عن موظف</label>
                    <input type="text" name="search" class="form-control" placeholder="اسم الموظف..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">نوع العنصر</label>
                    <select name="item_type" class="form-select">
                        <option value="">-- جميع الأنواع --</option>
                        <option value="cash" {{ request('item_type') === 'cash' ? 'selected' : '' }}>نقد</option>
                        <option value="device" {{ request('item_type') === 'device' ? 'selected' : '' }}>جهاز</option>
                        <option value="inventory" {{ request('item_type') === 'inventory' ? 'selected' : '' }}>مخزون</option>
                        <option value="other" {{ request('item_type') === 'other' ? 'selected' : '' }}>أخرى</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">الحالة</label>
                    <select name="status" class="form-select">
                        <option value="">-- جميع الحالات --</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشطة</option>
                        <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>مرتجعة</option>
                        <option value="missing" {{ request('status') === 'missing' ? 'selected' : '' }}>مفقودة</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> بحث
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Messages -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> حدث خطأ:
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Table Section -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>الموظف</th>
                        <th>النوع</th>
                        <th>الوصف</th>
                        <th class="text-center">المبلغ</th>
                        <th class="text-center">
                            <span class="badge bg-secondary">الحالة</span>
                        </th>
                        <th class="text-center">تاريخ الإصدار</th>
                        <th width="200" class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allowances as $allowance)
                        <tr>
                            <td><strong>#{{ $allowance->id }}</strong></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-2">
                                        <div class="avatar-initials rounded-circle bg-light">
                                            {{ substr($allowance->employee?->name ?? 'U', 0, 2) }}
                                        </div>
                                    </div>
                                    {{ $allowance->employee?->name ?? 'غير محدد' }}
                                </div>
                            </td>
                            <td>
                                @php
                                    $typeIcons = [
                                        'cash' => ['name' => 'نقد', 'icon' => 'fa-money-bill', 'color' => 'success'],
                                        'device' => ['name' => 'جهاز', 'icon' => 'fa-laptop', 'color' => 'info'],
                                        'inventory' => ['name' => 'مخزون', 'icon' => 'fa-boxes', 'color' => 'warning'],
                                        'other' => ['name' => 'أخرى', 'icon' => 'fa-tag', 'color' => 'secondary']
                                    ];
                                    $type = $typeIcons[$allowance->item_type] ?? ['name' => 'غير معروف', 'icon' => 'fa-question'];
                                @endphp
                                <span class="badge bg-{{ $type['color'] }}">
                                    <i class="fas {{ $type['icon'] }} ms-1"></i>{{ $type['name'] }}
                                </span>
                            </td>
                            <td>
                                <span title="{{ $allowance->description }}">
                                    {{ Str::limit($allowance->description, 50) }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($allowance->amount)
                                    <strong>{{ Number::currency($allowance->amount, 'SAR', 'ar') }}</strong>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($allowance->status === 'active')
                                    <span class="badge bg-success rounded-pill">نشطة</span>
                                @elseif($allowance->status === 'returned')
                                    <span class="badge bg-warning rounded-pill">مرتجعة</span>
                                @elseif($allowance->status === 'missing')
                                    <span class="badge bg-danger rounded-pill">مفقودة</span>
                                @endif
                            </td>
                            <td class="text-center">
                                {{ optional($allowance->issued_date)->format('Y-m-d') }}
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('hr.allowances.show', $allowance) }}" class="btn btn-outline-info" title="عرض">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @can('hr-manage')
                                        @if($allowance->status === 'active')
                                            <a href="{{ route('hr.allowances.edit', $allowance) }}" class="btn btn-outline-warning" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3" style="display: block;"></i>
                                <p class="text-muted">لا توجد عهد مسجلة</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $allowances->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<style>
    .avatar-initials {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
    }
</style>
@endsection
