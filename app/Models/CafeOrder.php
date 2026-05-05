<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CafeOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'table_id',
        'order_number',
        'order_type',
        'status',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'service_charge',
        'total',
        'payment_method',
        'payment_status',
        'notes',
        'user_id',
        'shift_id',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'service_charge' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(CafeTable::class, 'table_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CafeOrderItem::class, 'cafe_order_id');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Inventory::class, 'cafe_order_items', 'cafe_order_id', 'product_id')
            ->withPivot(['quantity', 'unit_price', 'total_price', 'notes', 'status']);
    }

    public static function generateOrderNumber()
    {
        $prefix = 'ORD';
        $date = date('Ymd');
        $lastOrder = self::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        if ($lastOrder) {
            $lastNumber = (int) substr($lastOrder->order_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix . $date . $newNumber;
    }

    public function calculateTotals()
    {
        $this->subtotal = $this->items->sum('total_price');
        
        // Get cafe settings
        $settings = CafeSetting::where('branch_id', $this->branch_id)->first();
        
        // Apply tax
        $taxRate = $settings ? $settings->tax_percentage / 100 : 0.15;
        $this->tax_amount = $this->subtotal * $taxRate;
        
        // Apply service charge
        $serviceRate = $settings ? $settings->service_charge_percentage / 100 : 0;
        $this->service_charge = $this->subtotal * $serviceRate;
        
        // Apply discount
        $discountRate = $settings ? $settings->auto_discount / 100 : 0;
        $this->discount_amount = $this->subtotal * $discountRate;
        
        // Calculate total
        $this->total = $this->subtotal + $this->tax_amount + $this->service_charge - $this->discount_amount;
        
        return $this;
    }
}
