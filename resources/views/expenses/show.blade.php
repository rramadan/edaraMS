@extends('layouts.app')

@section('title', 'عرض المصروف - ' . $expense->beneficiary)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>💰 عرض تفاصيل المصروف</h2>
                <a href="{{ route('expenses.expenses.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> العودة للقائمة
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>تفاصيل المصروف #{{ $expense->id }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8">
                            <!-- Basic Expense Info -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="text-muted">رقم المصروف:</h6>
                                        <p class="mb-0 font-weight-bold">#{{ $expense->id }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="text-muted">التاريخ:</h6>
                                        <p class="mb-0">{{ $expense->expense_date->format('Y-m-d') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="text-muted">النوع:</h6>
                                        <span class="badge bg-info fs-6 px-3 py-2">
                                            {{ $expense->category->name_ar ?? 'غير محدد' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="text-muted">الفرع:</h6>
                                        <p class="mb-0">{{ $expense->branch->name ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="info-item">
                                        <h6 class="text-muted">المبلغ:</h6>
                                        <span class="badge bg-danger fs-5 px-4 py-3">
                                            {{ number_format($expense->amount, 2) }} جنيه
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-item">
                                        <h6 class="text-muted">طريقة الدفع:</h6>
                                        @switch($expense->payment_method)
                                            @case('cash') <span class="badge bg-success fs-6 px-3 py-2">نقدي</span> @break
                                            @case('bank') <span class="badge bg-info fs-6 px-3 py-2">بنكي</span> @break
                                            @case('vault') <span class="badge bg-warning fs-6 px-3 py-2">خزنة</span> @break
                                            @default('-')
                                        @endswitch
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-item">
                                        <h6 class="text-muted">الجهة المستفيدة:</h6>
                                        <p class="mb-0 font-weight-bold">{{ $expense->beneficiary }}</p>
                                    </div>
                                </div>
                            </div>

                            @if($expense->notes)
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="info-item">
                                        <h6 class="text-muted">ملاحظات:</h6>
                                        <p class="mb-0">{{ $expense->notes }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($expense->creator)
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="text-muted">مسجل بواسطة:</h6>
                                        <p class="mb-0">{{ $expense->creator->name ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Dates -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="text-muted">تاريخ الإنشاء:</h6>
                                        <p class="mb-0">{{ $expense->created_at->format('Y-m-d H:i') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="text-muted">آخر تحديث:</h6>
                                        <p class="mb-0">{{ $expense->updated_at->format('Y-m-d H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Attachment & Actions -->
                        <div class="col-lg-4">
                            <div class="card bg-light mb-4">
                                <div class="card-body text-center">
                                    <h6 class="card-title mb-3">المرفق</h6>

                                    @if($expense->attachment)
                                        @php
                                            $disk = \Illuminate\Support\Facades\Storage::disk('public');
                                            $exists = $disk->exists($expense->attachment);
                                            $url = asset('storage/' . $expense->attachment);
                                            $extension = strtolower(pathinfo($expense->attachment, PATHINFO_EXTENSION));
                                        @endphp

                                        @if($exists)
                                            @if(in_array($extension, ['pdf']))
                                                <a href="{{ $url }}" target="_blank" class="btn btn-outline-primary mb-2">
                                                    <i class="bi bi-file-earmark-pdf"></i> عرض PDF
                                                </a>
                                            @else
                                                <a href="{{ $url }}" target="_blank">
                                                <img src="{{ $url }}" class="img-thumbnail" alt="مرفق المصروف" style="max-height: 200px;" onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\'alert alert-warning py-2\'><i class=\'bi bi-exclamation-triangle\'></i> الصورة غير متاحة (404)<br><small>تأكد من الأمر php artisan storage:link</small></div>';">
                                                </a>
                                            @endif
                                        @else
                                            <div class="alert alert-warning">
                                                <i class="bi bi-exclamation-triangle"></i> الملف غير موجود
                                            </div>
                                        @endif
                                    @else
                                        <p class="text-muted">لا يوجد مرفق</p>
                                    @endif
                                </div>
                            </div>

                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-3">الإجراءات</h5>
                                    <a href="{{ route('expenses.expenses.edit', $expense) }}" class="btn btn-warning mb-2">
                                        <i class="bi bi-pencil"></i> تعديل
                                    </a>
                                    <a href="{{ route('expenses.expenses.index') }}" class="btn btn-secondary mb-2">
                                        <i class="bi bi-list"></i> القائمة
                                    </a>
                                    <form method="POST" action="{{ route('expenses.expenses.destroy', $expense) }}" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('هل أنت متأكد من حذف هذا المصروف؟')">
                                            <i class="bi bi-trash"></i> حذف
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
