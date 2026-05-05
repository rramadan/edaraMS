<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashCollection extends Model
{
    protected $fillable = [
        'customer_id',
        'supplier_id',
        'shop_id',
        'branch_id',
        'employee_id',
        'amount',
        'payer_name',
        'collection_date',
        'payment_method',
        'notes',
    ];

    protected $casts = [
        'collection_date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
