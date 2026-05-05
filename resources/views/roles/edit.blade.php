@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>تعديل الدور</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('roles.update', $role) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">الاسم</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ $role->name }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الصلاحيات</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="sales" name="permissions[]" value="sales" {{ in_array('sales', $role->permissions ?? []) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="sales">
                                        المبيعات
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="purchases" name="permissions[]" value="purchases" {{ in_array('purchases', $role->permissions ?? []) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="purchases">
                                        المشتريات
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="edit_products" name="permissions[]" value="edit_products" {{ in_array('edit_products', $role->permissions ?? []) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="edit_products">
                                        تعديل المنتجات
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="reports" name="permissions[]" value="reports" {{ in_array('reports', $role->permissions ?? []) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="reports">
                                        التقارير
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="manage_users" name="permissions[]" value="manage_users" {{ in_array('manage_users', $role->permissions ?? []) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="manage_users">
                                        إدارة المستخدمين
                                    </label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">تحديث</button>
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">إلغاء</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
