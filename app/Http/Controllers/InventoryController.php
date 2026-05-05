<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Shop;
use App\Models\Branch;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Unit;
use Illuminate\Support\Facades\Storage;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $shop = $user->shop;

        $categories = Category::where('shop_id', $shop->id)->orderBy('name')->get();
        $units = Unit::all();
        $query = Inventory::where('shop_id', $shop->id);

        // Filter by category
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Search by product name
        if ($request->has('product_name') && $request->product_name) {
            $query->where('product_name', 'like', '%' . $request->product_name . '%');
        }

        // Search by barcode
        if ($request->has('barcode') && $request->barcode) {
            $query->where('barcode', 'like', '%' . $request->barcode . '%');
        }

        // Search by unit
        if ($request->has('unit') && $request->unit) {
            $query->where('unit', 'like', '%' . $request->unit . '%');
        }

        // Filter by quantity
        if ($request->has('quantity') && $request->quantity) {
            $query->where('quantity', $request->quantity);
        }

        // Filter by low stock
        if ($request->has('low_stock') && $request->low_stock) {
            $query->whereRaw('quantity <= low_stock_alert');
        }

        // Filter by min price (selling_price)
        if ($request->has('min_price') && $request->min_price) {
            $query->where('selling_price', '>=', $request->min_price);
        }

        // Filter by max price (selling_price)
        if ($request->has('max_price') && $request->max_price) {
            $query->where('selling_price', '<=', $request->max_price);
        }

        $inventories = $query->paginate(10);

        // If AJAX request, return JSON response
        if ($request->ajax() || $request->wantsJson()) {
            $html = view('inventories.partials.rows', compact('inventories', 'categories', 'units'))->render();
            $pagination = $inventories->appends($request->query())->links('pagination::bootstrap-5')->render();
            
            return response()->json([
                'html' => $html,
                'pagination' => $pagination
            ]);
        }

        return view('inventories.index', compact('inventories', 'categories', 'units'));
    }

    public function create()
    {
        $user = Auth::user();
        $shop = $user->shop;
        $branches = Branch::where('shop_id', $shop->id)->get();
        $categories = Category::where('shop_id', $shop->id)->orderBy('name')->get();
        $units = Unit::all();

        return view('inventories.create', compact('branches', 'units', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id', // Changed to category_id
            'unit' => 'required|string|max:50',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'wholesale_price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'low_stock_alert' => 'required|integer|min:0',
            'barcode' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'branch_id' => 'nullable|exists:branches,id',
            'is_shared' => 'boolean',
            'is_active' => 'boolean',
            'has_expiry' => 'boolean',
            'units' => 'nullable|array',
            'units.*.unit_name' => 'required_with:units|string|max:50',
            'units.*.conversion_factor' => 'required_with:units|numeric|min:0.01',
            'units.*.selling_price' => 'nullable|numeric|min:0',
            'units.*.wholesale_price' => 'nullable|numeric|min:0',
            'units.*.barcode' => 'nullable|string|max:255',
            'units.*.is_base' => 'boolean',
            'units.*.is_active' => 'boolean',
        ]);

        $user = Auth::user();
        $shop = $user->shop;

        $data = $request->all();
        $data['shop_id'] = $shop->id;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('inventories', 'public');
        }

        $inventory = Inventory::create($data);

        // Sync product units
        $this->syncProductUnits($inventory, $request->input('units', []));

        return redirect()->route('inventories.index')->with('success', 'تم إنشاء المنتج بنجاح');
    }

    public function show(Inventory $inventory)
    {
        // Ensure the inventory belongs to the user's shop
        if ($inventory->shop_id !== Auth::user()->shop->id) {
            abort(403);
        }

        return view('inventories.show', compact('inventory'));
    }

    public function edit(Inventory $inventory)
    {
        // Ensure the inventory belongs to the user's shop
        if ($inventory->shop_id !== Auth::user()->shop->id) {
            abort(403);
        }

        $user = Auth::user();
        $shop = $user->shop;
        $branches = Branch::where('shop_id', $shop->id)->get();
        $productUnits = $inventory->productUnits()->orderBy('is_base', 'desc')->get();
        $categories = Category::where('shop_id', $shop->id)->orderBy('name')->get();
        $units = Unit::all();

        return view('inventories.edit', compact('inventory', 'branches', 'productUnits', 'units', 'categories'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        // Ensure the inventory belongs to the user's shop
        if ($inventory->shop_id !== Auth::user()->shop->id) {
            abort(403);
        }

        $request->validate([
            'product_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id', // Changed to category_id
            'unit' => 'required|string|max:50',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'wholesale_price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'low_stock_alert' => 'required|integer|min:0',
            'barcode' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'branch_id' => 'nullable|exists:branches,id',
            'is_shared' => 'boolean',
            'is_active' => 'boolean',
            'has_expiry' => 'boolean',
            'units' => 'nullable|array',
            'units.*.unit_name' => 'required_with:units|string|max:50',
            'units.*.conversion_factor' => 'required_with:units|numeric|min:0.01',
            'units.*.selling_price' => 'nullable|numeric|min:0',
            'units.*.wholesale_price' => 'nullable|numeric|min:0',
            'units.*.barcode' => 'nullable|string|max:255',
            'units.*.is_base' => 'boolean',
            'units.*.is_active' => 'boolean',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($inventory->image) {
                Storage::disk('public')->delete($inventory->image);
            }
            $data['image'] = $request->file('image')->store('inventories', 'public');
        }

        $inventory->update($data);

        // Sync product units
        $this->syncProductUnits($inventory, $request->input('units', []));

        return redirect()->route('inventories.index')->with('success', 'تم تحديث المنتج بنجاح');
    }

    public function destroy(Inventory $inventory)
    {
        // Ensure the inventory belongs to the user's shop
        if ($inventory->shop_id !== Auth::user()->shop->id) {
            abort(403);
        }

        // Delete image if exists
        if ($inventory->image) {
            Storage::disk('public')->delete($inventory->image);
        }

        $inventory->delete();

        return redirect()->route('inventories.index')->with('success', 'Product deleted successfully.');
    }

    public function quickUpdate(Request $request, Inventory $inventory)
    {
        // Ensure the inventory belongs to the user's shop
        if ($inventory->shop_id !== Auth::user()->shop->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Define allowed fields and their validation rules
        $allowedFields = ['purchase_price', 'selling_price', 'wholesale_price', 'quantity', 'low_stock_alert', 'product_name', 'unit', 'barcode', 'image', 'category_id']; // category_id already here
        
        try {
            $request->validate([
                'field' => 'required|in:' . implode(',', $allowedFields),
            ]);

            $field = $request->input('field');
            
            // Validate based on field type
            if (in_array($field, ['purchase_price', 'selling_price', 'wholesale_price', 'quantity', 'low_stock_alert'])) {
                $request->validate([
                    'value' => 'required|numeric|min:0',
                ]);
                $value = $request->input('value');
                $inventory->$field = $value;
            } elseif (in_array($field, ['product_name', 'unit', 'barcode'])) { // unit is still here as string, but category_id is handled below
                $request->validate([
                    'value' => 'required|string|max:255',
                ]);
                $value = $request->input('value');
                $inventory->$field = $value;
            } elseif ($field === 'category_id') {
                // Handle category update
                $request->validate([
                    'value' => 'nullable|integer|exists:categories,id',
                ]);
                $value = $request->input('value');
                $inventory->category_id = $value ?: null;
            } elseif ($field === 'image') {
                // Handle image upload
                $request->validate([
                    'value' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                ]);
                
                $imageFile = $request->file('value');
                
                // Delete old image if exists
                if ($inventory->image) {
                    Storage::disk('public')->delete($inventory->image);
                }
                
                // Store new image
                $imagePath = $imageFile->store('inventories', 'public');
                $inventory->image = $imagePath;
                $value = $imagePath;
            }
            
            $inventory->save();

            $response = [
                'success' => true,
                'message' => 'تم التحديث بنجاح',
                'field' => $field,
                'value' => $value
            ];

            if ($field === 'image') {
                $response['image_url'] = asset('storage/' . $value);
            }

            return response()->json($response);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync product units for an inventory item
     */
    private function syncProductUnits(Inventory $inventory, array $units): void
    {
        if (empty($units)) {
            \App\Services\ProductUnitService::ensureBaseUnit($inventory);
            return;
        }

        $existingIds = [];
        $hasBase = false;

        foreach ($units as $unitData) {
            $unitId = $unitData['id'] ?? null;
            $isBase = !empty($unitData['is_base']);
            if ($isBase) {
                $hasBase = true;
            }

            $data = [
                'inventory_id' => $inventory->id,
                'unit_name' => $unitData['unit_name'],
                'conversion_factor' => $isBase ? 1 : (float) ($unitData['conversion_factor'] ?? 1),
                'is_base' => $isBase,
                'selling_price' => !empty($unitData['selling_price']) ? (float) $unitData['selling_price'] : null,
                'wholesale_price' => !empty($unitData['wholesale_price']) ? (float) $unitData['wholesale_price'] : null,
                'barcode' => $unitData['barcode'] ?? null,
                'is_active' => !empty($unitData['is_active']),
            ];

            if ($unitId) {
                $unit = \App\Models\ProductUnit::find($unitId);
                if ($unit && $unit->inventory_id === $inventory->id) {
                    $unit->update($data);
                    $existingIds[] = $unit->id;
                }
            } else {
                $unit = \App\Models\ProductUnit::create($data);
                $existingIds[] = $unit->id;
            }
        }

        if (!$hasBase && !empty($existingIds)) {
            $firstUnit = \App\Models\ProductUnit::find($existingIds[0]);
            if ($firstUnit) {
                $firstUnit->update(['is_base' => true, 'conversion_factor' => 1]);
            }
        }

        $inventory->productUnits()->whereNotIn('id', $existingIds)->delete();

        if ($inventory->productUnits()->count() === 0) {
            \App\Services\ProductUnitService::ensureBaseUnit($inventory);
        }
    }
}
