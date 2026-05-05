@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    @component('hr.document.components.header')
        @slot('title')
            مستنداتي
        @endslot
        @slot('subtitle')
            جميع المستندات الخاصة بك
        @endslot
    @endcomponent

    @if($documents->count() > 0)
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-info d-flex align-items-center" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <div>
                        لديك <strong>{{ $documents->total() }}</strong> مستند(ات)
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                @foreach($documents as $doc)
                    @component('hr.document.components.document-card', ['document' => $doc]) @endcomponent
                @endforeach
            </div>
        </div>

        <nav class="d-flex justify-content-center mt-4">
            {{ $documents->links('pagination::bootstrap-5') }}
        </nav>
    @else
        @component('hr.document.components.empty-state')
            @slot('message')
                لا توجد مستندات حالياً
            @endslot
            @slot('description')
                لم يتم رفع أي مستندات لحسابك بعد
            @endslot
        @endcomponent
    @endif

    <div class="mt-3">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> عودة
        </a>
    </div>
</div>
@endsection
