<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupplierLetter extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'supplier_id',
        'total_amount',
        'letter_number',
        'created_by',
        'notes',
        'status',
        'bank_name', // اسم البنك (في حالة الخطاب المجمّع)
    ];

    /**
     * Get the supplier that owns the letter.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the user who created the letter.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the suppliers associated with this letter (for combined letters).
     */
    public function letterSuppliers(): HasMany
    {
        return $this->hasMany(LetterSupplier::class, 'letter_id');
    }

    /**
     * Get all suppliers with their bank accounts for this letter.
     */
    public function getSuppliersWithBanksAttribute()
    {
        return $this->letterSuppliers()->with('supplier.bankAccounts')->get();
    }
}
