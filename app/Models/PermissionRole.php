<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo};
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * PermissionRole Model
 *
 * Database Table: permission_role
 * Persian Name: جدول ارتباط دسترسی‌ها و نقش‌ها
 *
 * @property int $id
 * @property int $permission_id
 * @property int $role_id
 * @property \Illuminate\Support\Carbon $created_at
 *
 * @property-read \App\Models\Permission $permission
 * @property-read \App\Models\Role $role
 *
 * @method static \Illuminate\Database\Eloquent\Builder byPermission(int $permissionId)
 * @method static \Illuminate\Database\Eloquent\Builder byRole(int $roleId)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class PermissionRole extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'permission_id',
        'role_id',
        'created_at',
    ];

    protected $casts = [
        'permission_id' => 'integer',
        'role_id' => 'integer',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function permission(): BelongsTo
    {
        return $this->belongsTo(Permission::class, 'permission_id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByPermission($query, int $permissionId)
    {
        return $query->where('permission_id', $permissionId);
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
            ->useLogName('permission_role')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}