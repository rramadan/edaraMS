<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\ProductUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductUnitController extends Controller
{
    public function manage($inventoryId)
    {
        $inventory = Inventory::findOrFail($inventoryId);
        $this->authorizeInventory($inventory);

        $units = ProductUnit::where('inventory_id', $inventoryId)->get();
        
        return view('inventories.units', compact('inventory', 'units'));
    }

    public function store(Request $request, $inventoryId)
    {
        $inventory = Inventory::findOrFail($inventoryId);
        $this->authorizeInventory($inventory);

        $request->validate([
            'unit_name' => 'required|string|max:50',
            'conversion_factor' => 'required|numeric|min:0.01',
            'price' => 'nullable|numeric|min:0',
            'is_base' => 'boolean',
        ]);

        // منع وجود أكثر من وحدة أساسية
        if ($request->is_base) {
            ProductUnit::where('inventory_id', $inventoryId)
                ->where('is_base', true)
                ->update(['is_base' => false]);
        }

        ProductUnit::create([
            'inventory_id' => $inventoryId,
            'unit_name' => $request->unit_name,
            'conversion_factor' => $request->conversion_factor,
            'price' => $request->price,
            'is_base' => $request->is_base,
        ]);

        return redirect()->back()->with('success', 'تم إضافة الوحدة بنجاح');
    }

    public function update(Request $request, $id)
    {
        $unit = ProductUnit::findOrFail($id);
        $this->authorizeInventory($unit->inventory);

        $request->validate([
            'unit_name' => 'required|string|max:50',
            'conversion_factor' => 'required|numeric|min:0.01',
            'price' => 'nullable|numeric|min:0',
            'is_base' => 'boolean',
        ]);

        if ($request->is_base) {
            ProductUnit::where('inventory_id', $unit->inventory_id)
                ->where('id', '!=', $id)
                ->where('is_base', true)
                ->update(['is_base' => false]);
        }

        $unit->update($request->only(['unit_name', 'conversion_factor', 'price', 'is_base']));

        return redirect()->back()->with('success', 'تم تحديث الوحدة بنجاح');
    }

    public function destroy($id)
    {
        $unit = ProductUnit::findOrFail($id);
        $this->authorizeInventory($unit->inventory);

        $unit->delete();

        return redirect()->back()->with('success', 'تم حذف الوحدة بنجاح');
    }

    private function authorizeInventory($inventory)
    {
        $user = Auth::user();
        if ($inventory->shop_id !== $user->shop_id) {
            abort(403, 'غير مصرح لك بالوصول لهذا المنتج');
        }
    }
}

