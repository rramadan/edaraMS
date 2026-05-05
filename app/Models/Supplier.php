<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'phone',
        'address',
        'email',
        'balance',
        'shop_id',
    ];

    /**
     * Get the shop that owns the supplier.
     */
    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    /**
     * Get the invoices for the supplier.
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Get the cash collections for the supplier.
     */
    public function cashCollections(): HasMany
    {
        return $this->hasMany(SupplierCashCollection::class);
    }

    /**
     * Get the bank accounts for the supplier.
     */
    public function bankAccounts(): HasMany
    {
        return $this->hasMany(SupplierBankAccount::class);
    }

    /**
     * Get the letters for the supplier.
     */
    public function letters(): HasMany
    {
        return $this->hasMany(SupplierLetter::class);
    }

    /**
     * Get total purchases from supplier (from invoices).
     */
    public function getTotalPurchasesAttribute()
    {
        return $this->invoices()->sum('total');
    }

    /**
     * Get total paid amount from supplier.
     */
    public function getTotalPaidAttribute()
    {
        return $this->invoices()->sum('paid');
    }

    /**
     * Get net balance (debt) - total purchases - total paid.
     */
    public function getNetBalanceAttribute()
    {
        return $this->total_purchases - $this->total_paid;
    }

    /**
     * Get the main bank account (first one).
     */
    public function getMainBankAccountAttribute()
    {
        return $this->bankAccounts()->first();
    }
}
