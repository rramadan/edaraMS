@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    @component('hr.document.components.header')
        @slot('title')
            تعديل المستند
        @endslot
        @slot('subtitle')
            حدّث معلومات المستند أو استبدل الملف
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="{{ route('hr.documents.update', $document) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @php
                            $typeOptions = [];
                            foreach($documentTypes ?? [] as $t) {
                                $typeOptions[$t] = $t;
                            }
                        @endphp

                        @component('hr.document.components.form-group', [
                            'name' => 'document_type',
                            'label' => 'نوع المستند',
                            'type' => 'select',
                            'required' => true,
                            'value' => $document->document_type,
                            'options' => $typeOptions
                        ]) @endcomponent

                        @component('hr.document.components.form-group', [
                            'name' => 'issue_date',
                            'label' => 'تاريخ الإصدار',
                            'type' => 'date',
                            'value' => $document->issue_date?->format('Y-m-d')
                        ]) @endcomponent

                        @component('hr.document.components.form-group', [
                            'name' => 'expiry_date',
                            'label' => 'تاريخ الانتهاء',
                            'type' => 'date',
                            'value' => $document->expiry_date?->format('Y-m-d')
                        ]) @endcomponent

                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle"></i> يمكنك ترك حقل الملف فارغاً إذا كنت تريد الاحتفاظ بالملف الحالي
                        </div>

                        @component('hr.document.components.form-group', [
                            'name' => 'file',
                            'label' => 'ملف المستند (اختياري)',
                            'type' => 'file',
                            'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png'
                        ]) @endcomponent

                        @component('hr.document.components.form-group', [
                            'name' => 'notes',
                            'label' => 'ملاحظات',
                            'type' => 'textarea',
                            'rows' => 3,
                            'value' => $document->notes
                        ]) @endcomponent

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('hr.documents.show', $document) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> إلغاء
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> حفظ التغييرات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
