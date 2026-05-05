@extends("layouts.app")

@section("content")
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>جميع خطابات الإيداع</h2>
                <div>
                    <a href="{{ route("suppliers.letters") }}" class="btn btn-primary">إنشاء خطاب جديد</a>
                    <a href="{{ route("suppliers.index") }}" class="btn btn-secondary">رجوع</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>رقم الخطاب</th>
                                <th>النوع</th>
                                <th>المورد/البنك</th>
                                <th>المبلغ</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($letters as $letter)
                                <tr>
                                    <td>{{ $letter->id }}</td>
                                    <td>{{ $letter->letter_number }}</td>
                                    <td>
                                        @if($letter->supplier_id)
                                            <span class="badge badge-info">فردي</span>
                                        @else
                                            <span class="badge badge-warning">مجمّع</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($letter->supplier_id)
                                            {{ $letter->supplier->name }}
                                        @else
                                            {{ $letter->bank_name }} ({{ $letter->letterSuppliers->count() }} مورد)
                                        @endif
                                    </td>
                                    <td>{{ number_format($letter->total_amount, 2) }} جنية مصرى</td>
                                    <td>
                                        @if($letter->status == "draft")
                                            <span class="badge badge-secondary">مسودة</span>
                                        @elseif($letter->status == "printed")
                                            <span class="badge badge-success">مطبوع</span>
                                        @elseif($letter->status == "deposited")
                                            <span class="badge badge-primary">تم الإيداع</span>
                                        @else
                                            <span class="badge badge-info">مؤرشف</span>
                                        @endif
                                    </td>
                                    <td>{{ $letter->created_at->format("Y-m-d") }}</td>
                                    <td>
                                        <a href="{{ route("suppliers.letters.print", $letter->id) }}" class="btn btn-primary btn-sm">طباعة</a>
                                        <form action="{{ route("suppliers.letters.destroy", $letter->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذا الخطاب؟')">حذف</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">لا توجد خطابات</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    {{ $letters->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
