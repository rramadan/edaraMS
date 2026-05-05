@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>إدارة الأدوار
                        <a href="{{ route('roles.create') }}" class="btn btn-primary float-end">إضافة دور جديد</a>
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>الوصف</th>
                                <th>النوع</th>
                                <th>الصلاحيات</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $role)
                            <tr>
                                <td>
                                    {{ $role->name }}
                                    @if($role->is_basic)
                                        <span class="badge bg-primary">أساسي</span>
                                    @endif
                                </td>
                                <td>{{ $role->description ?? '-' }}</td>
                                <td>
                                    @if($role->is_basic)
                                        <span class="badge bg-success">دور أساسي</span>
                                    @else
                                        <span class="badge bg-secondary">دور مخصص</span>
                                    @endif
                                </td>
                                <td>{{ implode(', ', $role->permissions ?? []) }}</td>
                                <td>
                                    <a href="{{ route('roles.show', $role) }}" class="btn btn-sm btn-info">عرض</a>
                                    <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-warning">تعديل</a>
                                    @if(!$role->is_basic)
                                    <form action="{{ route('roles.destroy', $role) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الدور؟')">حذف</button>
                                    </form>
                                    @endif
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
