<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'shop_id',
        'customer_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_address',
        'total',
        'payment_method',
        'status',
        'notes',
        'delivered_at',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
