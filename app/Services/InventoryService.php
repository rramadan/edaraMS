<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventoryService
{
    public function findOrCreateProduct(
        string $productName,
        ?int $categoryId = null,
        ?float $purchasePrice = null,
        ?float $sellingPrice = null,
        ?float $wholesalePrice = null,
        ?string $unit = null,
        ?int $branchId = null
    ): Inventory {
        $user = Auth::user();
        $shop = $user->shop;

        // Search by product name
        $inventory = $this->findByName($productName, $branchId);

        if ($inventory) {
            return $inventory;
        }

        // Create new product with branch_id
        return $this->createProduct([
            'product_name' => $productName,
            'category_id' => $categoryId,
            'purchase_price' => $purchasePrice,
            'selling_price' => $sellingPrice,
            'wholesale_price' => $wholesalePrice,
            'unit' => $unit ?? 'قطعة',
            'shop_id' => $shop->id,
            'branch_id' => $branchId,
        ]);
    }

    public function createProduct(array $data): Inventory
    {
        $user = Auth::user();
        $shop = $user->shop;

        $barcode = $data['barcode'] ?? $this->generateBarcode($shop->id);

        $sellingPrice = $data['selling_price'];
        if (!$sellingPrice && $data['purchase_price']) {
            $sellingPrice = $data['purchase_price'] * 1.30;
        }

        $inventory = Inventory::create([
            'shop_id' => $data['shop_id'] ?? $shop->id,
            'branch_id' => $data['branch_id'] ?? null,
            'product_name' => $data['product_name'],
            'description' => $data['description'] ?? null,
            'category_id' => $data['category_id'] ?? $this->getDefaultCategory($shop->id),
            'unit' => $data['unit'] ?? 'قطعة',
            'purchase_price' => $data['purchase_price'] ?? 0,
            'selling_price' => $sellingPrice ?? 0,
            'wholesale_price' => $data['wholesale_price'] ?? 0,
            'quantity' => 0,
            'low_stock_alert' => $data['low_stock_alert'] ?? 10,
            'barcode' => $barcode,
            'image' => $data['image'] ?? null,
            'is_shared' => false,
            'is_active' => true,
            'is_online' => false,
            'has_expiry' => $data['has_expiry'] ?? false,
        ]);

        return $inventory;
    }

    private function getDefaultCategory(int $shopId): ?int
    {
        $category = Category::where('shop_id', $shopId)
            ->where(function($query) {
                $query->whereRaw('LOWER(name) LIKE ?', ['%عام%'])
                      ->orWhereRaw('LOWER(name) LIKE ?', ['% miscellaneous %'])
                      ->orWhereRaw('LOWER(name) LIKE ?', ['%عام%']);
            })
            ->first();

        if ($category) {
            return $category->id;
        }

        $firstCategory = Category::where('shop_id', $shopId)
            ->where('is_active', true)
            ->first();

        return $firstCategory?->id;
    }

    private function generateBarcode(int $shopId): string
    {
        do {
            $barcode = 'PRD' . $shopId . Str::random(8);
        } while (Inventory::where('barcode', $barcode)->exists());

        return $barcode;
    }

    public function searchInventories(string $query, ?int $limit = 20)
    {
        $user = Auth::user();
        $shop = $user->shop;

        return Inventory::where('shop_id', $shop->id)
            ->where('product_name', 'like', "%{$query}%")
            ->orderBy('product_name')
            ->limit($limit)
            ->get(['id', 'product_name', 'purchase_price', 'selling_price', 'wholesale_price', 'quantity', 'unit']);
    }

    public function findByName(string $productName, ?int $branchId = null): ?Inventory
    {
        $user = Auth::user();
        $shop = $user->shop;

        $query = Inventory::where('shop_id', $shop->id)
            ->whereRaw('LOWER(product_name) = ?', [strtolower($productName)]);

        if ($branchId) {
            // If branch_id is provided, check both with branch_id and without (shared products)
            $query->where(function($q) use ($branchId) {
                $q->where('branch_id', $branchId)
                  ->orWhereNull('branch_id')
                  ->orWhere('is_shared', true);
            });
        }

        return $query->first();
    }
}
