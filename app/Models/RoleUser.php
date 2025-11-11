<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo};
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * RoleUser Model
 *
 * Database Table: role_user
 * Persian Name: جدول ارتباط کاربران و نقش‌ها
 *
 * @property int $id
 * @property int $role_id
 * @property int $user_id
 * @property \Illuminate\Support\Carbon $created_at
 *
 * @property-read \App\Models\Role $role
 * @property-read \App\Models\User $user
 *
 * @method static \Illuminate\Database\Eloquent\Builder byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder byRole(int $roleId)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class RoleUser extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'role_id',
        'user_id',
        'created_at',
    ];

    protected $casts = [
        'role_id' => 'integer',
        'user_id' => 'integer',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByRole($query, int $roleId)
    {
        return $query->where('role_id', $roleId);
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('role_user')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}