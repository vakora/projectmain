<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo};
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * UserGroupUser Model
 *
 * Database Table: user_group_user
 * Persian Name: جدول ارتباط کاربران و گروه‌های کاربری
 *
 * @property int $id
 * @property int $user_id
 * @property int $user_group_id
 * @property \Illuminate\Support\Carbon $created_at
 *
 * @property-read \App\Models\User $user
 * @property-read \App\Models\UserGroup $userGroup
 *
 * @method static \Illuminate\Database\Eloquent\Builder byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder byUserGroup(int $userGroupId)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class UserGroupUser extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'user_id',
        'user_group_id',
        'created_at',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'user_group_id' => 'integer',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function userGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class, 'user_group_id');
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByUserGroup($query, int $userGroupId)
    {
        return $query->where('user_group_id', $userGroupId);
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('user_group_user')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}