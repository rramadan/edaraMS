<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesReturnItem extends Model
{
    protected $fillable = [
        'return_id',
        'product_id',
        'quantity',
        'price',
        'subtotal',
        'original_quantity',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'original_quantity' => 'decimal:2',
    ];

    public function returnRecord()
    {
        return $this->belongsTo(SalesReturn::class, 'return_id');
    }

    public function product()
    {
        return $this->belongsTo(Inventory::class, 'product_id');
    }

    /**
     * Alias for product relationship (used in reports like returns report)
     */
    public function inventory()
    {
        return $this->product();
    }

    /**
     * Get the subtotal (quantity * price)
     */
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->price;
    }
}
