<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\ProductBatch;
use Illuminate\Support\Facades\Log;

class Inventory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'shop_id',
        'branch_id',
        'product_name',
        'description',
        'category_id',
        'unit',
        'purchase_price',
        'selling_price',
        'wholesale_price',
        'quantity',
        'low_stock_alert',
        'barcode',
        'image',
        'is_shared',
        'is_active',
        'is_online',
        'has_expiry',
    ];

    protected $casts = [
        'is_shared' => 'boolean',
        'is_active' => 'boolean',
        'is_online' => 'boolean',
        'has_expiry' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getNameAttribute()
    {
        return $this->product_name;
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function salesReturnItems()
    {
        return $this->hasMany(SalesReturnItem::class, 'product_id');
    }

    public function batches()
    {
        return $this->hasMany(ProductBatch::class);
    }

    public function productUnits()
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function getAvailableBatchQuantityAttribute()
    {
        return $this->batches()
            ->where('quantity', '>', 0)
            ->where(function($query) {
                $query->whereNull('expiry_date')
                      ->orWhere('expiry_date', '>', now());
            })
            ->sum('quantity');
    }

    public function deductFromBatches(float $quantity): void
    {
        $remaining = $quantity;
        $batches = $this->batches()
            ->where('quantity', '>', 0)
            ->orderByRaw('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('expiry_date', 'asc')
            ->get();

        foreach ($batches as $batch) {
            if ($batch->expiry_date && $batch->expiry_date->lt(now())) {
                throw new \Exception("لا يمكن بيع المنتج '{$this->product_name}'؛ الدفعة '{$batch->batch_number}' منتهية الصلاحية.");
            }

            $canTake = min($remaining, $batch->quantity);
            $batch->decrement('quantity', $canTake);
            $remaining -= $canTake;

            if ($remaining <= 0) {
                break;
            }
        }

        if ($remaining > 0) {
            throw new \Exception(json_encode([
                'type' => 'insufficient_batch_quantity',
                'product' => $this->product_name,
                'available' => $this->available_batch_quantity,
                'needed' => $quantity,
                'message' => "الكمية المتاحة في الدفعات غير كافية للمنتج '{$this->product_name}'. المتاح: {$this->available_batch_quantity}, المطلوب: {$quantity}"
            ]));
        }

        // Sync inventory total quantity after successful batch deduction
        $this->decrement('quantity', $quantity);
        \Log::info("Deducted {$quantity} from batches & inventory {$this->id} ({$this->product_name})");
    }
}
