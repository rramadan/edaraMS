@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">التحصيلات النقدية للمورد: {{ $supplier->name }}</h3>
                    <div class="float-right">
                        <a href="{{ route('suppliers.show', $supplier) }}" class="btn btn-secondary">العودة</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>رقم التحصيل</th>
                                    <th>المبلغ</th>
                                    <th>اسم الدافع</th>
                                    <th>تاريخ التحصيل</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cashCollections as $collection)
                                    <tr>
                                        <td>{{ $collection->id }}</td>
                                        <td>{{ number_format($collection->amount, 2) }}</td>
                                        <td>{{ $collection->payer_name }}</td>
                                        <td>{{ $collection->collection_date }}</td>
                                        <td>
                                            <a href="{{ route('suppliers.print-cash-collection', $collection) }}" class="btn btn-sm btn-info" target="_blank">طباعة</a>
                                            <form action="{{ route('suppliers.delete-cash-collection', $collection) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا التحصيل؟')">حذف</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">لا توجد تحصيلات نقدية</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $cashCollections->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
