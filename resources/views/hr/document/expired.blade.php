@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    @component('hr.document.components.header')
        @slot('title')
            المستندات المنتهية الصلاحية
        @endslot
        @slot('subtitle')
            مستندات انتهت صلاحيتها وتحتاج إلى تجديد
        @endslot
    @endcomponent

    @if($documents->count() > 0)
        <div class="alert alert-danger d-flex align-items-center" role="alert">
            <i class="fas fa-times-circle me-2"></i>
            <div>
                يوجد <strong>{{ $documents->total() }}</strong> مستند(ات) منتهية الصلاحية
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
                لا توجد مستندات منتهية الصلاحية
            @endslot
            @slot('description')
                جميع المستندات قيد الصلاحية حالياً
            @endslot
        @endcomponent
    @endif

    <div class="mt-3">
        <a href="{{ route('hr.documents.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> عودة
        </a>
    </div>
</div>
@endsection
