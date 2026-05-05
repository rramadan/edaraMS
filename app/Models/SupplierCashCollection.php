<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierCashCollection extends Model
{
    protected $fillable = [
        'supplier_id',
        'shop_id',
        'branch_id',
        'employee_id',
        'amount',
        'payer_name',
        'collection_date',
    ];

    /**
     * Get the supplier that owns the cash collection.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the branch that owns the cash collection.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get the employee that owns the cash collection.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
