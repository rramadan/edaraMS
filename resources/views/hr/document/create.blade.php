@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    @component('hr.document.components.header')
        @slot('title')
            رفع مستند جديد
        @endslot
        @slot('subtitle')
            أضف مستند موظف جديد إلى النظام
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="{{ route('hr.documents.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        @php
                            $employeeOptions = [];
                            foreach($employees as $emp) {
                                $employeeOptions[$emp->id] = $emp->name;
                            }
                        @endphp

                        @component('hr.document.components.form-group', [
                            'name' => 'employee_id',
                            'label' => 'الموظف',
                            'type' => 'select',
                            'required' => true,
                            'options' => $employeeOptions
                        ]) @endcomponent

                        @php
                            $typeOptions = [];
                            foreach($documentTypes as $t) {
                                $typeOptions[$t] = $t;
                            }
                        @endphp

                        @component('hr.document.components.form-group', [
                            'name' => 'document_type',
                            'label' => 'نوع المستند',
                            'type' => 'select',
                            'required' => true,
                            'options' => $typeOptions
                        ]) @endcomponent

                        @component('hr.document.components.form-group', [
                            'name' => 'issue_date',
                            'label' => 'تاريخ الإصدار',
                            'type' => 'date'
                        ]) @endcomponent

                        @component('hr.document.components.form-group', [
                            'name' => 'expiry_date',
                            'label' => 'تاريخ الانتهاء',
                            'type' => 'date'
                        ]) @endcomponent

                        @component('hr.document.components.form-group', [
                            'name' => 'file',
                            'label' => 'ملف المستند',
                            'type' => 'file',
                            'required' => true,
                            'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png'
                        ]) @endcomponent

                        @component('hr.document.components.form-group', [
                            'name' => 'notes',
                            'label' => 'ملاحظات',
                            'type' => 'textarea',
                            'rows' => 3
                        ]) @endcomponent

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('hr.documents.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> إلغاء
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload"></i> رفع المستند
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
