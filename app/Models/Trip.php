<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'driver_id',
        'branch_id',
        'start_date',
        'end_date',
        'start_point',
        'destination',
        'distance_km',
        'payload',
        'customer_id',
        'trip_cost',
        'cost_type',
        'status',
        'notes',
        // New settlement fields
        'advance_amount',
        'returned_amount',
        'fuel_expense',
        'toll_expense',
        'fine_expense',
        'maintenance_expense',
        'settlement_result',
        'driver_debt',
        'net_driver_share',
        'settled_at',
        'settlement_status',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'settled_at' => 'datetime',
        'trip_cost' => 'decimal:2',
        'distance_km' => 'decimal:2',
        'payload' => 'decimal:2',
        'advance_amount' => 'decimal:2',
        'returned_amount' => 'decimal:2',
        'fuel_expense' => 'decimal:2',
        'toll_expense' => 'decimal:2',
        'fine_expense' => 'decimal:2',
        'maintenance_expense' => 'decimal:2',
        'settlement_result' => 'decimal:2',
        'driver_debt' => 'decimal:2',
        'net_driver_share' => 'decimal:2',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function fuelRecords()
    {
        return $this->hasMany(FuelRecord::class);
    }

    public function tollCards()
    {
        return $this->hasMany(TollCard::class);
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    public function tripExpenses()
    {
        return $this->hasMany(TripExpense::class);
    }

    public function driverCustodies()
    {
        return $this->hasMany(DriverCustody::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    // Calculate trip net profit
    public function getNetProfitAttribute()
    {
        $totalFuel = $this->fuelRecords->sum('total_fuel_cost');
        $totalTolls = $this->tollCards->sum('amount');
        $totalFines = $this->fines->sum('amount');
        $totalExpenses = $this->tripExpenses->sum('amount');
        
        return $this->trip_cost - ($totalFuel + $totalTolls + $totalFines + $totalExpenses);
    }

    // Calculate driver share based on commission rate
    // Formula: (Total Nolon - Total Fuel) × Driver Percentage
    // Handle both formats: if rate >= 1 (like 10), divide by 100; if < 1 (like 0.10), use as is
    public function getDriverShareAttribute()
    {
        if ($this->driver && $this->driver->commission_rate > 0) {
            $totalFuel = $this->fuelRecords->sum('total_fuel_cost');
            $nolonAfterFuel = $this->trip_cost - $totalFuel;
            
            $commissionRate = $this->driver->commission_rate;
            // If commission_rate is >= 1 (like 10 for 10%), divide by 100
            // If commission_rate is < 1 (like 0.10 for 10%), use as is
            $rate = $commissionRate >= 1 ? $commissionRate / 100 : $commissionRate;
            return $nolonAfterFuel * $rate;
        }
        return 0;
    }

    // ==========================================
    // NEW SETTLEMENT CALCULATION METHODS
    // ==========================================

    /**
     * Get total expenses (fuel + tolls + fines + maintenance)
     */
    public function getTotalExpensesAttribute()
    {
        return $this->fuel_expense + $this->toll_expense + $this->fine_expense + $this->maintenance_expense;
    }

    /**
     * Step 1: Calculate temporary total = Total Nolon + Advance Amount
     */
    public function getStep1TotalAttribute()
    {
        return $this->trip_cost + $this->advance_amount;
    }

    /**
     * Step 2: After receiving remaining amount from driver
     * Temporary Total - Returned Amount
     */
    public function getStep2AfterReturnAttribute()
    {
        return $this->step1_total - $this->returned_amount;
    }

    /**
     * Step 3: Final Result = After Return - All Expenses
     */
    public function getStep3FinalResultAttribute()
    {
        return $this->step2_after_return - $this->total_expenses;
    }

    /**
     * Get driver gross share (before debt deduction)
     * Formula: (Total Nolon - Total Fuel) × Driver Commission Rate
     * Handle both formats: if rate >= 1 (like 10), divide by 100; if < 1 (like 0.10), use as is
     */
    public function getDriverGrossShareAttribute()
    {
        if ($this->driver && $this->driver->commission_rate > 0) {
            $totalFuel = $this->fuelRecords->sum('total_fuel_cost');
            $nolonAfterFuel = $this->trip_cost - $totalFuel;
            
            $commissionRate = $this->driver->commission_rate;
            // If commission_rate is >= 1 (like 10 for 10%), divide by 100
            // If commission_rate is < 1 (like 0.10 for 10%), use as is
            $rate = $commissionRate >= 1 ? $commissionRate / 100 : $commissionRate;
            return $nolonAfterFuel * $rate;
        }
        return 0;
    }

    /**
     * Get net driver share after debt deduction
     */
    public function getDriverNetShareAttribute()
    {
        return $this->driver_gross_share - $this->driver_debt;
    }

    /**
     * Check if there's driver debt
     */
    public function getHasDebtAttribute()
    {
        return $this->driver_debt > 0;
    }

    /**
     * Check if settlement is balanced (result = 0)
     */
    public function getIsBalancedAttribute()
    {
        return $this->settlement_result == 0;
    }

    /**
     * Check if no debt (result < 0)
     */
    public function getIsNoDebtAttribute()
    {
        return $this->settlement_result < 0;
    }

    /**
     * Get settlement status text
     */
    public function getSettlementStatusTextAttribute()
    {
        if ($this->settlement_result > 0) {
            return 'مديونية';
        } elseif ($this->settlement_result < 0) {
            return 'لا يوجد مديونية';
        } else {
            return 'متزن';
        }
    }

    /**
     * Calculate and update settlement fields
     * Call this method when settling a trip
     */
    public function calculateSettlement()
    {
        // Step 1: Total Nolon + Advance Amount
        $step1 = $this->trip_cost + $this->advance_amount;

        // Step 2: After receiving remaining amount
        $step2 = $step1 - $this->returned_amount;

        // Step 3: After deducting all expenses
        $totalExpenses = $this->fuel_expense + $this->toll_expense + $this->fine_expense + $this->maintenance_expense;
        $step3 = $step2 - $totalExpenses;

        // Update settlement result
        $this->settlement_result = $step3;

        // If result > 0, it's driver debt
        if ($step3 > 0) {
            $this->driver_debt = $step3;
        } else {
            $this->driver_debt = 0;
        }

        // Calculate net driver share
        $driverGrossShare = $this->driver_gross_share;
        $this->net_driver_share = $driverGrossShare - $this->driver_debt;

        // If debt is greater than driver share, record the difference as future debt
        if ($this->net_driver_share < 0) {
            // The negative balance will be recorded as future debt
            $this->net_driver_share = 0;
        }

        $this->settlement_status = 'مُسوى';
        $this->settled_at = now();

        return $this;
    }
}
