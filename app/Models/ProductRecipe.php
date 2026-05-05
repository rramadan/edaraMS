<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductRecipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'ingredient_id',
        'quantity',
        'unit',
        'cost',
        'is_active',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'cost' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'product_id');
    }

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'ingredient_id');
    }

    public function getTotalCostAttribute()
    {
        return $this->quantity * $this->cost;
    }

    public static function calculateRecipeCost($productId)
    {
        $recipes = self::where('product_id', $productId)
            ->where('is_active', true)
            ->get();

        return $recipes->sum(function ($recipe) {
            return $recipe->quantity * $recipe->cost;
        });
    }

    public static function deductIngredients($productId, $quantity)
    {
        $recipes = self::where('product_id', $productId)
            ->where('is_active', true)
            ->get();

        foreach ($recipes as $recipe) {
            $ingredient = Inventory::find($recipe->ingredient_id);
            if ($ingredient) {
                $neededAmount = $recipe->quantity * $quantity;
                $ingredient->quantity -= $neededAmount;
                $ingredient->save();
            }
        }
    }
}
