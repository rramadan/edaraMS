@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>إضافة دور جديد</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('roles.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">الاسم</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الصلاحيات</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="sales" name="permissions[]" value="sales">
                                    <label class="form-check-label" for="sales">
                                        المبيعات
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="purchases" name="permissions[]" value="purchases">
                                    <label class="form-check-label" for="purchases">
                                        المشتريات
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="edit_products" name="permissions[]" value="edit_products">
                                    <label class="form-check-label" for="edit_products">
                                        تعديل المنتجات
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="reports" name="permissions[]" value="reports">
                                    <label class="form-check-label" for="reports">
                                        التقارير
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="manage_users" name="permissions[]" value="manage_users">
                                    <label class="form-check-label" for="manage_users">
                                        إدارة المستخدمين
                                    </label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">إضافة</button>
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">إلغاء</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
