@extends('layouts.app')

@section('title', 'إضافة نوع مصروف')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>إضافة نوع مصروف جديد</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('expenses.categories.store') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="name_ar" class="form-label">اسم النوع <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name_ar') is-invalid @enderror" 
                                   id="name_ar" name="name_ar" value="{{ old('name_ar') }}" required>
                            @error('name_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">الوصف</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الحالة</label>
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" id="status_active" name="status" value="1" {{ old('status', 1) == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_active">
                                        مفعل
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" id="status_inactive" name="status" value="0" {{ old('status') == 0 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_inactive">
                                        معطل
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="target" class="form-label">الهدف</label>
                                <input type="text" class="form-control @error('target') is-invalid @enderror" 
                                       id="target" name="target" value="{{ old('target') }}">
                                @error('target')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('expenses.categories.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> العودة
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> حفظ
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

