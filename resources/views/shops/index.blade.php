@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Owner</th>
                                <th>Activity Type</th>
                                <th>Active</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($shops as $shop)
                                @if((Auth::user()->is_owner && $shop->user_id == Auth::id()) || (!Auth::user()->is_owner && $shop->id == Auth::user()->shop_id))
                                <tr>
                                    <td>{{ $shop->name }}</td>
                                    <td>{{ $shop->owner_name }}</td>
                                    <td>{{ $shop->activity_type }}</td>
                                    <td>{{ $shop->is_active ? 'Yes' : 'No' }}</td>
                                    <td>
                                        <a href="{{ route('shops.show', $shop->id) }}" class="btn btn-info btn-sm">View</a>
                                        <a href="{{ route('shops.edit', $shop->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('shops.destroy', $shop->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
