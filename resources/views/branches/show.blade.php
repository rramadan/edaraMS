@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Branch Details</div>
                <div class="card-body">
                    <h5>{{ $branch->name }}</h5>
                    <p><strong>Shop:</strong> {{ $branch->shop->name }}</p>
                    <p><strong>Main Branch:</strong> {{ $branch->is_main ? 'Yes' : 'No' }}</p>
                    <p><strong>Phone:</strong> {{ $branch->phone }}</p>
                    <p><strong>Address:</strong> {{ $branch->address }}</p>
                    <p><strong>City:</strong> {{ $branch->city }}</p>
                    <p><strong>Governorate:</strong> {{ $branch->governorate }}</p>
                    <p><strong>Active:</strong> {{ $branch->is_active ? 'Yes' : 'No' }}</p>
                    <a href="{{ route('branches.edit', $branch) }}" class="btn btn-primary">Edit</a>
                    <a href="{{ route('branches.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
