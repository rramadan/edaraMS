@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>تفاصيل المنتج</h4>
                    <a href="{{ route('inventories.index') }}" class="btn btn-secondary">العودة</a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>اسم المنتج:</strong> {{ $inventory->product_name }}</p>
                            <p><strong>الوصف:</strong> {{ $inventory->description }}</p>
                            <p><strong>التصنيف:</strong> {{ $inventory->category }}</p>
                            <p><strong>وحدة القياس:</strong> {{ $inventory->unit }}</p>
                            <p><strong>سعر الشراء:</strong> {{ $inventory->purchase_price }}</p>
                            <p><strong>سعر البيع:</strong> {{ $inventory->selling_price }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>كمية المخزون:</strong> {{ $inventory->quantity }}</p>
                            <p><strong>تنبيه نفاد الكمية:</strong> {{ $inventory->low_stock_alert }}</p>
                            <p><strong>باركود:</strong> {{ $inventory->barcode }}</p>
                            <p><strong>الفرع:</strong> {{ $inventory->branch ? $inventory->branch->name : 'غير محدد' }}</p>
                            <p><strong>مشترك بين الفروع:</strong> {{ $inventory->is_shared ? 'نعم' : 'لا' }}</p>
                            <p><strong>نشط:</strong> {{ $inventory->is_active ? 'نعم' : 'لا' }}</p>
                            @if($inventory->image)
                                <p><strong>صورة المنتج:</strong></p>
                                <img src="{{ asset('storage/' . $inventory->image) }}" width="200" alt="Product Image">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
