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
 * Banner Model
 *
 * Database Table: banners
 * Persian Name: بنر
 *
 * @property int $id
 * @property string $title
 * @property string|null $image_desktop
 * @property string|null $image_mobile
 * @property string|null $link_url
 * @property string|null $link_text
 * @property string|null $position
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $start_date
 * @property \Illuminate\Support\Carbon|null $end_date
 * @property bool $is_active
 * @property bool $target_blank
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Page> $pages
 * @property-read int|null $pages_count
 *
 * // Computed Attributes
 * @property-read bool $isActive
 * @property-read bool $isInactive
 * @property-read bool $isActiveNow
 * @property-read bool $hasLink
 * @property-read bool $opensInNewTab
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Banner> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Banner> inactive()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Banner> activeNow()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Banner> byPosition(string $position)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Banner> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Banner extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'image_desktop',
        'image_mobile',
        'link_url',
        'link_text',
        'position',
        'order',
        'start_date',
        'end_date',
        'is_active',
        'target_blank',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'order' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'target_blank' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function pages(): BelongsToMany
    {
        return $this->belongsToMany(Page::class, 'banner_page');
    }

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

    public function isActiveNow(): bool
    {
        $now = now();
        
        $hasStarted = $this->start_date ? $this->start_date->lessThanOrEqualTo($now) : true;
        $hasEnded = $this->end_date ? $this->end_date->lessThan($now) : false;
        
        return $this->isActive() && $hasStarted && !$hasEnded;
    }

    public function hasLink(): bool
    {
        return !empty($this->link_url);
    }

    public function opensInNewTab(): bool
    {
        return $this->target_blank;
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

    public function scopeActiveNow($query)
    {
        $now = now();
        return $query->where('is_active', true)
                     ->where(function ($q) use ($now) {
                         $q->whereNull('start_date')
                           ->orWhere('start_date', '<=', $now);
                     })
                     ->where(function ($q) use ($now) {
                         $q->whereNull('end_date')
                           ->orWhere('end_date', '>', $now);
                     });
    }

    public function scopeByPosition($query, string $position)
    {
        return $query->where('position', $position);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'ILIKE', "%{$keyword}%")
              ->orWhere('link_url', 'ILIKE', "%{$keyword}%")
              ->orWhere('link_text', 'ILIKE', "%{$keyword}%")
              ->orWhere('position', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('banner')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}