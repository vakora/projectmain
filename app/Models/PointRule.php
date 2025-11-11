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
 * PointRule Model
 *
 * Database Table: point_rules
 * Persian Name: قاعده امتیاز
 *
 * @property int $id
 * @property string $name
 * @property string $event_type
 * @property int|null $points_per_action
 * @property int|null $points_per_currency
 * @property int|null $max_points_per_transaction
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $valid_from
 * @property \Illuminate\Support\Carbon|null $valid_until
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Computed Attributes
 * @property-read bool $isActive
 * @property-read bool $isValidNow
 * @property-read bool $isExpired
 * @property-read bool $isValidInFuture
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PointRule> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PointRule> byEventType(string $eventType)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PointRule> validNow()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PointRule> expired()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PointRule> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class PointRule extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'event_type',
        'points_per_action',
        'points_per_currency',
        'max_points_per_transaction',
        'is_active',
        'valid_from',
        'valid_until',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'points_per_action' => 'integer',
        'points_per_currency' => 'integer',
        'max_points_per_transaction' => 'integer',
        'is_active' => 'boolean',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function isValidNow(): bool
    {
        $now = now();
        
        $hasStarted = $this->valid_from ? $this->valid_from->lessThanOrEqualTo($now) : true;
        $hasEnded = $this->valid_until ? $this->valid_until->lessThan($now) : false;
        
        return $this->isActive() && $hasStarted && !$hasEnded;
    }

    public function isExpired(): bool
    {
        return $this->valid_until && $this->valid_until->isPast();
    }

    public function isValidInFuture(): bool
    {
        return $this->valid_from && $this->valid_from->isFuture();
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByEventType($query, string $eventType)
    {
        return $query->where('event_type', $eventType);
    }

    public function scopeValidNow($query)
    {
        $now = now();
        return $query->where('is_active', true)
                     ->where(function ($q) use ($now) {
                         $q->whereNull('valid_from')
                           ->orWhere('valid_from', '<=', $now);
                     })
                     ->where(function ($q) use ($now) {
                         $q->whereNull('valid_until')
                           ->orWhere('valid_until', '>', $now);
                     });
    }

    public function scopeExpired($query)
    {
        return $query->whereNotNull('valid_until')
                     ->where('valid_until', '<', now());
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'ILIKE', "%{$keyword}%")
              ->orWhere('event_type', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('point_rule')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}