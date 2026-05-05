<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'trip_id',
        'fuel_quantity',
        'fuel_price_per_liter',
        'total_fuel_cost',
        'odometer_reading',
        'fuel_station',
        'fuel_date',
    ];

    protected $casts = [
        'fuel_date' => 'datetime',
        'fuel_quantity' => 'decimal:2',
        'fuel_price_per_liter' => 'decimal:2',
        'total_fuel_cost' => 'decimal:2',
        'odometer_reading' => 'integer',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
