<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalaryComponent extends Model
{
    use HasFactory;

    protected $fillable = [
        'salary_id',
        'name',
        'type', // addition, deduction
        'amount',
        'is_percentage',
        'description'
    ];

    protected $casts = [
        'is_percentage' => 'boolean',
    ];

    public function salary()
    {
        return $this->belongsTo(Salary::class);
    }
}
