<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KitchenPrintLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'order_item_id',
        'print_type',
        'printed_at',
        'printer_name',
        'status',
        'error_message',
    ];

    protected $casts = [
        'printed_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(CafeOrder::class, 'order_id');
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(CafeOrderItem::class, 'order_item_id');
    }

    public static function logPrint($orderId, $orderItemId, $printType, $printerName = null, $status = 'success', $errorMessage = null)
    {
        return self::create([
            'order_id' => $orderId,
            'order_item_id' => $orderItemId,
            'print_type' => $printType,
            'printed_at' => now(),
            'printer_name' => $printerName,
            'status' => $status,
            'error_message' => $errorMessage,
        ]);
    }
}
