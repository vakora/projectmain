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
 * Sitemap Model
 *
 * Database Table: sitemaps
 * Persian Name: سایت مپ
 *
 * @property int $id
 * @property string $url
 * @property string|null $type
 * @property float $priority
 * @property string $change_frequency
 * @property \Illuminate\Support\Carbon|null $last_modified
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Computed Attributes
 * @property-read bool $isPageType
 * @property-read bool $isPostType
 * @property-read bool $isProductType
 * @property-read bool $isCategoryType
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Sitemap> byType(string $type)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Sitemap> pageType()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Sitemap> postType()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Sitemap> productType()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Sitemap> categoryType()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Sitemap> byPriority(float $priority)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Sitemap> byChangeFrequency(string $frequency)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Sitemap> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Sitemap extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'url',
        'type',
        'priority',
        'change_frequency',
        'last_modified',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'priority' => 'decimal:1',
        'last_modified' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isPageType(): bool
    {
        return $this->type === 'page';
    }

    public function isPostType(): bool
    {
        return $this->type === 'post';
    }

    public function isProductType(): bool
    {
        return $this->type === 'product';
    }

    public function isCategoryType(): bool
    {
        return $this->type === 'category';
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopePageType($query)
    {
        return $query->where('type', 'page');
    }

    public function scopePostType($query)
    {
        return $query->where('type', 'post');
    }

    public function scopeProductType($query)
    {
        return $query->where('type', 'product');
    }

    public function scopeCategoryType($query)
    {
        return $query->where('type', 'category');
    }

    public function scopeByPriority($query, float $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeByChangeFrequency($query, string $frequency)
    {
        return $query->where('change_frequency', $frequency);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('url', 'ILIKE', "%{$keyword}%")
              ->orWhere('type', 'ILIKE', "%{$keyword}%")
              ->orWhere('change_frequency', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('sitemap')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}