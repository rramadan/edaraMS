@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Shop</div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('shops.update', $shop) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="name">Shop Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $shop->name) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="owner_name">Owner Name</label>
                            <input type="text" class="form-control" id="owner_name" name="owner_name" value="{{ old('owner_name', $shop->owner_name) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="activity_type">Activity Type</label>
                            <input type="text" class="form-control" id="activity_type" name="activity_type" value="{{ old('activity_type', $shop->activity_type) }}" required>
                        </div>
                        <div class="form-group">
                            <input type="file" class="form-control" id="logo" name="logo">
                            @if($shop->logo)
                                <img src="{{ asset('storage/' . $shop->logo) }}" alt="Logo" width="100">
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="tax_number">Tax Number</label>
                            <input type="text" class="form-control" id="tax_number" name="tax_number" value="{{ old('tax_number', $shop->tax_number) }}">
                        </div>
                        <div class="form-group">
                            <label for="commercial_record">Commercial Record</label>
                            <input type="text" class="form-control" id="commercial_record" name="commercial_record" value="{{ old('commercial_record', $shop->commercial_record) }}">
                        </div>
                        <div class="form-group">
                            <label for="is_active">Active</label>
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $shop->is_active) ? 'checked' : '' }}>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('shops.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
            </div>
        </div>
    </div>
</div>
@endsection
