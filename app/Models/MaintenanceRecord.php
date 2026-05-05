<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'maintenance_type',
        'description',
        'cost',
        'kilometer_reading',
        'maintenance_date',
        'next_maintenance_date',
        'next_maintenance_km',
        'garage_name',
        'notes',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'maintenance_date' => 'datetime',
            'next_maintenance_date' => 'datetime',
            'cost' => 'decimal:2',
            'kilometer_reading' => 'decimal:2',
            'next_maintenance_km' => 'integer',
        ];
    }

    // Relationships
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function isMaintenanceDue($currentKm)
    {
        return $this->next_maintenance_km && $currentKm >= $this->next_maintenance_km;
    }
}
