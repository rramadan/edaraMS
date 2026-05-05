@extends('layouts.app')

@section('title', 'تسجيل مصروف جديد')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>➕ تسجيل مصروف جديد</h2>
<a href="{{ route('expenses.expenses.index') }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> العودة للقائمة
</a>
            </div>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>بيانات المصروف</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('expenses.expenses.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="expense_category_id" class="form-label">نوع المصروف <span class="text-danger">*</span></label>
                                <select class="form-select @error('expense_category_id') is-invalid @enderror" id="expense_category_id" name="expense_category_id" required>
                                    <option value="">اختر النوع</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('expense_category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('expense_category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="expense_date" class="form-label">تاريخ المصروف <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('expense_date') is-invalid @enderror" 
                                       id="expense_date" name="expense_date" value="{{ old('expense_date', now()->format('Y-m-d')) }}" required max="{{ now()->format('Y-m-d') }}">
                                @error('expense_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="branch_id" class="form-label">الفرع <span class="text-danger">*</span></label>
                                <select class="form-select @error('branch_id') is-invalid @enderror" id="branch_id" name="branch_id" required>
                                    <option value="">اختر الفرع</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="amount" class="form-label">المبلغ <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" name="amount" value="{{ old('amount') }}" required min="0.01">
                                <div class="form-text">جنيه مصري</div>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="payment_method" class="form-label">طريقة الدفع <span class="text-danger">*</span></label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                                    <option value="">اختر الطريقة</option>
                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>نقدي</option>
                                    <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>بنك</option>
                                    <option value="vault" {{ old('payment_method') == 'vault' ? 'selected' : '' }}>خزنة</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="beneficiary" class="form-label">الجهة المستفيدة <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('beneficiary') is-invalid @enderror" 
                                       id="beneficiary" name="beneficiary" value="{{ old('beneficiary') }}" required>
                                @error('beneficiary')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="attachment" class="form-label">مرفق (فاتورة/إيصال)</label>
                                <input type="file" class="form-control @error('attachment') is-invalid @enderror" 
                                       id="attachment" name="attachment" accept="image/*,.pdf">
                                <div class="form-text">اختياري - jpg, png, pdf (max 2MB)</div>
                                @error('attachment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label">ملاحظات</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-save"></i> حفظ المصروف
                            </button>
<a href="{{ route('expenses.expenses.index') }}" class="btn btn-secondary btn-lg">
    <i class="bi bi-arrow-left"></i> إلغاء
</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

