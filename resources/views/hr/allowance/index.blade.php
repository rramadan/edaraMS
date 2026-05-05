@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <!-- Breadcrumb Navigation -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ url('/dashboard') }}"><i class="fas fa-home"></i> الرئيسية</a>
            </li>
            <li class="breadcrumb-item">
                <a href="#"><i class="fas fa-briefcase"></i> الموارد البشرية</a>
            </li>
            <li class="breadcrumb-item active">
                <i class="fas fa-clipboard-list"></i> إدارة العهد
            </li>
        </ol>
    </nav>

    <!-- Quick Navigation Cards -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3">
                    <div class="d-flex flex-wrap gap-2">
                        @can('hr-manage')
                            <a href="{{ route('hr.allowances.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus-circle"></i> تسجيل عهدة جديدة
                            </a>
                        @endcan
                        
                        <a href="{{ route('hr.allowances.index') }}" class="btn btn-info">
                            <i class="fas fa-list"></i> قائمة العهد
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h3 class="mb-1">
                <i class="fas fa-clipboard-list"></i> إدارة العهد
            </h3>
            <p class="text-muted">قائمة جميع العهد والالتزامات المسجلة</p>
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
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="small mb-0">إجمالي العهد</p>
                            <h4 class="mb-0">{{ $statistics['total'] ?? 0 }}</h4>
                        </div>
                        <i class="fas fa-list fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="small mb-0">نشطة</p>
                            <h4 class="mb-0">{{ $statistics['active'] ?? 0 }}</h4>
                        </div>
                        <i class="fas fa-check-circle fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="small mb-0">مرتجعة</p>
                            <h4 class="mb-0">{{ $statistics['returned'] ?? 0 }}</h4>
                        </div>
                        <i class="fas fa-undo fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="small mb-0">مفقودة</p>
                            <h4 class="mb-0">{{ $statistics['missing'] ?? 0 }}</h4>
                        </div>
                        <i class="fas fa-exclamation-triangle fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-light">
            <h6 class="mb-0"><i class="fas fa-filter"></i> البحث والتصفية</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('hr.allowances.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">اسم الموظف</label>
                    <input type="text" name="search" class="form-control" placeholder="ابحث..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">النوع</label>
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
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> بحث</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Section -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>الموظف</th>
                        <th>النوع</th>
                        <th>الوصف</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">التاريخ</th>
                        <th width="200" class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allowances as $a)
                    <tr>
                        <td><strong>#{{ $a->id }}</strong></td>
                        <td>{{ $a->employee?->name ?? '—' }}</td>
                        <td>
                            @php
                                $typeIcons = [
                                    'cash' => ['name' => 'نقد', 'color' => 'success'],
                                    'device' => ['name' => 'جهاز', 'color' => 'info'],
                                    'inventory' => ['name' => 'مخزون', 'color' => 'warning'],
                                    'other' => ['name' => 'أخرى', 'color' => 'secondary']
                                ];
                                $type = $typeIcons[$a->item_type] ?? ['name' => 'غير معروف', 'color' => 'secondary'];
                            @endphp
                            <span class="badge bg-{{ $type['color'] }}">{{ $type['name'] }}</span>
                        </td>
                        <td>{{ Str::limit($a->description, 50) }}</td>
                        <td class="text-center">
                            @if($a->status === 'active')
                                <span class="badge bg-success rounded-pill">نشطة</span>
                            @elseif($a->status === 'returned')
                                <span class="badge bg-warning rounded-pill">مرتجعة</span>
                            @elseif($a->status === 'missing')
                                <span class="badge bg-danger rounded-pill">مفقودة</span>
                            @endif
                        </td>
                        <td class="text-center">{{ optional($a->issued_date)?->format('Y-m-d') ?? '—' }}</td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('hr.allowances.show', $a) }}" class="btn btn-outline-info" title="عرض">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @can('hr-manage')
                                    @if($a->status === 'active')
                                        <a href="{{ route('hr.allowances.edit', $a) }}" class="btn btn-outline-warning" title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-inbox fa-2x text-muted mb-2" style="display: block;"></i>
                            <p class="text-muted">لا توجد عهد مسجلة</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $allowances->links() }}
        </div>
    </div>
</div>

<!-- Routes Info Modal Button (Optional) -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11;">
    <button class="btn btn-info btn-sm" data-bs-toggle="tooltip" title="المسارات المتاحة" data-bs-placement="top">
        <i class="fas fa-map"></i>
    </button>
</div>

@endsection
