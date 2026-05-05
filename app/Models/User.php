<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Traits\HRPolicies;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HRPolicies;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'shop_id',
        'branch_id',
        'is_owner',
        'is_active',
        'settings',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'settings' => 'array',
        ];
    }
    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function shop()
    {
        return $this->hasOneThrough(Shop::class, Employee::class, 'user_id', 'id', 'id', 'shop_id');
    }

    public function branches()
    {
        return $this->hasManyThrough(Branch::class, Employee::class, 'user_id', 'shop_id', 'id', 'shop_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'employee_id');
    }

    public function salary()
    {
        return $this->hasOne(Salary::class, 'employee_id');
    }

    public function payslips()
    {
        return $this->hasMany(Payslip::class, 'employee_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'employee_id');
    }

    public function advances()
    {
        return $this->hasMany(Advance::class, 'employee_id');
    }

    public function transactions()
    {
        return $this->hasMany(EmployeeTransaction::class, 'employee_id');
    }

    public function currentBalance(): float
    {
        return (float) $this->transactions()
            ->selectRaw("SUM(CASE WHEN type = 'settlement' THEN amount WHEN type = 'payment' THEN -amount ELSE 0 END) as balance")
            ->value('balance') ?? 0;
    }

    /**
     * Get the user's is_owner status from their employee record.
     * This makes `$user->is_owner` work correctly everywhere.
     */
    protected function isOwner(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->employee?->is_owner ?? false,
        );
    }

    /**
     * Get the user's shop_id from their employee record.
     */
    protected function shopId(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->employee?->shop_id,
        );
    }
    /**
     * Check if the user has a specific permission.
     * Owners have all permissions by default.
     *
     * @param string $permission
     * @return bool
     */
    public function hasPermissionTo(string $permission): bool
    {
        // This will now use the isOwner() accessor automatically.
        if ($this->is_owner) {
            return true;
        }

        if ($this->employee && $this->employee->role) {
            // The `permissions` attribute on the Role model is already cast to an array.
            return in_array($permission, $this->employee->role->permissions);
        }

        return false;
    }
}
