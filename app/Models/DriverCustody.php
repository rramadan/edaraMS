<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverCustody extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'trip_id',
        'amount',
        'type',
        'description',
        'custody_date',
        'remaining_amount',
        'status',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'custody_date' => 'datetime',
            'amount' => 'decimal:2',
            'remaining_amount' => 'decimal:2',
        ];
    }

    // Relationships
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function settle($expenseAmount, $description = null, $userId = null)
    {
        $remaining = $this->remaining_amount - $expenseAmount;
        
        // Create a new settlement record
        $settlement = self::create([
            'driver_id' => $this->driver_id,
            'trip_id' => $this->trip_id,
            'amount' => $expenseAmount,
            'type' => 'تسوية',
            'description' => $description ?? 'تسوية عهدة',
            'custody_date' => now(),
            'remaining_amount' => max(0, $remaining),
            'status' => $remaining <= 0 ? 'مغلق' : 'مفتوح',
            'user_id' => $userId,
        ]);

        // Update current custody status
        if ($remaining <= 0) {
            $this->remaining_amount = 0;
            $this->status = 'مغلق';
            $this->save();
        }

        return $settlement;
    }
}
