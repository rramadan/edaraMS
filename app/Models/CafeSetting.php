<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CafeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'tax_percentage',
        'service_charge_percentage',
        'auto_discount',
        'kitchen_printer',
        'bar_printer',
        'happy_hour_start',
        'happy_hour_end',
        'happy_hour_discount',
        'is_active',
        'order_start_number',
        'auto_print_kitchen',
        'auto_print_bar',
    ];

    protected $casts = [
        'tax_percentage' => 'decimal:2',
        'service_charge_percentage' => 'decimal:2',
        'auto_discount' => 'decimal:2',
        'happy_hour_discount' => 'decimal:2',
        'is_active' => 'boolean',
        'auto_print_kitchen' => 'boolean',
        'auto_print_bar' => 'boolean',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public static function getSettings($branchId)
    {
        return self::firstOrCreate(
            ['branch_id' => $branchId],
            [
                'tax_percentage' => 15,
                'service_charge_percentage' => 0,
                'auto_discount' => 0,
                'happy_hour_discount' => 0,
                'is_active' => true,
                'order_start_number' => 1,
                'auto_print_kitchen' => false,
                'auto_print_bar' => false,
            ]
        );
    }

    public function isHappyHour()
    {
        if (!$this->happy_hour_start || !$this->happy_hour_end) {
            return false;
        }

        $now = now()->format('H:i:s');
        $start = $this->happy_hour_start;
        $end = $this->happy_hour_end;

        return $now >= $start && $now <= $end;
    }

    public function getDiscountPercentage()
    {
        if ($this->isHappyHour()) {
            return $this->happy_hour_discount;
        }
        return $this->auto_discount;
    }
}
