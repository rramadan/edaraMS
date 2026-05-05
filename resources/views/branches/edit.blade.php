@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Branch</div>
                <div class="card-body">
                    <form action="{{ route('branches.update', $branch) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="shop_id">Shop</label>
                            <select class="form-control" id="shop_id" name="shop_id" required>
                                @foreach($shops as $shop)
                                    <option value="{{ $shop->id }}" {{ $branch->shop_id == $shop->id ? 'selected' : '' }}>{{ $shop->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="name">Branch Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $branch->name }}" required>
                        </div>
                        <div class="form-group">
                            <label for="is_main">Is Main Branch</label>
                            <input type="checkbox" id="is_main" name="is_main" value="1" {{ $branch->is_main ? 'checked' : '' }}>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="{{ $branch->phone }}">
                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea class="form-control" id="address" name="address">{{ $branch->address }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" class="form-control" id="city" name="city" value="{{ $branch->city }}">
                        </div>
                        <div class="form-group">
                            <label for="governorate">Governorate</label>
                            <input type="text" class="form-control" id="governorate" name="governorate" value="{{ $branch->governorate }}">
                        </div>
                        <div class="form-group">
                            <label for="is_active">Active</label>
                            <input type="checkbox" id="is_active" name="is_active" value="1" {{ $branch->is_active ? 'checked' : '' }}>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('branches.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
