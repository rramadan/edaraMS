@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>تفاصيل الموظف
                        <a href="{{ route('users.index') }}" class="btn btn-secondary float-end">العودة</a>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>المعلومات الأساسية</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th>الاسم:</th>
                                    <td>{{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <th>البريد الإلكتروني:</th>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <th>الهاتف:</th>
                                    <td>{{ $user->employee?->phone ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <th>الدور:</th>
                                    <td>{{ $user->employee?->role?->name ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <th>الفرع:</th>
                                    <td>{{ $user->employee?->branch?->name ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <th>المحل:</th>
                                    <td>{{ $user->employee?->shop?->name ?? 'غير محدد' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>الحالة والصلاحيات</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th>الحالة:</th>
                                    <td>
                                        @if($user->employee?->is_active)
                                            <span class="badge bg-success">نشط</span>
                                        @else
                                            <span class="badge bg-danger">غير نشط</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>صاحب المحل:</th>
                                    <td>
                                        @if($user->employee?->is_owner)
                                            <span class="badge bg-primary">نعم</span>
                                        @else
                                            <span class="badge bg-secondary">لا</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>تاريخ التسجيل:</th>
                                    <td>{{ $user->created_at->format('Y-m-d H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>آخر تحديث:</th>
                                    <td>{{ $user->updated_at->format('Y-m-d H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($user->employee?->role)
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5>الصلاحيات</h5>
                            <div class="row">
                                @foreach($user->employee?->role?->permissions ?? [] as $permission)
                                <div class="col-md-3 mb-2">
                                    <span class="badge bg-info">{{ $permission }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">تعديل</a>
                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الموظف؟')">حذف</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
