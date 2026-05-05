@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">تعديل وحدة القياس</div>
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

                    <form method="POST" action="{{ route('units.update', $unit) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="name">اسم الوحدة</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $unit->name) }}" required placeholder="مثال: كيلو، قطعة، علبة">
                        </div>
                        <div class="form-group mb-3">
                            <label for="type">النوع</label>
                            <select class="form-control" id="type" name="type" required>
                                <option value="piece" {{ old('type', $unit->type) == 'piece' ? 'selected' : '' }}>قطعة (عدد)</option>
                                <option value="weight" {{ old('type', $unit->type) == 'weight' ? 'selected' : '' }}>وزن (كجم/جم)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">حفظ التعديل</button>
                        <a href="{{ route('units.create') }}" class="btn btn-secondary">رجوع لقائمة الوحدات</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection