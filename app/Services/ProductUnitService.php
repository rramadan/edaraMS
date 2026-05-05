<?php

namespace App\Services;

use App\Models\ProductUnit;
use App\Models\Inventory;

class ProductUnitService
{
    /**
     * تحويل الكمية من وحدة فرعية إلى الوحدة الأساسية
     */
    public static function convertToBase($productUnitId, $quantity)
    {
        if (!$productUnitId) {
            return $quantity;
        }

        $unit = ProductUnit::find($productUnitId);
        if (!$unit) {
            return $quantity;
        }

        return $quantity * $unit->conversion_factor;
    }

    /**
     * تحويل الكمية من الوحدة الأساسية إلى وحدة فرعية
     */
    public static function convertFromBase($productUnitId, $baseQuantity)
    {
        if (!$productUnitId) {
            return $baseQuantity;
        }

        $unit = ProductUnit::find($productUnitId);
        if (!$unit || $unit->conversion_factor == 0) {
            return $baseQuantity;
        }

        return $baseQuantity / $unit->conversion_factor;
    }

    /**
     * التحقق من كفاية المخزون مع التحويل
     */
    public static function hasEnoughStock($productUnitId, $quantity, $inventory)
    {
        $baseQuantityNeeded = self::convertToBase($productUnitId, $quantity);
        return $inventory->quantity >= $baseQuantityNeeded;
    }

    /**
     * خصم من المخزون مع التحويل
     */
    public static function deductStock($productUnitId, $quantity, $inventory)
    {
        $baseQuantityToDeduct = self::convertToBase($productUnitId, $quantity);
        $inventory->decrement('quantity', $baseQuantityToDeduct);
    }

    /**
     * إضافة للمخزون مع التحويل
     */
    public static function addStock($productUnitId, $quantity, $inventory)
    {
        $baseQuantityToAdd = self::convertToBase($productUnitId, $quantity);
        $inventory->increment('quantity', $baseQuantityToAdd);
    }

    /**
     * الحصول على وحدات منتج مع الرصيد المتاح
     */
    public static function getUnitsWithStock($inventoryId)
    {
        $units = ProductUnit::where('inventory_id', $inventoryId)->get();
        $inventory = Inventory::find($inventoryId);
        
        foreach ($units as $unit) {
            $unit->available_quantity = self::convertFromBase($unit->id, $inventory->quantity);
        }

        return $units;
    }
}

