@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    @component('hr.document.components.header')
        @slot('title')
            تفاصيل المستند
        @endslot
        @slot('subtitle')
            معلومات المستند الكاملة والإجراءات المتاحة
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-file text-primary"></i> {{ $document->file_name }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">الموظف</p>
                            <h6>
                                <span class="badge bg-primary">{{ $document->employee?->name ?? 'غير محدد' }}</span>
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">نوع المستند</p>
                            <h6>
                                <span class="badge bg-info">{{ $document->document_type }}</span>
                            </h6>
                        </div>
                    </div>

                    <hr class="my-3" />

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">تاريخ الإصدار</p>
                            <h6>
                                @if($document->issue_date)
                                    <i class="fas fa-calendar"></i> {{ $document->issue_date->format('d/m/Y') }}
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">تاريخ الانتهاء</p>
                            <h6>
                                @if($document->expiry_date)
                                    <span class="@if($document->expiry_date < now()) text-danger @elseif($document->expiry_date < now()->addDays(30)) text-warning @else text-success @endif">
                                        <i class="fas fa-calendar-times"></i> {{ $document->expiry_date->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </h6>
                        </div>
                    </div>

                    @if($document->notes)
                        <hr class="my-3" />
                        <div>
                            <p class="text-muted mb-2">ملاحظات</p>
                            <p class="bg-light p-3 rounded">{{ $document->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0">الإجراءات</h5>
                </div>
                <div class="card-body">
                    <div class="btn-group w-100" role="group">
                        <a href="{{ route('hr.documents.download', $document) }}" class="btn btn-info">
                            <i class="fas fa-download"></i> تحميل الملف
                        </a>
                        @can('hr-manage')
                            <a href="{{ route('hr.documents.edit', $document) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> تعديل
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body">
                    <h6 class="card-title mb-3">معلومات النظام</h6>
                    <dl class="row text-sm">
                        <dt class="col-sm-5">رقم المستند:</dt>
                        <dd class="col-sm-7"><code>#{{ $document->id }}</code></dd>

                        <dt class="col-sm-5">تاريخ الإنشاء:</dt>
                        <dd class="col-sm-7">{{ $document->created_at->format('d/m/Y H:i') }}</dd>

                        <dt class="col-sm-5">آخر تعديل:</dt>
                        <dd class="col-sm-7">{{ $document->updated_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('hr.documents.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> عودة
        </a>
    </div>
</div>
@endsection
