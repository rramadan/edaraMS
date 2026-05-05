<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'check_in',
        'check_out',
        'attendance_date',
        'is_late',
        'is_absent',
        'worked_hours',
        'notes'
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'attendance_date' => 'date',
        'is_late' => 'boolean',
        'is_absent' => 'boolean',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function calculateWorkedHours()
    {
        if ($this->check_in && $this->check_out) {
            $this->worked_hours = $this->check_out->diffInHours($this->check_in);
        }
        return $this;
    }

    public function isLate($expectedTime = null)
    {
        if (!$expectedTime) {
            $expectedTime = now()->setTime(8, 0, 0);
        }
        return $this->check_in > $expectedTime;
    }
}
