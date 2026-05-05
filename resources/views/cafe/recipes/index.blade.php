@extends('layouts.app')

@section('title', 'إدارة الوصفات - الكافيه')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">إدارة الوصفات (استهلاك المواد الخام)</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        حدد مكونات كل منتج لحساب تكلفة المنتج الفعلية وحساب هامش الربح
                    </p>

                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>المنتج</th>
                                <th>التصنيف</th>
                                <th>السعر</th>
                                <th>تكلفة التصنيع</th>
                                <th>هامش الربح</th>
                                <th>نسبة الربح</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                            @php
                                $recipeCost = \App\Models\ProductRecipe::calculateRecipeCost($product->id);
                                $profit = $product->selling_price - $recipeCost;
                                $profitMargin = $product->selling_price > 0 ? ($profit / $product->selling_price) * 100 : 0;
                            @endphp
                            <tr>
                                <td>{{ $product->product_name }}</td>
                                <td>{{ $product->category->name ?? '-' }}</td>
                                <td>{{ number_format($product->selling_price, 2) }}</td>
                                <td>{{ number_format($recipeCost, 2) }}</td>
                                <td class="{{ $profit >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($profit, 2) }}
                                </td>
                                <td class="{{ $profitMargin >= 20 ? 'text-success' : ($profitMargin >= 10 ? 'text-warning' : 'text-danger') }}">
                                    {{ number_format($profitMargin, 1) }}%
                                </td>
                                <td>
                                    <a href="{{ route('cafe.recipes.show', $product->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i> تحديد المكونات
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">لا توجد منتجات</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

