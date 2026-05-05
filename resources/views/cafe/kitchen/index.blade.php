@extends('layouts.app')

@section('title', 'طلبات المطبخ - الكافيه')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Kitchen Items -->
        <div class="col-md-6">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0"><i class="fas fa-utensils"></i> المطبخ</h4>
                </div>
                <div class="card-body">
                    @if($kitchenItems->isEmpty())
                    <div class="text-center text-muted p-5">
                        <i class="fas fa-check-circle fa-3x text-success"></i>
                        <p class="mt-3">لا توجد طلبات في المطبخ</p>
                    </div>
                    @else
                    <div class="list-group">
                        @foreach($kitchenItems as $item)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5>{{ $item->product->product_name ?? 'منتج محذوف' }}</h5>
                                    <p class="mb-0">
                                        <span class="badge bg-primary">الكمية: {{ $item->quantity }}</span>
                                        <span class="badge bg-info">طاولة: {{ $item->order->table->table_number ?? '-' }}</span>
                                        <span class="badge bg-warning">طلب #{{ $item->order->order_number }}</span>
                                    </p>
                                    @if($item->notes)
                                    <small class="text-muted">ملاحظات: {{ $item->notes }}</small>
                                    @endif
                                </div>
                                <div>
                                    <select class="form-select mb-2" onchange="updateItemStatus({{ $item->id }}, this.value)">
                                        <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                                        <option value="preparing" {{ $item->status == 'preparing' ? 'selected' : '' }}>قيد التحضير</option>
                                        <option value="ready" {{ $item->status == 'ready' ? 'selected' : '' }}>جاهز</option>
                                    </select>
                                    <button class="btn btn-sm btn-outline-primary" onclick="printItem({{ $item->id }})">
                                        <i class="fas fa-print"></i> طباعة
                                    </button>
                                </div>
                            </div>
                            <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Bar Items -->
        <div class="col-md-6">
            <div class="card border-info">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0"><i class="fas fa-glass-cheers"></i> البار</h4>
                </div>
                <div class="card-body">
                    @if($barItems->isEmpty())
                    <div class="text-center text-muted p-5">
                        <i class="fas fa-check-circle fa-3x text-success"></i>
                        <p class="mt-3">لا توجد طلبات في البار</p>
                    </div>
                    @else
                    <div class="list-group">
                        @foreach($barItems as $item)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5>{{ $item->product->product_name ?? 'منتج محذوف' }}</h5>
                                    <p class="mb-0">
                                        <span class="badge bg-primary">الكمية: {{ $item->quantity }}</span>
                                        <span class="badge bg-info">طاولة: {{ $item->order->table->table_number ?? '-' }}</span>
                                        <span class="badge bg-warning">طلب #{{ $item->order->order_number }}</span>
                                    </p>
                                    @if($item->notes)
                                    <small class="text-muted">ملاحظات: {{ $item->notes }}</small>
                                    @endif
                                </div>
                                <div>
                                    <select class="form-select mb-2" onchange="updateItemStatus({{ $item->id }}, this.value)">
                                        <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                                        <option value="preparing" {{ $item->status == 'preparing' ? 'selected' : '' }}>قيد التحضير</option>
                                        <option value="ready" {{ $item->status == 'ready' ? 'selected' : '' }}>جاهز</option>
                                    </select>
                                    <button class="btn btn-sm btn-outline-primary" onclick="printItem({{ $item->id }})">
                                        <i class="fas fa-print"></i> طباعة
                                    </button>
                                </div>
                            </div>
                            <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Refresh Button -->
    <div class="row mt-3">
        <div class="col-12 text-center">
            <button class="btn btn-lg btn-secondary" onclick="location.reload()">
                <i class="fas fa-sync"></i> تحديث
            </button>
            <p class="mt-2 text-muted">سيتم التحديث تلقائياً كل 30 ثانية</p>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
function updateItemStatus(itemId, status) {
    fetch(`/cafe/kitchen/item/${itemId}/status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Optional: Show notification
        }
    });
}

function printItem(itemId) {
    fetch(`/cafe/kitchen/item/${itemId}/print`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('تم إرسال الطلب للطباعة');
        }
    });
}

// Auto refresh every 30 seconds
setInterval(() => {
    location.reload();
}, 30000);
</script>
@endpush
