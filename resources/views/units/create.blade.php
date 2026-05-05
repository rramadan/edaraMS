@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">إضافة وحدة قياس</div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('units.store') }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="name">اسم الوحدة</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required placeholder="مثال: كيلو، قطعة، علبة">
                        </div>
                        <div class="form-group mb-3">
                            <label for="type">النوع</label>
                            <select class="form-control" id="type" name="type" required>
                                <option value="piece" {{ old('type') == 'piece' ? 'selected' : '' }}>قطعة (عدد)</option>
                                <option value="weight" {{ old('type') == 'weight' ? 'selected' : '' }}>وزن (كجم/جم)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">حفظ</button>
                        <a href="{{ route('inventories.index') }}" class="btn btn-secondary">إلغاء</a>
                    </form>
                </div>
            </div>

            @if($units->isNotEmpty())
                <div class="card mt-4">
                    <div class="card-header">الوحدات الحالية</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>اسم الوحدة</th>
                                        <th>النوع</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($units as $unit)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $unit->name }}</td>
                                            <td>{{ $unit->type === 'piece' ? 'قطعة' : 'وزن' }}</td>
                                            <td>
                                                <a href="{{ route('units.edit', $unit) }}" class="btn btn-sm btn-warning">تعديل</a>
                                                <form action="{{ route('units.destroy', $unit) }}" method="POST" class="d-inline-block" onsubmit="return confirm('هل أنت متأكد من حذف هذه الوحدة؟');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
