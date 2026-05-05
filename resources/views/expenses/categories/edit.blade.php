@extends('layouts.app')

@section('title', 'تعديل نوع مصروف')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between mb-4">
                <h4>تعديل "{{ $category->name_ar }}"</h4>
                <a href="{{ route('expenses.categories.index') }}" class="btn btn-secondary">
                    العودة
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('expenses.categories.update', $category) }}">
                        @csrf @method('PUT')
                        
                        <div class="mb-3">
                            <label for="name_ar" class="form-label">الاسم <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name_ar') is-invalid @enderror" 
                                   id="name_ar" name="name_ar" value="{{ old('name_ar', $category->name_ar) }}" required>
                            @error('name_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">الوصف</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">الحالة</label>
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" id="status1" name="status" value="1" {{ old('status', $category->status) == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status1">مفعل</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" id="status0" name="status" value="0" {{ old('status', $category->status) == 0 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status0">معطل</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="target" class="form-label">الهدف</label>
                                <input type="text" class="form-control" id="target" name="target" value="{{ old('target', $category->target) }}">
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                حفظ التعديلات
                            </button>
                            <a href="{{ route('expenses.categories.index') }}" class="btn btn-outline-secondary">
                                إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

