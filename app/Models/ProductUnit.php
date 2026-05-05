<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_id',
        'unit_id',
        'unit_name',
        'conversion_factor',
        'is_base',
        'selling_price',
        'wholesale_price',
        'barcode',
        'is_active',
    ];

    protected $casts = [
        'conversion_factor' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'wholesale_price' => 'decimal:2',
        'is_base' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function salesInvoiceItems(): HasMany
    {
        return $this->hasMany(SalesInvoiceItem::class);
    }

    public function invoiceItems(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    /**
     * Convert a given quantity in this unit to base unit quantity
     */
    public function toBaseQuantity(float $quantity): float
    {
        return $quantity * (float) $this->conversion_factor;
    }

    /**
     * Convert a given base quantity to this unit quantity
     */
    public function fromBaseQuantity(float $baseQuantity): float
    {
        if ((float) $this->conversion_factor == 0) {
            return 0;
        }
        return $baseQuantity / (float) $this->conversion_factor;
    }

    /**
     * Get formatted display name with conversion info
     */
    public function getDisplayNameAttribute(): string
    {
        if ($this->is_base) {
            return $this->unit_name . ' (وحدة أساسية)';
        }
        return $this->unit_name . ' (1 = ' . $this->conversion_factor . ' ' . ($this->inventory?->unit ?? 'وحدة') . ')';
    }
}
