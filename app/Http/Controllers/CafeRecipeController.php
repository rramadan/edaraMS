<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\ProductRecipe;
use Illuminate\Http\Request;

class CafeRecipeController extends Controller
{
    public function index()
    {
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        
        // Get all products (menu items)
        $products = Inventory::where('branch_id', $branchId)
            ->where('is_active', true)
            ->with('category')
            ->get();

        return view('cafe.recipes.index', compact('products'));
    }

    public function show($id)
    {
        $product = Inventory::with('category')->findOrFail($id);
        $recipes = ProductRecipe::where('product_id', $id)
            ->with('ingredient')
            ->get();

        // Get all available ingredients
        $branchId = session('branch_id', auth()->user()->branch_id ?? 1);
        $ingredients = Inventory::where('branch_id', $branchId)
            ->where('is_active', true)
            ->get();

        return view('cafe.recipes.show', compact('product', 'recipes', 'ingredients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:inventories,id',
            'ingredient_id' => 'required|exists:inventories,id',
            'quantity' => 'required|numeric|min:0.001',
            'unit' => 'required|string|max:50',
        ]);

        // Check if recipe already exists
        $exists = ProductRecipe::where('product_id', $request->product_id)
            ->where('ingredient_id', $request->ingredient_id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'هذا المكون موجود بالفعل في الوصفة');
        }

        $ingredient = Inventory::find($request->ingredient_id);
        
        ProductRecipe::create([
            'product_id' => $request->product_id,
            'ingredient_id' => $request->ingredient_id,
            'quantity' => $request->quantity,
            'unit' => $request->unit,
            'cost' => $ingredient->purchase_price ?? 0,
        ]);

        return redirect()->back()->with('success', 'تم إضافة المكون بنجاح');
    }

    public function update(Request $request, $id)
    {
        $recipe = ProductRecipe::findOrFail($id);

        $request->validate([
            'quantity' => 'required|numeric|min:0.001',
            'unit' => 'required|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);

        $recipe->update($request->all());

        return redirect()->back()->with('success', 'تم تحديث الوصفة بنجاح');
    }

    public function destroy($id)
    {
        $recipe = ProductRecipe::findOrFail($id);
        $recipe->delete();

        return redirect()->back()->with('success', 'تم حذف المكون من الوصفة');
    }

    public function getRecipeCost($productId)
    {
        $cost = ProductRecipe::calculateRecipeCost($productId);
        
        return response()->json([
            'product_id' => $productId,
            'cost' => $cost,
        ]);
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'recipes' => 'required|array',
            'recipes.*.product_id' => 'required|exists:inventories,id',
            'recipes.*.ingredients' => 'required|array',
        ]);

        foreach ($request->recipes as $productId => $data) {
            // Remove existing recipes
            ProductRecipe::where('product_id', $productId)->delete();
            
            // Add new recipes
            foreach ($data['ingredients'] as $ingredient) {
                $ing = Inventory::find($ingredient['ingredient_id']);
                if ($ing) {
                    ProductRecipe::create([
                        'product_id' => $productId,
                        'ingredient_id' => $ingredient['ingredient_id'],
                        'quantity' => $ingredient['quantity'],
                        'unit' => $ingredient['unit'],
                        'cost' => $ing->purchase_price ?? 0,
                        'is_active' => true,
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'تم تحديث الوصفات بنجاح');
    }
}
