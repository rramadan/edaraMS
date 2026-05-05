<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'shop_id',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'shop_id' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get the shop that owns the category.
     */
    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    /**
     * Get the inventories for this category.
     */
    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    /**
     * Get the count of products in this category
     */
    public function getProductsCountAttribute()
    {
        return $this->inventories()
            ->where('is_active', true)
            ->where('is_online', true)
            ->count();
    }

    /**
     * Get available products count
     */
    public function getAvailableProductsCountAttribute()
    {
        return $this->inventories()
            ->where('is_active', true)
            ->where('is_online', true)
            ->where('quantity', '>', 0)
            ->count();
    }
}
