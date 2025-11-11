<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, BelongsToMany, HasOne};

/**
 * UserGroup Model
 *
 * Database Table: user_groups
 * Persian Name: گروه کاربری
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $type
 * @property bool $installment_enabled
 * @property float|null $credit_limit
 * @property float|null $discount_percentage
 * @property array|null $settings
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 *
 * // Computed Attributes
 * @property-read bool $installmentEnabled
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\UserGroup> installmentEnabled()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\UserGroup> byType(string $type)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\UserGroup> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class UserGroup extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'type',
        'installment_enabled',
        'credit_limit',
        'discount_percentage',
        'settings',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'installment_enabled' => 'boolean',
        'credit_limit' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'settings' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_group_user');
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function installmentEnabled(): bool
    {
        return $this->installment_enabled;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeInstallmentEnabled($query)
    {
        return $query->where('installment_enabled', true);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'ILIKE', "%{$keyword}%")
              ->orWhere('description', 'ILIKE', "%{$keyword}%")
              ->orWhere('type', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('user_group')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}