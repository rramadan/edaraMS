@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>تفاصيل طلب السلفة</h3>

    <div class="card">
        <div class="card-body">
            <p><strong>الموظف:</strong> {{ $advance->employee?->name ?? '—' }}</p>
            <p><strong>المبلغ:</strong> {{ number_format($advance->amount,2) }}</p>
            <p><strong>الأقساط:</strong> {{ $advance->installments }}</p>
            <p><strong>الحالة:</strong> {{ $advance->status }}</p>
            <p><strong>تاريخ الطلب:</strong> {{ optional($advance->request_date)->format('Y-m-d') }}</p>
            <p><strong>الملاحظات:</strong> {{ $advance->notes ?? '—' }}</p>
        </div>
    </div>

    <a href="{{ route('hr.advances.index') }}" class="btn btn-secondary mt-3">عودة</a>
    @can('hr-manage')
        <a href="{{ route('hr.advances.edit', $advance) }}" class="btn btn-warning mt-3">تعديل</a>
        @if($advance->status === 'pending')
            <button type="button" class="btn btn-success mt-3" data-bs-toggle="modal" data-bs-target="#approveModal">موافقة</button>
            <button type="button" class="btn btn-danger mt-3" data-bs-toggle="modal" data-bs-target="#rejectModal">رفض</button>
        @endif
    @endcan
</div>

<!-- Modal للموافقة -->
@if($advance->status === 'pending')
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveModalLabel">موافقة على السلفة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('hr.advances.approve', $advance) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="started_deducting_from" class="form-label">تاريخ بدء الخصم</label>
                        <input type="date" class="form-control" id="started_deducting_from" name="started_deducting_from" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">موافقة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal للرفض -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">رفض السلفة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('hr.advances.reject', $advance) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">سبب الرفض</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-danger">رفض</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
