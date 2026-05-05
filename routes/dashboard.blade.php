@extends('layouts.app')

@section('title', 'لوحة تحكم المتجر الإلكتروني')

@section('header-title', 'إدارة المتجر الإلكتروني')
@section('header-subtitle', 'متابعة الطلبات والمنتجات المعروضة')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">مرحباً بك في لوحة تحكم المتجر</h5>
                    <p class="card-text">هنا يمكنك إدارة الطلبات الواردة من المتجر الإلكتروني، وتخصيص واجهة المتجر.</p>
                    
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="d-grid gap-2">
                                @if(auth()->user()->shop && auth()->user()->shop->slug)
                                    <a href="{{ route('online-store.home', auth()->user()->shop->slug) }}" target="_blank" class="btn btn-outline-primary">
                                        <i class="fas fa-external-link-alt"></i> زيارة المتجر
                                    </a>
                                @else
                                    <button class="btn btn-secondary" disabled>المتجر غير مفعل</button>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <!-- مساحة لإضافة أزرار أخرى مستقبلاً مثل "الطلبات" -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection