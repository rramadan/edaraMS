<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Advance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'amount',
        'reason',
        'request_date',
        'approved_date',
        'status', // pending, approved, rejected, paid
        'approved_by',
        'installments',
        'started_deducting_from',
        'notes'
    ];

    protected $casts = [
        'request_date' => 'date',
        'approved_date' => 'date',
        'started_deducting_from' => 'date',
        'installments' => 'integer',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function remainingAmount()
    {
        return $this->amount - ($this->deductedAmount ?? 0);
    }
}
