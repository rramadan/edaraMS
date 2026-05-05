<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesInvoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'shop_id',
        'branch_id',
        'employee_id',
        'customer_id',
        'discount',
        'tax',
        'total',
        'payment_method',
        'payment_amount',
        'prior_debt',
        'prior_debt_payment',
        'remaining_balance',
        'status',
    ];

protected $casts = [
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'payment_amount' => 'decimal:2',
        'prior_debt' => 'decimal:2',
        'prior_debt_payment' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['status_label', 'status_color'];

    public function getStatusLabelAttribute()
    {
        return $this->remaining_balance <= 0 ? 'مسددة' : 'غير مسددة';
    }

    public function getStatusColorAttribute()
    {
        return $this->remaining_balance <= 0 ? 'success' : 'danger';
    }

    public function items()
    {
        return $this->hasMany(SalesInvoiceItem::class);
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

    public function returns()
    {
        return $this->hasMany(SalesReturn::class, 'original_invoice_id');
    }
}
