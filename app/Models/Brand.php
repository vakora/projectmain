<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\{HasMany, MorphOne};
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Brand Model
 *
 * Database Table: brands
 * Persian Name: برند
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string|null $logo
 * @property string|null $website
 * @property string|null $country
 * @property bool $is_active
 * @property int $order
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * // Relationships
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product> $products
 * @property-read int|null $products_count
 * @property-read \App\Models\SeoMeta|null $seoMeta
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 *
 * // Computed Attributes
 * @property-read bool $isActive
 * @property-read bool $isInactive
 * @property-read bool $hasProducts
 * @property-read bool $hasSeoMeta
 * @property-read string|null $logoUrl
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Brand> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Brand> inactive()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Brand> withProducts()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Brand> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Brand extends Model implements HasMedia
{
    use HasFactory;
    use LogsActivity;
    use SoftDeletes;
    use InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo',
        'website',
        'country',
        'is_active',
        'order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ========================================
    // SPATIE MEDIA LIBRARY CONFIGURATION
    // ========================================


    // ========================================
    // RELATIONSHIPS
    // ========================================

    /**
     * Get products belonging to this brand
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the SEO meta for this brand
     */
    public function seoMeta(): MorphOne
    {
        return $this->morphOne(SeoMeta::class, 'metable');
    }

    // ========================================
    // MEDIA HELPER METHODS
    // ========================================

    /**
     * Get logo URL
     */
    public function getLogoUrlAttribute(): ?string
    {
        $media = $this->getFirstMedia('logo');
        return $media ? $media->getUrl() : null;
    }

    /**
     * Get logo with conversion
     */
    public function getLogoUrl(string $conversion = ''): ?string
    {
        $media = $this->getFirstMedia('logo');

        if (!$media) {
            return null;
        }

        return $conversion ? $media->getUrl($conversion) : $media->getUrl();
    }

    /**
     * Get banner URL
     */
    public function getBannerUrlAttribute(): ?string
    {
        $media = $this->getFirstMedia('banner');
        return $media ? $media->getUrl() : null;
    }

    /**
     * Get banner with conversion
     */
    public function getBannerUrl(string $conversion = ''): ?string
    {
        $media = $this->getFirstMedia('banner');

        if (!$media) {
            return null;
        }

        return $conversion ? $media->getUrl($conversion) : $media->getUrl();
    }

    /**
     * Check if brand has logo
     */
    public function hasLogo(): bool
    {
        return $this->hasMedia('logo');
    }

    /**
     * Check if brand has banner
     */
    public function hasBanner(): bool
    {
        return $this->hasMedia('banner');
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

    public function hasProducts(): bool
    {
        return $this->products()->exists();
    }

    public function hasSeoMeta(): bool
    {
        return $this->seoMeta()->exists();
    }

    public function getProductsCount(): int
    {
        return $this->products()->count();
    }

    public function getActiveProductsCount(): int
    {
        return $this->products()->active()->count();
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

    public function scopeWithProducts($query)
    {
        return $query->has('products');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'ILIKE', "%{$keyword}%")
              ->orWhere('slug', 'ILIKE', "%{$keyword}%")
              ->orWhere('description', 'ILIKE', "%{$keyword}%")
              ->orWhere('country', 'ILIKE', "%{$keyword}%")
              ->orWhere('website', 'ILIKE', "%{$keyword}%");
        });
    }

    public function scopeByCountry($query, string $country)
    {
        return $query->where('country', $country);
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('brand')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
