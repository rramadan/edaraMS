<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Category;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryApiController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Search inventories by name (for autocomplete).
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:1',
        ]);

        $query = $request->q;
        $limit = $request->limit ?? 20;

        $inventories = $this->inventoryService->searchInventories($query, $limit);

        return response()->json([
            'success' => true,
            'data' => $inventories,
        ]);
    }

/**
     * Search for existing product OR create new one if not exists.
     */
    public function searchOrCreate(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|min:1',
            'category_id' => 'nullable|integer|exists:categories,id',
            'branch_id' => 'nullable|integer|exists:branches,id',
            'purchase_price' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'wholesale_price' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:50',
        ]);

        $user = Auth::user();
        $shop = $user->shop;

        // Get branch_id from request or use user's current branch
        $branchId = $request->branch_id;
        if (!$branchId && $user->branch_id) {
            $branchId = $user->branch_id;
        }

        // Check if product exists (by name and branch if specified)
        $inventory = $this->inventoryService->findByName($request->product_name, $branchId);

        $isNew = false;
        if (!$inventory) {
            $isNew = true;
            // Create new product with branch_id
            $inventory = $this->inventoryService->findOrCreateProduct(
                $request->product_name,
                $request->category_id,
                $request->purchase_price,
                $request->selling_price,
                $request->wholesale_price,
                $request->unit,
                $branchId
            );
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $inventory->id,
                'product_name' => $inventory->product_name,
                'purchase_price' => $inventory->purchase_price,
                'selling_price' => $inventory->selling_price,
                'wholesale_price' => $inventory->wholesale_price,
                'quantity' => $inventory->quantity,
                'unit' => $inventory->unit,
                'branch_id' => $inventory->branch_id,
                'is_new' => $isNew,
            ],
            'message' => $isNew ? 'تم إنشاء منتج جديد' : 'تم العثور على المنتج',
        ]);
    }

    /**
     * Get categories for dropdown.
     */
    public function categories()
    {
        $user = Auth::user();
        $shop = $user->shop;

        $categories = Category::where('shop_id', $shop->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }
}
