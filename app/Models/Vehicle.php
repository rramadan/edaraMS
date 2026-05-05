<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'plate_number',
        'type',
        'model',
        'year',
        'chassis_number',
        'load_capacity',
        'branch_id',
        'status',
        'current_km',
        'notes',
    ];

    protected $casts = [
        'current_km' => 'integer',
        'load_capacity' => 'decimal:2',
    ];

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function fuelRecords()
    {
        return $this->hasMany(FuelRecord::class);
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    public function tollCards()
    {
        return $this->hasMany(TollCard::class);
    }

    public function maintenanceRecords()
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    // Get total trips for this vehicle
    public function getTotalTripsAttribute()
    {
        return $this->trips()->count();
    }

    // Get total earnings (nolon) for this vehicle
    public function getTotalEarningsAttribute()
    {
        return $this->trips()->sum('trip_cost');
    }

    // Get total fuel cost for this vehicle
    public function getTotalFuelCostAttribute()
    {
        return $this->fuelRecords()->sum('total_fuel_cost');
    }

    // Get total maintenance cost for this vehicle
    public function getTotalMaintenanceCostAttribute()
    {
        return $this->maintenanceRecords()->sum('cost');
    }

    // Get net profit for this vehicle
    public function getNetProfitAttribute()
    {
        return $this->total_earnings - $this->total_fuel_cost - $this->maintenanceRecords()->sum('cost');
    }
}
