@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">الموردين</div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <a href="{{ route('suppliers.create') }}" class="btn btn-primary mb-3">إضافة مورد جديد</a>

                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                @if(Auth::user()->is_owner)
                                <th>المحل</th>
                                @endif
                                <th>الهاتف</th>
                                <th>العنوان</th>
                                <th>البريد الإلكتروني</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($suppliers as $supplier)
                                <tr>
                                    <td><a href="{{ route('suppliers.show', $supplier) }}">{{ $supplier->name }}</a></td>
                                    @if(Auth::user()->is_owner)
                                    <td>{{ $supplier->shop->name ?? '' }}</td>
                                    @endif
                                    <td>{{ $supplier->phone }}</td>
                                    <td>{{ $supplier->address }}</td>
                                    <td>{{ $supplier->email }}</td>
                                    <td>
                                        <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-warning">تعديل</a>
                                        <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->is_owner ? 6 : 5 }}" class="text-center">لا يوجد موردين.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $suppliers->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
