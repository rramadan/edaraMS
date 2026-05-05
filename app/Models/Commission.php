<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Commission extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'month',
        'year',
        'total_sales',
        'number_of_invoices',
        'commission_rate',
        'commission_amount',
        'calculation_type', // fixed_rate, sales_based, invoices_based
        'bonus_amount',
        'notes'
    ];

    protected $casts = [
        'month' => 'integer',
        'year' => 'integer',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function calculateCommission()
    {
        if ($this->calculation_type === 'fixed_rate') {
            return ($this->total_sales * $this->commission_rate) / 100;
        } elseif ($this->calculation_type === 'invoices_based') {
            return $this->number_of_invoices * $this->commission_rate;
        } else { // sales_based
            return ($this->total_sales * $this->commission_rate) / 100;
        }
    }
}
