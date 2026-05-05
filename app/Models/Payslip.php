<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payslip extends Model
{
    use HasFactory;

    protected $fillable = [
        'salary_id',
        'employee_id',
        'month',
        'year',
        'basic_salary',
        'additions',
        'deductions',
        'commissions',
        'advances_deducted',
        'absent_days',
        'daily_salary',
        'attendance_deduction',
        'net_salary',
        'status', // draft, approved, paid
        'created_by',
        'approved_by',
        'paid_date',
        'notes'
    ];

    protected $casts = [
        'month' => 'integer',
        'year' => 'integer',
        'absent_days' => 'integer',
        'daily_salary' => 'decimal:2',
        'attendance_deduction' => 'decimal:2',
        'paid_date' => 'date',
    ];

    public function salary()
    {
        return $this->belongsTo(Salary::class);
    }

    public function employee()
    {
        return $this->belongsTo(\App\Models\Employee::class, 'employee_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function calculateNetSalary()
    {
        $total = $this->basic_salary +
                 ($this->additions ?? 0) +
                 ($this->commissions ?? 0) -
                 ($this->deductions ?? 0) -
                 ($this->advances_deducted ?? 0);
        
        return max(0, $total);
    }
}
