<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'shop_id',
        'branch_id',
        'role_id',
        'is_owner',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_owner' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function salesInvoices()
    {
        return $this->hasMany(SalesInvoice::class);
    }

    // HR Relations
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function salary()
    {
        return $this->hasOne(Salary::class);
    }

    public function payslips()
    {
        return $this->hasMany(Payslip::class);
    }

    public function latestPayslip()
    {
        return $this->hasOne(Payslip::class)->latestOfMany('paid_date');
    }

    public function advances()
    {
        return $this->hasMany(Advance::class);
    }

    public function allowances()
    {
        return $this->hasMany(Allowance::class);
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }

    public function performances()
    {
        return $this->hasMany(Performance::class);
    }

    public function documents()
    {
        return $this->hasMany(EmployeeDocument::class);
    }

    public function bonuses()
    {
        return $this->hasMany(EmployeeBonus::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function branches()
    {
        return $this->belongsToMany(Branch::class, 'employee_branches')
                    ->withPivot('assigned_from', 'assigned_to', 'is_primary')
                    ->withTimestamps();
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}
