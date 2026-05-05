@php
    // استقبال البيانات من الـ controller - تأكد من أنها موجودة
    if (!isset($categories)) {
        $categories = collect([]);
    }
    if (!isset($units)) {
        $units = collect([]);
    }
    
    $categoriesCount = $categories instanceof \Illuminate\Database\Eloquent\Collection ? $categories->count() : count($categories);
    $unitsCount = $units instanceof \Illuminate\Database\Eloquent\Collection ? $units->count() : count($units);
@endphp

@forelse($inventories as $inventory)
<tr>
        <td class="text-center">
            {{ ($inventories->currentPage() - 1) * $inventories->perPage() + $loop->iteration }}
        </td>
        <!-- Product Image -->
        <td class="product-image-cell col-image">
            <input type="file" 
                   class="d-none editable-input" 
                   id="image-{{ $inventory->id }}"
                   data-id="{{ $inventory->id }}"
                   data-url="{{ url('inventories/' . $inventory->id . '/quick-update') }}"
                   data-field="image"
                   accept="image/*">
            <label for="image-{{ $inventory->id }}" style="cursor: pointer; display: inline-block;" title="اضغط لتغيير الصورة">
                @if($inventory->image)
                    <img src="{{ asset('storage/' . $inventory->image) }}" alt="Product Image" class="product-image">
                @else
                    <span class="badge bg-secondary">صورة</span>
                @endif
            </label>
        </td>

        <!-- Product Name -->
        <td class="col-product-name">
            <input type="text" 
                   class="editable-input" 
                   data-id="{{ $inventory->id }}" 
                   data-url="{{ url('inventories/' . $inventory->id . '/quick-update') }}"
                   data-field="product_name" 
                   value="{{ $inventory->product_name }}"
                   data-original-value="{{ $inventory->product_name }}"
                   title="{{ $inventory->product_name }}">
        </td>

        <!-- Category -->
        <td class="col-category">
            <select class="editable-input" 
                    data-id="{{ $inventory->id }}" 
                    data-url="{{ url('inventories/' . $inventory->id . '/quick-update') }}"
                    data-field="category_id" 
                    data-original-value="{{ $inventory->category_id }}">
                <option value="">لا يوجد</option>
                @forelse($categories as $cat)
                    <option value="{{ $cat->id }}" @selected($inventory->category_id == $cat->id)>
                        {{ $cat->name }}
                    </option>
                @empty
                @endforelse
            </select>
        </td>

        <!-- Unit -->
        <td class="col-unit">
            <select class="editable-input" 
                    data-id="{{ $inventory->id }}" 
                    data-url="{{ url('inventories/' . $inventory->id . '/quick-update') }}"
                    data-field="unit" 
                    data-original-value="{{ $inventory->unit }}">
                <option value="">لا توجد</option>
                @forelse($units as $unit)
                    <option value="{{ $unit->name }}" @selected($inventory->unit == $unit->name)>
                        {{ $unit->name }}
                    </option>
                @empty
                @endforelse
            </select>
        </td>

        <!-- Purchase Price -->
        <td class="price-cell col-purchase">
            <input type="number" 
                   class="editable-input" 
                   data-id="{{ $inventory->id }}" 
                   data-url="{{ url('inventories/' . $inventory->id . '/quick-update') }}"
                   data-field="purchase_price" 
                   value="{{ $inventory->purchase_price }}" 
                   data-original-value="{{ $inventory->purchase_price }}"
                   step="any" 
                   min="0">
        </td>

        <!-- Selling Price -->
        <td class="price-cell high col-selling">
            <input type="number" 
                   class="editable-input" 
                   data-id="{{ $inventory->id }}" 
                   data-url="{{ url('inventories/' . $inventory->id . '/quick-update') }}"
                   data-field="selling_price" 
                   value="{{ $inventory->selling_price }}" 
                   data-original-value="{{ $inventory->selling_price }}"
                   step="any" 
                   min="0">
        </td>

        <!-- Wholesale Price -->
        <td class="price-cell col-wholesale">
            <input type="number" 
                   class="editable-input" 
                   data-id="{{ $inventory->id }}" 
                   data-url="{{ url('inventories/' . $inventory->id . '/quick-update') }}"
                   data-field="wholesale_price" 
                   value="{{ $inventory->wholesale_price ?? '' }}" 
                   data-original-value="{{ $inventory->wholesale_price ?? '' }}"
                   step="any" 
                   min="0"
                   placeholder="0.00">
        </td>

        <!-- Stock Quantity -->
        <td class="text-center col-stock">
            @php
                $quantity = $inventory->quantity ?? 0;
                $alertLevel = $inventory->low_stock_alert ?? 0;
                if ($quantity == 0) {
                    $stockClass = 'danger';
                } elseif ($quantity <= $alertLevel) {
                    $stockClass = 'warning';
                } else {
                    $stockClass = 'success';
                }
            @endphp
            <span class="stock-badge {{ $stockClass }}">
                <input type="number" 
                       class="editable-input" 
                       data-id="{{ $inventory->id }}" 
                       data-url="{{ url('inventories/' . $inventory->id . '/quick-update') }}"
                       data-field="quantity" 
                       value="{{ $quantity }}" 
                       data-original-value="{{ $quantity }}"
                       step="1" 
                       min="0"
                       style="border: none; background: transparent; color: inherit; text-align: center;">
            </span>
        </td>

        <!-- Low Stock Alert -->
        <td class="text-center col-alert">
            @php
                $alertValue = $inventory->low_stock_alert ?? 0;
                $shouldAlert = ($inventory->quantity ?? 0) <= $alertValue && $alertValue > 0;
            @endphp
            <span class="alert-badge {{ $shouldAlert ? 'alert-high' : 'alert-normal' }}">
                <input type="number" 
                       class="editable-input" 
                       data-id="{{ $inventory->id }}" 
                       data-url="{{ url('inventories/' . $inventory->id . '/quick-update') }}"
                       data-field="low_stock_alert" 
                       value="{{ $alertValue }}"
                       data-original-value="{{ $alertValue }}"
                       step="1" 
                       min="0"
                       style="border: none; background: transparent; color: inherit; text-align: center; width: 50px;">
            </span>
        </td>

        <!-- Barcode -->
        <td class="text-center col-barcode">
            <input type="text" 
                   class="editable-input" 
                   data-id="{{ $inventory->id }}" 
                   data-url="{{ url('inventories/' . $inventory->id . '/quick-update') }}"
                   data-field="barcode" 
                   value="{{ $inventory->barcode ?? '' }}"
                   data-original-value="{{ $inventory->barcode ?? '' }}"
                   style="border: none; background: transparent; color: inherit; text-align: center;">
        </td>

        <!-- Actions -->
        <td class="text-center col-actions">
            <div class="action-buttons">
                <a href="{{ route('inventories.show', $inventory) }}" class="btn btn-sm btn-info" title="عرض">
                    <i class="bi bi-eye"></i> عرض
                </a>
                <a href="{{ route('inventories.edit', $inventory) }}" class="btn btn-sm btn-warning" title="تعديل">
                    <i class="bi bi-pencil"></i> تعديل
                </a>
                <form action="{{ route('inventories.destroy', $inventory) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" title="حذف" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                        <i class="bi bi-trash"></i> حذف
                    </button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="12" class="text-center py-5 text-muted">
        <td colspan="8" class="text-center py-5 text-muted">
        <td colspan="7" class="text-center py-5 text-muted">
            <div class="d-flex flex-column align-items-center">
                <i class="bi bi-search display-4 mb-3"></i>
                <h5>لا توجد نتائج مطابقة للبحث</h5>
                <p class="small">حاول البحث بكلمات مختلفة أو قم بإزالة الفلاتر</p>
            </div>
        </td>
    </tr>
@endforelse