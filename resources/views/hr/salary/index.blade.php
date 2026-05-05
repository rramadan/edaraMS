@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>قائمة الرواتب</h3>
        @can('hr-manage')
            <a href="{{ route('hr.salaries.create') }}" class="btn btn-primary">إنشاء راتب</a>
        @endcan
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>الموظف</th>
                <th>الراتب الأساسي</th>
                <th>نسبة العمولة</th>
                <th>نوع العمولة</th>
                <th>فعال من</th>
                <th>الحالة</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($salaries as $salary)
            <tr>
                <td>{{ $salary->id }}</td>
                <td>{{ $salary->employee?->name ?? '—' }}</td>
                <td>{{ number_format($salary->base_salary, 2) }}</td>
                <td>{{ $salary->commission_rate }}%</td>
                <td>{{ $salary->commission_type }}</td>
                <td>{{ optional($salary->effective_date)->format('Y-m-d') }}</td>
                <td>{{ $salary->is_active ? 'نشط' : 'غير نشط' }}</td>
                <td>
                    <a href="{{ route('hr.salaries.show', $salary) }}" class="btn btn-sm btn-info">عرض</a>
                    @can('hr-manage')
                        <a href="{{ route('hr.salaries.edit', $salary) }}" class="btn btn-sm btn-warning">تعديل</a>
                        <form action="{{ route('hr.salaries.destroy', $salary) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                        </form>
                    @endcan
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $salaries->links() }}
</div>
@endsection
