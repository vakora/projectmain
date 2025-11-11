<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, BelongsToMany, HasOne, MorphTo};

/**
 * SeoMeta Model
 *
 * Database Table: seo_metas
 * Persian Name: متای اس‌ای‌او
 *
 * @property int $id
 * @property string $metable_type
 * @property int $metable_id
 * @property string|null $title
 * @property string|null $description
 * @property string|null $keywords
 * @property string|null $og_title
 * @property string|null $og_description
 * @property string|null $og_image
 * @property string|null $twitter_title
 * @property string|null $twitter_description
 * @property string|null $twitter_image
 * @property array|null $schema_markup
 * @property string|null $canonical_url
 * @property bool $robots_index
 * @property bool $robots_follow
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read mixed $metable
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SeoMeta> byMetable(string $type, int $id)
 * @property-read bool $robotsIndex
 * @property-read bool $robotsFollow
 * @property-read bool $hasOpenGraph
 * @property-read bool $hasTwitterCard
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SeoMeta> indexable()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SeoMeta> followable()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SeoMeta> withOpenGraph()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SeoMeta> withTwitterCard()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SeoMeta> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class SeoMeta extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'metable_type',
        'metable_id',
        'title',
        'description',
        'keywords',
        'og_title',
        'og_description',
        'og_image',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'canonical_url',
        'robots_index',
        'robots_follow',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'metable_id' => 'integer',
        'robots_index' => 'boolean',
        'keywords' => 'array', // ✅ ADD THIS
        'robots_follow' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function metable()
    {
        return $this->morphTo();
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function robotsIndex(): bool
    {
        return $this->robots_index;
    }

    public function robotsFollow(): bool
    {
        return $this->robots_follow;
    }

    public function hasOpenGraph(): bool
    {
        return !empty($this->og_title) || !empty($this->og_description) || !empty($this->og_image);
    }

    public function hasTwitterCard(): bool
    {
        return !empty($this->twitter_title) || !empty($this->twitter_description) || !empty($this->twitter_image);
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByMetable($query, string $type, int $id)
    {
        return $query->where('metable_type', $type)->where('metable_id', $id);
    }

    public function scopeIndexable($query)
    {
        return $query->where('robots_index', true);
    }

    public function scopeFollowable($query)
    {
        return $query->where('robots_follow', true);
    }

    public function scopeWithOpenGraph($query)
    {
        return $query->where(function ($q) {
            $q->whereNotNull('og_title')
              ->orWhereNotNull('og_description')
              ->orWhereNotNull('og_image');
        });
    }

    public function scopeWithTwitterCard($query)
    {
        return $query->where(function ($q) {
            $q->whereNotNull('twitter_title')
              ->orWhereNotNull('twitter_description')
              ->orWhereNotNull('twitter_image');
        });
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'ILIKE', "%{$keyword}%")
              ->orWhere('description', 'ILIKE', "%{$keyword}%")
              ->orWhere('keywords', 'ILIKE', "%{$keyword}%")
              ->orWhere('og_title', 'ILIKE', "%{$keyword}%")
              ->orWhere('og_description', 'ILIKE', "%{$keyword}%")
              ->orWhere('twitter_title', 'ILIKE', "%{$keyword}%")
              ->orWhere('twitter_description', 'ILIKE', "%{$keyword}%")
              ->orWhere('canonical_url', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('seo_meta')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
