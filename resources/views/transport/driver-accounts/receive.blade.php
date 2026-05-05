@extends('transport.layouts.main')

@section('title', 'جدول الاستلام - ' . $driver->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-cash-coin me-2"></i>جدول الاستلام - {{ $driver->name }}</h2>
    <div>
        <a href="{{ route('transport.driver-accounts.show', $driver->id) }}" class="btn btn-info text-white">
            <i class="bi bi-wallet2 me-1"></i> حساب السائق
        </a>
        <a href="{{ route('transport.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-right me-1"></i> العودة للوحة
        </a>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small">الراتب</div>
                        <div class="h4">{{ number_format($driver->salary ?? 0, 2) }}</div>
                    </div>
                    <i class="bi bi-cash-stack" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <!--<div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small">نصيب السواق</div>
                        <div class="h4">{{ number_format($totalNetDriverShare, 2) }}</div>
                    </div>
                    <i class="bi bi-person-badge" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>-->
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small">المستلم</div>
                        <div class="h4">{{ number_format($totalReceived, 2) }}</div>
                    </div>
                    <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small">المتبقي</div>
                        <div class="h4">{{ number_format($remainingBalance, 2) }}</div>
                    </div>
                    <i class="bi bi-hourglass-split" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Driver Info -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-person me-2"></i>معلومات السائق
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <strong>اسم السائق:</strong> {{ $driver->name }}
                    </div>
                    <div class="col-md-3">
                        <strong>رقم الهاتف:</strong> {{ $driver->phone_number ?? '-' }}
                    </div>
                    <div class="col-md-3">
                        <strong>نسبة العمولة:</strong> {{ $driver->commission_rate ?? 0 }}%
                    </div>
                    <div class="col-md-3">
                        <strong>عدد الرحلات:</strong> {{ $trips->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Receipts Table (جدول الاستلام) -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-list-check me-2"></i>جدول الاستلام
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>رقم الإيصال</th>
                        <th>التاريخ</th>
                        <th>المبلغ</th>
                        <th>الوصف</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($receipts as $receipt)
                        <tr>
                            <td>#{{ $receipt->id }}</td>
                            <td>{{ $receipt->custody_date->format('Y-m-d') }}</td>
                            <td class="text-success"><strong>{{ number_format($receipt->amount, 2) }}</strong></td>
                            <td>{{ $receipt->description ?? '-' }}</td>
                            <td>
                                @if($receipt->status == 'مغلق')
                                    <span class="badge bg-success">مغلق</span>
                                @else
                                    <span class="badge bg-warning">مفتوح</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                لا توجد استلامات مسجلة
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="table-secondary">
                        <td colspan="2"><strong>الإجمالي</strong></td>
                        <td class="text-success"><strong>{{ number_format($totalReceived, 2) }}</strong></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Add Receipt Modal -->
<div class="mt-4">
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#receiptModal">
        <i class="bi bi-plus-circle me-1"></i> تسجيل استلام جديد
    </button>
</div>

<!-- Receipt Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تسجيل استلام</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('transport.driver-accounts.receive.store', $driver->id) }}" method="POST" id="receiptForm">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <div class="row">
                            <div class="col-6">
                                <strong>الراتب:</strong> {{ number_format($salary, 2) }}
                            </div>
                            <div class="col-6">
                                <strong>المتبقي:</strong> <span id="remainingBalanceDisplay">{{ number_format($remainingBalance, 2) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">المبلغ</label>
                        <input type="number" name="amount" id="amountInput" class="form-control" step="0.01" required>
                        <div class="form-text text-danger d-none" id="amountError"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">التاريخ</label>
                        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="submitBtn">حفظ</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('receiptForm');
        const amountInput = document.getElementById('amountInput');
        const amountError = document.getElementById('amountError');
        const submitBtn = document.getElementById('submitBtn');
        
        const salary = {{ $salary }};
        
        amountInput.addEventListener('input', function() {
            const amount = parseFloat(this.value) || 0;
            
            if (amount > salary) {
                amountError.textContent = 'المبلغ المستلم (' + amount.toFixed(2) + ') أكبر من الراتب (' + salary.toFixed(2) + ')';
                amountError.classList.remove('d-none');
                submitBtn.disabled = true;
            } else {
                amountError.classList.add('d-none');
                submitBtn.disabled = false;
            }
        });
        
        form.addEventListener('submit', function(e) {
            const amount = parseFloat(amountInput.value) || 0;
            
            if (amount > salary) {
                e.preventDefault();
                amountError.textContent = 'المبلغ المستلم (' + amount.toFixed(2) + ') أكبر من الراتب (' + salary.toFixed(2) + ')';
                amountError.classList.remove('d-none');
            }
        });
    });
</script>
@endpush
@endsection
