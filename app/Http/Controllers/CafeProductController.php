<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Category;
use App\Models\CafeSetting;
use Illuminate\Http\Request;

class CafeProductController extends Controller
{
    public function index()
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        
        // Get cafe products (items with selling_price)
        $products = Inventory::where('branch_id', $branchId)
            ->where('is_active', true)
            ->whereNotNull('selling_price')
            ->with('category')
            ->latest()
            ->paginate(20);

        // Get categories for filtering
        $categories = Category::where('is_active', true)->get();

        return view('cafe.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('cafe.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'barcode' => 'nullable|string|max:100',
        ]);

        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);

        Inventory::create([
            'branch_id' => $branchId,
            'product_name' => $request->product_name,
            'category_id' => $request->category_id,
            'purchase_price' => $request->purchase_price,
            'selling_price' => $request->selling_price,
            'quantity' => $request->quantity,
            'unit' => $request->unit,
            'barcode' => $request->barcode,
            'is_active' => true,
            'is_online' => false, // Cafe products are not for online store by default
        ]);

        return redirect()->route('cafe.products.index')->with('success', 'تم إضافة المنتج بنجاح');
    }

    public function edit($id)
    {
        $product = Inventory::findOrFail($id);
        $categories = Category::where('is_active', true)->get();
        
        return view('cafe.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Inventory::findOrFail($id);

        $request->validate([
            'product_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'barcode' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        $product->update([
            'product_name' => $request->product_name,
            'category_id' => $request->category_id,
            'purchase_price' => $request->purchase_price,
            'selling_price' => $request->selling_price,
            'quantity' => $request->quantity,
            'unit' => $request->unit,
            'barcode' => $request->barcode,
            'is_active' => $request->is_active ?? true,
        ]);

        return redirect()->route('cafe.products.index')->with('success', 'تم تحديث المنتج بنجاح');
    }

    public function destroy($id)
    {
        $product = Inventory::findOrFail($id);
        $product->delete();

        return redirect()->route('cafe.products.index')->with('success', 'تم حذف المنتج بنجاح');
    }

    public function quickAdd(Request $request)
    {
        // Quick add from POS
        $request->validate([
            'product_name' => 'required|string|max:255',
            'selling_price' => 'required|numeric|min:0',
        ]);

        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        
        // Get or create "غير مصنف" category
        $category = Category::firstOrCreate(
            ['name' => 'مشروبات الكافيه'],
            ['is_active' => true]
        );

        $product = Inventory::create([
            'branch_id' => $branchId,
            'product_name' => $request->product_name,
            'category_id' => $category->id,
            'selling_price' => $request->selling_price,
            'quantity' => 999999, // Unlimited for POS
            'unit' => 'قطعة',
            'is_active' => true,
            'is_online' => false,
        ]);

        return response()->json(['success' => true, 'product' => $product]);
    }
}
