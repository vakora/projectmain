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
 * SystemAlert Model
 *
 * Database Table: system_alerts
 * Persian Name: هشدار سیستم
 *
 * @property int $id
 * @property string $type
 * @property string $title
 * @property string $message
 * @property array|null $context
 * @property bool $is_resolved
 * @property \Illuminate\Support\Carbon|null $resolved_at
 * @property int|null $resolved_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\User|null $resolvedBy
 *
 * // Computed Attributes
 * @property-read bool $isResolved
 * @property-read bool $isUnresolved
 * @property-read bool $isInfoType
 * @property-read bool $isWarningType
 * @property-read bool $isErrorType
 * @property-read bool $isCriticalType
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SystemAlert> byType(string $type)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SystemAlert> info()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SystemAlert> warning()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SystemAlert> error()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SystemAlert> critical()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SystemAlert> resolved()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SystemAlert> unresolved()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SystemAlert> byResolver(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SystemAlert> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class SystemAlert extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'type',
        'title',
        'message',
        'context',
        'is_resolved',
        'resolved_at',
        'resolved_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'context' => 'array',
        'is_resolved' => 'boolean',
        'resolved_at' => 'datetime',
        'resolved_by' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isResolved(): bool
    {
        return $this->is_resolved;
    }

    public function isUnresolved(): bool
    {
        return !$this->is_resolved;
    }

    public function isInfoType(): bool
    {
        return $this->type === 'info';
    }

    public function isWarningType(): bool
    {
        return $this->type === 'warning';
    }

    public function isErrorType(): bool
    {
        return $this->type === 'error';
    }

    public function isCriticalType(): bool
    {
        return $this->type === 'critical';
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeInfo($query)
    {
        return $query->where('type', 'info');
    }

    public function scopeWarning($query)
    {
        return $query->where('type', 'warning');
    }

    public function scopeError($query)
    {
        return $query->where('type', 'error');
    }

    public function scopeCritical($query)
    {
        return $query->where('type', 'critical');
    }

    public function scopeResolved($query)
    {
        return $query->where('is_resolved', true);
    }

    public function scopeUnresolved($query)
    {
        return $query->where('is_resolved', false);
    }

    public function scopeByResolver($query, int $userId)
    {
        return $query->where('resolved_by', $userId);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('type', 'ILIKE', "%{$keyword}%")
              ->orWhere('title', 'ILIKE', "%{$keyword}%")
              ->orWhere('message', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('resolvedBy', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%");
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('system_alert')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}