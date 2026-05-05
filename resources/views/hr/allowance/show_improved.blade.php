@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-2">
                <i class="fas fa-eye"></i> تفاصيل العهدة #{{ $allowance->id }}
            </h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('hr.allowances.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> العودة
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Main Information -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0">
                        @php
                            $statusColor = [
                                'active' => 'success',
                                'returned' => 'warning',
                                'missing' => 'danger'
                            ];
                            $statusLabel = [
                                'active' => 'نشطة',
                                'returned' => 'مرتجعة',
                                'missing' => 'مفقودة'
                            ];
                        @endphp
                        <span class="badge bg-{{ $statusColor[$allowance->status] ?? 'secondary' }} float-end">
                            {{ $statusLabel[$allowance->status] ?? $allowance->status }}
                        </span>
                        معلومات العهدة
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">الموظف</label>
                            <p class="fs-5 fw-bold">
                                <i class="fas fa-user-circle text-primary"></i>
                                {{ $allowance->employee?->name ?? 'غير محدد' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">نوع العنصر</label>
                            <p class="fs-5 fw-bold">
                                @php
                                    $typeIcons = [
                                        'cash' => ['name' => 'نقد', 'icon' => 'fa-money-bill', 'color' => 'success'],
                                        'device' => ['name' => 'جهاز', 'icon' => 'fa-laptop', 'color' => 'info'],
                                        'inventory' => ['name' => 'مخزون', 'icon' => 'fa-boxes', 'color' => 'warning'],
                                        'other' => ['name' => 'أخرى', 'icon' => 'fa-tag', 'color' => 'secondary']
                                    ];
                                    $type = $typeIcons[$allowance->item_type] ?? ['name' => 'غير معروف', 'icon' => 'fa-question'];
                                @endphp
                                <i class="fas {{ $type['icon'] }} text-{{ $type['color'] }}"></i>
                                {{ $type['name'] }}
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">تاريخ الإصدار</label>
                            <p class="fs-5">
                                <i class="fas fa-calendar"></i>
                                {{ optional($allowance->issued_date)->format('Y-m-d') }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">أصدرها</label>
                            <p class="fs-5">
                                <i class="fas fa-user-tie"></i>
                                {{ $allowance->issuer?->name ?? 'غير محدد' }}
                            </p>
                        </div>
                    </div>

                    @if($allowance->amount)
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted small">المبلغ</label>
                                <p class="fs-5 fw-bold text-success">
                                    <i class="fas fa-coins"></i>
                                    {{ Number::currency($allowance->amount, 'SAR', 'ar') }}
                                </p>
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label text-muted small">الوصف</label>
                        <p>{{ $allowance->description }}</p>
                    </div>

                    @if($allowance->notes)
                        <div class="mb-3">
                            <label class="form-label text-muted small">ملاحظات</label>
                            <p class="p-3 bg-light border rounded">{{ $allowance->notes }}</p>
                        </div>
                    @endif

                    @if($allowance->status !== 'active')
                        <div class="border-top pt-3 mt-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label text-muted small">تاريخ الاسترجاع/الإغلاق</label>
                                    <p class="fs-5">
                                        <i class="fas fa-calendar-check"></i>
                                        {{ optional($allowance->return_date)->format('Y-m-d') }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted small">استقبلها</label>
                                    <p class="fs-5">
                                        <i class="fas fa-user-check"></i>
                                        {{ $allowance->receiver?->name ?? 'غير محدد' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            @can('hr-manage')
                @if($allowance->status === 'active')
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-header bg-light border-bottom">
                            <h5 class="mb-0">الإجراءات المتاحة</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <a href="{{ route('hr.allowances.edit', $allowance) }}" class="btn btn-warning w-100">
                                        <i class="fas fa-edit"></i> تعديل
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#returnModal">
                                        <i class="fas fa-undo"></i> إرجاع العهدة
                                    </button>
                                </div>
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#missingModal">
                                        <i class="fas fa-exclamation-triangle"></i> تسجيل كمفقودة
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endcan
        </div>

        <!-- Timeline Sidebar -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-history"></i> السجل الزمني
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker bg-success"></div>
                            <div class="ps-3">
                                <p class="small text-muted mb-0">{{ optional($allowance->created_at)->format('Y-m-d H:i') }}</p>
                                <p class="mb-0"><strong>تم إنشاء العهدة</strong></p>
                            </div>
                        </div>

                        @if($allowance->status !== 'active')
                            <div class="timeline-item mb-3">
                                <div class="timeline-marker bg-{{ $statusColor[$allowance->status] ?? 'secondary' }}"></div>
                                <div class="ps-3">
                                    <p class="small text-muted mb-0">{{ optional($allowance->return_date)->format('Y-m-d') }}</p>
                                    <p class="mb-0"><strong>{{ $statusLabel[$allowance->status] }} على الحالة</strong></p>
                                </div>
                            </div>
                        @endif

                        <div class="timeline-item">
                            <div class="timeline-marker bg-secondary"></div>
                            <div class="ps-3">
                                <p class="small text-muted mb-0">{{ optional($allowance->updated_at)->format('Y-m-d H:i') }}</p>
                                <p class="mb-0"><strong>آخر تحديث</strong></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h6 class="card-title mb-3">ملخص العهدة</h6>
                    <div class="row text-center">
                        <div class="col-12 mb-3">
                            <p class="text-muted small mb-1">الحالة</p>
                            <p class="fs-5 mb-0">
                                <span class="badge bg-{{ $statusColor[$allowance->status] ?? 'secondary' }} fs-6">
                                    {{ $statusLabel[$allowance->status] ?? $allowance->status }}
                                </span>
                            </p>
                        </div>
                        <div class="col-12">
                            <p class="text-muted small mb-1">مدة العهدة</p>
                            <p class="fs-5 mb-0">
                                {{ $allowance->issued_date->diffInDays($allowance->return_date ?? now()) }} يوم
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Return Modal -->
<div class="modal fade" id="returnModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إرجاع العهدة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('hr.allowances.return', $allowance) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">تاريخ الإرجاع</label>
                        <input type="date" name="return_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="حالة العهدة، إن وجدت ملاحظات..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> تأكيد الإرجاع
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Missing Modal -->
<div class="modal fade" id="missingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">تسجيل عهدة مفقودة</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('hr.allowances.missing', $allowance) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        تحذير: ستؤدي هذه العملية إلى تسجيل العهدة كمفقودة
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ملاحظات توضيحية</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="اشرح ظروف فقدان العهدة..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-check"></i> تأكيد التسجيل كمفقودة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .timeline {
        position: relative;
        padding-left: 0;
    }

    .timeline-item {
        display: flex;
        position: relative;
    }

    .timeline-marker {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin-top: 5px;
    }
</style>
@endsection
