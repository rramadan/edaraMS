@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    @component('hr.document.components.header')
        @slot('title')
            المستندات
        @endslot
        @slot('subtitle')
            إدارة جميع مستندات الموظفين
        @endslot
        @slot('action')
            @can('hr-manage')
                <a href="{{ route('hr.documents.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> رفع مستند
                </a>
            @endcan
        @endslot
    @endcomponent

    @if($documents->count() > 0)
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-info d-flex align-items-center" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <div>
                        إجمالي المستندات: <strong>{{ $documents->total() }}</strong>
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
                ابدأ برفع مستندات الموظفين لإدارتها والتحكم في صلاحياتهم.
            @endslot
            @slot('action')
                @can('hr-manage')
                    <a href="{{ route('hr.documents.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> رفع مستند أول
                    </a>
                @endcan
            @endslot
        @endcomponent
    @endif
</div>
@endsection
