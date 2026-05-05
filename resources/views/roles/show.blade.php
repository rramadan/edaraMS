@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>عرض الدور</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">الاسم</label>
                            <p>{{ $role->name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">الصلاحيات</label>
                            <p>{{ implode(', ', $role->permissions ?? []) }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">تاريخ الإنشاء</label>
                            <p>{{ $role->created_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">تاريخ التحديث</label>
                            <p>{{ $role->updated_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('roles.edit', $role) }}" class="btn btn-warning">تعديل</a>
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">العودة إلى القائمة</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
