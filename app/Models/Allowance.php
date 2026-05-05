<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Allowance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'item_type', // cash, device, inventory
        'description',
        'amount',
        'issued_date',
        'issued_by',
        'status', // active, returned, missing
        'return_date',
        'received_by',
        'notes'
    ];

    protected $casts = [
        'issued_date' => 'date',
        'return_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
