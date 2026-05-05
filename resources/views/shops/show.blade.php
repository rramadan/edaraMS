@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Shop Details</div>
                <div class="card-body">
                    <h5>{{ $shop->name }}</h5>
                    <p><strong>Owner:</strong> {{ $shop->owner_name }}</p>
                    <p><strong>Activity Type:</strong> {{ $shop->activity_type }}</p>
                    @if($shop->logo)
                        <p><strong>Logo:</strong> <img src="{{ asset('storage/' . $shop->logo) }}" alt="Logo" width="100"></p>
                    @endif
                    <p><strong>Tax Number:</strong> {{ $shop->tax_number }}</p>
                    <p><strong>Commercial Record:</strong> {{ $shop->commercial_record }}</p>
                    <p><strong>Active:</strong> {{ $shop->is_active ? 'Yes' : 'No' }}</p>
                    <a href="{{ route('shops.edit', $shop) }}" class="btn btn-primary">Edit</a>
                    <a href="{{ route('shops.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
