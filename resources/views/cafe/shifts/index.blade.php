@extends('layouts.app')

@section('title', 'إدارة الشيفتات - الكافيه')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="mb-0">إدارة الشيفتات</h4>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#openShiftModal">
                                <i class="fas fa-play"></i> فتح شيفت
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                    @endif

                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>التاريخ</th>
                                <th>الكاشير</th>
                                <th>وقت البدء</th>
                                <th>وقت الانتهاء</th>
                                <th>مبلغ البداية</th>
                                <th>المبيعات</th>
                                <th>المصروفات</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($shifts as $shift)
                            <tr>
                                <td>{{ $shift->id }}</td>
                                <td>{{ $shift->created_at->format('Y-m-d') }}</td>
                                <td>{{ $shift->user->name ?? 'غير معروف' }}</td>
                                <td>{{ $shift->start_time ? $shift->start_time->format('H:i') : '-' }}</td>
                                <td>{{ $shift->end_time ? $shift->end_time->format('H:i') : '-' }}</td>
                                <td>{{ number_format($shift->start_cash, 2) }}</td>
                                <td>{{ number_format($shift->total_sales ?? 0, 2) }}</td>
                                <td>{{ number_format($shift->total_expenses ?? 0, 2) }}</td>
                                <td>
                                    @if($shift->status === 'open')
                                    <span class="badge bg-success">مفتوح</span>
                                    @else
                                    <span class="badge bg-secondary">مغلق</span>
                                    @endif
                                </td>
                                <td>
                                    @if($shift->status === 'open')
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#closeShiftModal{{ $shift->id }}">
                                        <i class="fas fa-stop"></i> إغلاق
                                    </button>
                                    @endif
                                    <a href="{{ route('cafe.shifts.show', $shift->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> عرض
                                    </a>
                                </td>
                            </tr>

                            <!-- Close Shift Modal -->
                            <div class="modal fade" id="closeShiftModal{{ $shift->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('cafe.shifts.close') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="shift_id" value="{{ $shift->id }}">
                                            <div class="modal-header">
                                                <h5 class="modal-title">إغلاق الشيفت</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label>المبلغ في الخزنة</label>
                                                    <input type="number" class="form-control" name="end_cash" step="0.01" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label>ملاحظات</label>
                                                    <textarea class="form-control" name="notes" rows="3"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                                <button type="submit" class="btn btn-danger">تأكيد الإغلاق</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center">لا توجد شيفتات</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $shifts->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Open Shift Modal -->
<div class="modal fade" id="openShiftModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('cafe.shifts.open') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">فتح شيفت جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>مبلغ الخزنة المستلم</label>
                        <input type="number" class="form-control" name="start_cash" step="0.01" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn btn-primary">فتح الشيفت</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

