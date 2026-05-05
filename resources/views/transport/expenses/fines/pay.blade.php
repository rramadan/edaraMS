@extends('transport.layouts.main')

@section('title', 'سداد الغرامة')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-check-circle me-2"></i>سداد الغرامة</h2>
    <a href="{{ route('transport.expenses.fines.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-right me-1"></i> العودة
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="alert alert-info">
            <h5><i class="bi bi-info-circle me-2"></i>تأكيد سداد الغرامة</h5>
            <p>هل أنت متأكد من تسجيل سداد هذه الغرامة؟</p>
        </div>

        <table class="table table-borderless">
            <tr>
                <th>رقم السيارة:</th>
                <td>{{ $fine->vehicle->plate_number ?? '-' }}</td>
            </tr>
            <tr>
                <th>السائق:</th>
                <td>{{ $fine->driver->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>نوع المخالفة:</th>
                <td>{{ $fine->fine_type }}</td>
            </tr>
            <tr>
                <th>رقم المخالفة:</th>
                <td>{{ $fine->fine_number ?? '-' }}</td>
            </tr>
            <tr>
                <th>المبلغ:</th>
                <td><strong>{{ number_format($fine->amount, 2) }}</strong></td>
            </tr>
            <tr>
                <th>تاريخ المخالفة:</th>
                <td>{{ $fine->fine_date }}</td>
            </tr>
        </table>

        <form action="{{ route('transport.expenses.fines.pay', $fine->id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success" onclick="return confirm('هل تم سداد هذه الغرامة؟')">
                <i class="bi bi-check-circle me-1"></i> تأكيد السداد
            </button>
        </form>
        <a href="{{ route('transport.expenses.fines.index') }}" class="btn btn-secondary">
            <i class="bi bi-x-circle me-1"></i> إلغاء
        </a>
    </div>
</div>
@endsection
