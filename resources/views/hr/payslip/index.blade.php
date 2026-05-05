@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>كروت الرواتب</h3>
        @can('hr-manage')
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#generatePayslipModal">
                توليد كارت راتب
            </button>
        @endcan
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>الموظف</th>
                <th>الشهر</th>
                <th>السنة</th>
                <th>صافي</th>
                <th>الحالة</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payslips as $payslip)
            <tr>
                <td>{{ $payslip->id }}</td>
                <td>{{ $payslip->employee?->name ?? '—' }}</td>
                <td>{{ $payslip->month }}</td>
                <td>{{ $payslip->year }}</td>
                <td>{{ number_format($payslip->net_salary, 2) }}</td>
                <td>{{ $payslip->status }}</td>
                <td>
                    <a href="{{ route('hr.payslips.show', $payslip) }}" class="btn btn-sm btn-info">عرض</a>
                    @can('hr-manage')
                        <a href="{{ route('hr.payslips.edit', $payslip) }}" class="btn btn-sm btn-warning">تعديل</a>
                    @endcan
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $payslips->links() }}
</div>

<!-- Generate Payslip Modal -->
<div class="modal fade" id="generatePayslipModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">توليد كرت راتب</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('hr.salaries.generate-payslips') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="employee_id" class="form-label">الموظف <span class="text-danger">*</span></label>
                        <select class="form-select @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id" required>
                            <option value="">-- اختر الموظف --</option>
                            @foreach(\App\Models\User::has('employee')->with('employee')->get() as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="month" class="form-label">الشهر <span class="text-danger">*</span></label>
                            <select class="form-select @error('month') is-invalid @enderror" id="month" name="month" required>
                                <option value="">-- اختر الشهر --</option>
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" @if(date('m') == $i) selected @endif>
                                        {{ \Carbon\Carbon::createFromFormat('m', $i)->locale('ar')->monthName }}
                                    </option>
                                @endfor
                            </select>
                            @error('month')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="year" class="form-label">السنة <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                   id="year" name="year" value="{{ date('Y') }}" min="2020" required>
                            @error('year')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">إنشاء كرت الراتب</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
