<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Expense;

class ExpenseCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'expense_categories';

    protected $fillable = [
        'name_ar',
        'description',
        'status',
        'target',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Expenses belonging to this category.
     */
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'expense_category_id');
    }

    /**
     * Scope for active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}

