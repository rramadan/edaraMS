<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Performance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'month',
        'year',
        'total_sales',
        'number_of_invoices',
        'returns_percentage',
        'attendance_score',
        'manager_rating',
        'overall_score',
        'feedback',
        'reviewed_by',
        'review_date'
    ];

    protected $casts = [
        'month' => 'integer',
        'year' => 'integer',
        'review_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function calculateOverallScore()
    {
        // New relative/percentage-based scoring (returns overall score as 0-100)
        // Weights (sum to 1): sales 30%, invoices 20%, returns 30%, attendance 10%, manager 10%
        $salesTarget = 100000; // sales amount that yields full score
        $invoiceTarget = 100;  // invoice count that yields full score

        $salesNorm = $salesTarget > 0 ? min($this->total_sales / $salesTarget, 1) : 0;
        $invoiceNorm = $invoiceTarget > 0 ? min(($this->number_of_invoices ?? 0) / $invoiceTarget, 1) : 0;

        // returns: lower is better. 0% -> 1, 100% -> 0
        $returnsPerc = $this->returns_percentage ?? 0;
        $returnsNorm = 1 - min(max($returnsPerc, 0), 100) / 100;

        $attendanceNorm = ($this->attendance_score ?? 0) / 5; // attendance out of 5
        $managerNorm = ($this->manager_rating ?? 0) / 5; // manager rating out of 5

        $overall = (
            ($salesNorm * 0.30) +
            ($invoiceNorm * 0.20) +
            ($returnsNorm * 0.30) +
            ($attendanceNorm * 0.10) +
            ($managerNorm * 0.10)
        ) * 100;

        return round($overall, 2);
    }
}
