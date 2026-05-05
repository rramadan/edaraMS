<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CafeTable extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'table_number',
        'chairs',
        'status',
        'features',
        'is_active',
    ];

    protected $casts = [
        'chairs' => 'integer',
        'is_active' => 'boolean',
        'features' => 'array',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(CafeOrder::class, 'table_id');
    }

    public function currentOrder(): HasOne
    {
        return $this->hasOne(CafeOrder::class, 'table_id')->whereIn('status', ['pending', 'preparing', 'ready', 'served']);
    }
}
