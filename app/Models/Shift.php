<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'user_id',
        'start_cash',
        'end_cash',
        'expected_cash',
        'difference',
        'total_sales',
        'total_expenses',
        'total_returns',
        'status',
        'start_time',
        'end_time',
        'notes',
    ];

    protected $casts = [
        'start_cash' => 'decimal:2',
        'end_cash' => 'decimal:2',
        'expected_cash' => 'decimal:2',
        'difference' => 'decimal:2',
        'total_sales' => 'decimal:2',
        'total_expenses' => 'decimal:2',
        'total_returns' => 'decimal:2',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(CafeOrder::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(ShiftExpense::class);
    }

    public function calculateTotals()
    {
        // Calculate total sales
        $this->total_sales = $this->orders()
            ->where('payment_status', 'paid')
            ->sum('total');

        // Calculate total expenses
        $this->total_expenses = $this->expenses()
            ->where('type', 'expense')
            ->sum('amount');

        // Calculate total returns
        $this->total_returns = $this->expenses()
            ->where('type', 'return')
            ->sum('amount');

        // Calculate expected cash
        $this->expected_cash = $this->start_cash + $this->total_sales - $this->total_expenses + $this->total_returns;

        // Calculate difference
        $this->difference = $this->end_cash - $this->expected_cash;

        return $this;
    }

    public function close($endCash)
    {
        $this->calculateTotals();
        $this->end_cash = $endCash;
        $this->difference = $this->end_cash - $this->expected_cash;
        $this->status = 'closed';
        $this->end_time = now();
        $this->save();

        return $this;
    }

    public static function getOpenShift($branchId, $userId)
    {
        return self::where('branch_id', $branchId)
            ->where('user_id', $userId)
            ->where('status', 'open')
            ->first();
    }
}
