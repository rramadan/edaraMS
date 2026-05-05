@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Create Shop</div>
                <div class="card-body">
                    <form action="{{ route('shops.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="name">Shop Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="owner_name">Owner Name</label>
                            <input type="text" class="form-control" id="owner_name" name="owner_name" required>
                        </div>
                        <div class="form-group">
                            <label for="activity_type">Activity Type</label>
                            <input type="text" class="form-control" id="activity_type" name="activity_type" required>
                        </div>
                        <div class="form-group">
                            <label for="logo">Logo</label>
                            <input type="file" class="form-control" id="logo" name="logo">
                        </div>
                        <div class="form-group">
                            <label for="tax_number">Tax Number</label>
                            <input type="text" class="form-control" id="tax_number" name="tax_number">
                        </div>
                        <div class="form-group">
                            <label for="commercial_record">Commercial Record</label>
                            <input type="text" class="form-control" id="commercial_record" name="commercial_record">
                        </div>
                        <button type="submit" class="btn btn-primary">Create</button>
                        <a href="{{ route('shops.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
