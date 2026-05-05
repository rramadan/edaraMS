@extends('layouts.app')

@section('title', 'تحديد مكونات: ' . $product->product_name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="mb-0">مكونات: {{ $product->product_name }}</h4>
                            <p class="mb-0 text-muted">
                                السعر: {{ number_format($product->selling_price, 2) }} ج.م |
                                التكلفة: {{ number_format(\App\Models\ProductRecipe::calculateRecipeCost($product->id), 2) }} ج.م
                            </p>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('cafe.recipes') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> العودة
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Existing Ingredients -->
                    <h5>المكونات الحالية</h5>
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>المكون</th>
                                <th>الكمية</th>
                                <th>الوحدة</th>
                                <th>التكلفة</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recipes as $recipe)
                            <tr>
                                <td>{{ $recipe->ingredient->product_name ?? 'محذوف' }}</td>
                                <td>{{ $recipe->quantity }}</td>
                                <td>{{ $recipe->unit }}</td>
                                <td>{{ number_format($recipe->cost * $recipe->quantity, 2) }}</td>
                                <td>
                                    @if($recipe->is_active)
                                    <span class="badge bg-success">نشط</span>
                                    @else
                                    <span class="badge bg-secondary">غير نشط</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('cafe.recipes.destroy', $recipe->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">لا توجد مكونات محددة</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="table-info">
                                <th colspan="3">إجمالي التكلفة</th>
                                <th colspan="3">{{ number_format(\App\Models\ProductRecipe::calculateRecipeCost($product->id), 2) }} ج.م</th>
                            </tr>
                        </tfoot>
                    </table>

                    <!-- Add New Ingredient -->
                    <h5 class="mt-4">إضافة مكون جديد</h5>
                    <form action="{{ route('cafe.recipes.store') }}" method="POST" class="row g-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="col-md-3">
                            <label class="form-label">المكون</label>
                            <select class="form-select" name="ingredient_id" required>
                                <option value="">اختر مكون</option>
                                @foreach($ingredients as $ingredient)
                                <option value="{{ $ingredient->id }}">{{ $ingredient->product_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">الكمية</label>
                            <input type="number" class="form-control" name="quantity" step="0.001" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">الوحدة</label>
                            <select class="form-select" name="unit">
                                <option value="جرام">جرام</option>
                                <option value="مللي">مللي</option>
                                <option value="قطعة">قطعة</option>
                                <option value="ملعة">ملعة</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">إضافة</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

