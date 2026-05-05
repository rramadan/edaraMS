@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">الفروع</div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <a href="{{ route('branches.create') }}" class="btn btn-primary mb-3">إضافة فرع جديد</a>

                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                @if(Auth::user()->is_owner)
                                <th>المحل</th>
                                @endif
                                <th>الفرع الرئيسي</th>
                                <th>الهاتف</th>
                                <th>المدينة</th>
                                <th>نشط</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($branches as $branch)
                                <tr>
                                    <td><a href="{{ route('branches.show', $branch) }}">{{ $branch->name }}</a></td>
                                    @if(Auth::user()->is_owner)
                                    <td>{{ $branch->shop->name ?? '' }}</td>
                                    @endif
                                    <td>{{ $branch->is_main ? 'نعم' : 'لا' }}</td>
                                    <td>{{ $branch->phone }}</td>
                                    <td>{{ $branch->city }}</td>
                                    <td>{{ $branch->is_active ? 'نعم' : 'لا' }}</td>
                                    <td>
                                        <a href="{{ route('branches.edit', $branch) }}" class="btn btn-sm btn-warning">تعديل</a>
                                        <form action="{{ route('branches.destroy', $branch) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->is_owner ? 7 : 6 }}" class="text-center">لا توجد فروع.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection