<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProductBatch;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'inventory_id',
        'quantity',
        'price',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'price' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function batch()
    {
        return $this->hasOne(ProductBatch::class, 'invoice_item_id');
    }
}
