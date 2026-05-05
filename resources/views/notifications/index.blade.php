@extends('layouts.app')

@section('title', 'الإشعارات')
@section('header-title', 'الإشعارات')
@section('header-subtitle', 'عرض جميع إشعارات النظام')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            @if($notifications->isEmpty())
                <div class="alert alert-info">لا توجد إشعارات.</div>
            @else
                <div class="list-group">
                    @foreach($notifications as $notification)
                        <div class="list-group-item d-flex justify-content-between align-items-start {{ $notification->is_read ? '' : 'bg-light' }}">
                            <div class="ms-2 me-auto">
                                <div class="fw-bold">{{ $notification->title }}</div>
                                <div>{{ $notification->message }}</div>
                                <small class="text-muted">{{ $notification->created_at->format('Y-m-d H:i') }}</small>
                            </div>
                            <span class="badge rounded-pill bg-{{ $notification->is_read ? 'secondary' : 'warning' }} text-dark">{{ $notification->is_read ? 'مقروء' : 'جديد' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
