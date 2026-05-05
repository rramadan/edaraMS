<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'action',
        'module',
        'old_values',
        'new_values',
        'performed_by',
        'ip_address',
        'created_at'
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function performer()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public static function log($employeeId, $action, $module, $newValues = [], $oldValues = [], $performedBy = null)
    {
        return self::create([
            'employee_id' => $employeeId,
            'action' => $action,
            'module' => $module,
            'new_values' => $newValues,
            'old_values' => $oldValues,
            'performed_by' => $performedBy ?? auth()->id(),
            'ip_address' => request()->ip(),
        ]);
    }
}
