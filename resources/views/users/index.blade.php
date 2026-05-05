@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>إدارة الموظفين
                        <a href="{{ route('users.create') }}" class="btn btn-primary float-end">إضافة موظف جديد</a>
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary float-end me-2">إدارة الأدوار</a>
                    </h4>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('users.index') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="shop_id" class="form-label">فلترة حسب المحل</label>
                                <select name="shop_id" id="shop_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">جميع المحلات</option>
                                    @foreach($shops as $shop)
                                        <option value="{{ $shop->id }}" {{ request('shop_id') == $shop->id ? 'selected' : '' }}>{{ $shop->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </form>

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>البريد الإلكتروني</th>
                                <th>الهاتف</th>
                                @if(Auth::user()->is_owner)
                                <th>المحل</th>
                                @endif
                                <th>الدور</th>
                                <th>الفرع</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->employee?->phone ?? 'غير محدد' }}</td>
                                @if(Auth::user()->is_owner)
                                <td>{{ $user->employee?->shop?->name ?? 'غير محدد' }}</td>
                                @endif
                                <td>{{ $user->employee?->role?->name ?? 'غير محدد' }}</td>
                                <td>{{ $user->employee?->branch?->name ?? 'غير محدد' }}</td>
                                <td>
                                    @if($user->employee?->is_active)
                                        <span class="badge bg-success">نشط</span>
                                    @else
                                        <span class="badge bg-danger">غير نشط</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-info">عرض</a>
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning">تعديل</a>
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الموظف؟')">حذف</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
