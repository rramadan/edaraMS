<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeBranch extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'branch_id',
        'assigned_from',
        'assigned_to',
        'is_primary',
        'notes'
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'assigned_from' => 'date',
        'assigned_to' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function isCurrentlyActive()
    {
        return (!$this->assigned_to || $this->assigned_to->isFuture()) &&
               $this->assigned_from->isPast();
    }
}
