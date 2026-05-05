<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone_number',
        'license_number',
        'license_type',
        'license_expiry_date',
        'license_image',
        'salary',
        'commission_rate',
        'branch_id',
        'status',
        'address',
        'notes',
    ];

    protected $casts = [
        'license_expiry_date' => 'datetime',
        'salary' => 'decimal:2',
        'commission_rate' => 'decimal:2',
    ];

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    public function driverCustodies()
    {
        return $this->hasMany(DriverCustody::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    // Get total trips for this driver
    public function getTotalTripsAttribute()
    {
        return $this->trips()->count();
    }

    // Get total earnings (nolon) for this driver
    public function getTotalEarningsAttribute()
    {
        return $this->trips()->sum('trip_cost');
    }

    // Get total fines for this driver
    public function getTotalFinesAttribute()
    {
        return $this->fines()->sum('amount');
    }

    // Check if license is expiring soon
    public function getIsLicenseExpiringAttribute()
    {
        if (!$this->license_expiry_date) {
            return false;
        }
        return $this->license_expiry_date->diffInDays(now()) <= 30;
    }

    // Check if license is expired
    public function getIsLicenseExpiredAttribute()
    {
        if (!$this->license_expiry_date) {
            return false;
        }
        return $this->license_expiry_date->isPast();
    }
}
