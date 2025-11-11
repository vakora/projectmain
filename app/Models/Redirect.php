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
 * Redirect Model
 *
 * Database Table: redirects
 * Persian Name: ریدایرکت
 *
 * @property int $id
 * @property string $old_url
 * @property string $new_url
 * @property string $redirect_code
 * @property bool $is_active
 * @property int $hit_count
 * @property \Illuminate\Support\Carbon|null $last_used_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Computed Attributes
 * @property-read bool $isActive
 * @property-read bool $isInactive
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Redirect> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Redirect> inactive()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Redirect> byRedirectCode(string $code)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Redirect> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Redirect extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'old_url',
        'new_url',
        'redirect_code',
        'is_active',
        'hit_count',
        'last_used_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'hit_count' => 'integer',
        'last_used_at' => 'datetime',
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

    public function isInactive(): bool
    {
        return !$this->is_active;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeByRedirectCode($query, string $code)
    {
        return $query->where('redirect_code', $code);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('old_url', 'ILIKE', "%{$keyword}%")
              ->orWhere('new_url', 'ILIKE', "%{$keyword}%")
              ->orWhere('redirect_code', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('redirect')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}