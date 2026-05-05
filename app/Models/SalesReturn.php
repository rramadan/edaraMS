<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesReturn extends Model
{
    protected $fillable = [
        'return_number',
        'original_invoice_id',
        'shop_id',
        'branch_id',
        'employee_id',
        'customer_id',
        'total_return_amount',
        'reason',
        'return_type',
        'refund_method',
        'status',
        'created_by',
    ];

    protected $casts = [
        'total_return_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    public function items()
    {
        return $this->hasMany(SalesReturnItem::class, 'return_id');
    }

    public function originalInvoice()
    {
        return $this->belongsTo(SalesInvoice::class, 'original_invoice_id');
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

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Check if this is a full return
     */
    public function isFullReturn()
    {
        return $this->return_type === 'full';
    }

    /**
     * Check if this is a partial return
     */
    public function isPartialReturn()
    {
        return $this->return_type === 'partial';
    }

    /**
     * Get the total amount returned
     */
    public function getTotalAmountAttribute()
    {
        return $this->total_return_amount;
    }
}
