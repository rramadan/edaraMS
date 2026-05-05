<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class ProductBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_id',
        'invoice_item_id',
        'quantity',
        'purchase_price',
        'production_date',
        'expiry_date',
        'batch_number',
    ];

    protected $casts = [
        'quantity' => 'decimal:4',
        'purchase_price' => 'decimal:2',
        'production_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function invoiceItem(): BelongsTo
    {
        return $this->belongsTo(InvoiceItem::class);
    }

    public function getDaysRemainingAttribute()
    {
        if (!$this->expiry_date) {
            return null;
        }

        return Carbon::today()->diffInDays($this->expiry_date, false);
    }

    public function getStatusAttribute()
    {
        if (!$this->expiry_date) {
            return 'good';
        }

        $days = $this->days_remaining;

        if ($days < 0) {
            return 'expired';
        }

        $alertDays = config('expiry.alert_days', 30);

        return ($days <= $alertDays) ? 'near_expiry' : 'good';
    }
}
