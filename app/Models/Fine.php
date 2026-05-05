<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'driver_id',
        'trip_id',
        'fine_number',
        'fine_type',
        'fine_date',
        'amount',
        'is_paid',
        'image',
        'notes',
    ];

    protected $casts = [
        'fine_date' => 'datetime',
        'amount' => 'decimal:2',
        'is_paid' => 'boolean',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    /**
     * Mark the fine as paid
     */
    public function markAsPaid()
    {
        $this->update([
            'is_paid' => true,
        ]);
    }
}
