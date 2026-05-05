<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeBonus extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'bonus_type', // sales_milestone, performance, attendance, special
        'amount',
        'reason',
        'month',
        'year',
        'status', // pending, approved, paid
        'approved_by',
        'approved_date',
        'notes'
    ];

    protected $casts = [
        'month' => 'integer',
        'year' => 'integer',
        'approved_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
