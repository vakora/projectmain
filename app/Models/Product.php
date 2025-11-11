<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, BelongsToMany, HasOne, MorphOne};
use Carbon\Carbon;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Product Model
 *
 * @property int $id
 * @property int $vendor_id
 * @property int|null $brand_id
 * @property string $name
 * @property string $slug
 * @property string|null $sku
 * @property string $product_type
 * @property string|null $short_description
 * @property string|null $description
 * @property string $status
 * @property string|null $featured_image
 * @property float $price
 * @property float|null $sale_price
 * @property float|null $installment_price
 * @property float|null $compare_price
 * @property float|null $cost_price
 * @property bool $is_featured
 * @property bool $is_new
 * @property int $preparation_time
 * @property int $min_order_quantity
 * @property int|null $max_order_quantity
 * @property float|null $weight
 * @property float|null $length
 * @property float|null $width
 * @property float|null $height
 * @property string|null $ai_comment_summary
 * @property int $views_count
 * @property int $sales_count
 * @property float $rating_average
 * @property int $rating_count
 * @property int $stock_quantity
 * @property \Carbon\Carbon|null $date_on_sale_from
 * @property \Carbon\Carbon|null $date_on_sale_to
 * @property \Carbon\Carbon|null $approved_at
 * @property int|null $approved_by
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 *
 * // New Relationships
 * @property-read \App\Models\SeoMeta|null $seoMeta
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product> $upsells
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product> $crossSells
 * @property-read int|null $upsells_count
 * @property-read int|null $cross_sells_count
 *
 * // New Computed Attributes
 * @property-read float|null $activePrice
 * @property-read bool $isOnSale
 * @property-read bool $hasSeoMeta
 *
 * // New Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Product> onSale()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Product> withActiveSalePrice()
 */
class Product extends Model implements HasMedia
{
    use HasFactory, LogsActivity, SoftDeletes, InteractsWithMedia;

    protected $fillable = [
        'vendor_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'product_type',
        'short_description',
        'description',
        'status',
        'featured_image',
        'price',
        'sale_price',
        'installment_price',
        'compare_price',
        'cost_price',
        'is_featured',
        'is_new',
        'preparation_time',
        'min_order_quantity',
        'max_order_quantity',
        'weight',
        'length',
        'width',
        'height',
        'ai_comment_summary',
        'views_count',
        'sales_count',
        'rating_average',
        'rating_count',
        'stock_quantity',
        'date_on_sale_from',
        'date_on_sale_to',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'vendor_id' => 'integer',
        'brand_id' => 'integer',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'installment_price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'preparation_time' => 'integer',
        'min_order_quantity' => 'integer',
        'max_order_quantity' => 'integer',
        'low_stock_threshold' => 'integer',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'views_count' => 'integer',
        'sales_count' => 'integer',
        'rating_average' => 'decimal:2',
        'rating_count' => 'integer',
        'stock_quantity' => 'integer',
        'date_on_sale_from' => 'datetime',
        'date_on_sale_to' => 'datetime',
        'approved_at' => 'datetime',
        'approved_by' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }


    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(ProductCategory::class, 'category_product');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function attributeValues(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class);
    }

    public function labels(): BelongsToMany
    {
        return $this->belongsToMany(ProductLabel::class, 'product_label_product');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(ProductTag::class, 'product_product_tag')
            ->withTimestamps()
            ->orderBy('order');
    }

    public function discounts(): HasMany
    {
        return $this->hasMany(ProductDiscount::class);
    }

    public function priceHistories(): HasMany
    {
        return $this->hasMany(PriceHistory::class);
    }

    public function stockHistories(): HasMany
    {
        return $this->hasMany(StockHistory::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ProductQuestion::class);
    }

    public function comments(): HasMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function productWishlists(): HasMany
    {
        return $this->hasMany(ProductWishlist::class, 'product_id');
    }

    public function priceAlertSubscriptions(): HasMany
    {
        return $this->hasMany(PriceAlertSubscription::class);
    }

    // ========================================
    // NEW RELATIONSHIPS - SEO & UPSELL/CROSS-SELL
    // ========================================

    /**
     * Get the SEO meta for this product
     */
    public function seoMeta(): MorphOne
    {
        return $this->morphOne(SeoMeta::class, 'metable');
    }

    /**
     * Upsell products (محصولات پیشنهادی ارتقاء)
     * Products shown to encourage customer to buy more expensive version
     */
    public function upsells(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'product_upsells',
            'product_id',
            'upsell_product_id'
        )
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order', 'asc');
    }

    /**
     * Cross-sell products (محصولات مکمل)
     * Products shown as complementary items
     */
    public function crossSells(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'product_cross_sells',
            'product_id',
            'cross_sell_product_id'
        )
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order', 'asc');
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isActive(): bool
    {
        return $this->status === 'published';
    }

    public function isInactive(): bool
    {
        return $this->status !== 'published';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isOutOfStock(): bool
    {
        return $this->stock_quantity <= 0;
    }

    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    public function isFeatured(): bool
    {
        return $this->is_featured;
    }

    public function isNew(): bool
    {
        return $this->is_new;
    }

    /**
     * Check if product is currently on sale (within date range)
     */
    public function isOnSale(): bool
    {
        if (!$this->sale_price || $this->sale_price >= $this->price) {
            return false;
        }

        $now = Carbon::now();

        // If no date range set, always on sale
        if (!$this->date_on_sale_from && !$this->date_on_sale_to) {
            return true;
        }

        // Check if within date range
        $afterStart = !$this->date_on_sale_from || $now->gte($this->date_on_sale_from);
        $beforeEnd = !$this->date_on_sale_to || $now->lte($this->date_on_sale_to);

        return $afterStart && $beforeEnd;
    }

    /**
     * Get the active price (sale price if on sale, otherwise regular price)
     */
    public function getActivePriceAttribute(): float
    {
        return $this->isOnSale() ? $this->sale_price : $this->price;
    }

    /**
     * Calculate discount percentage
     */
    public function getDiscountPercentageAttribute(): ?float
    {
        if (!$this->isOnSale()) {
            return null;
        }

        return round((($this->price - $this->sale_price) / $this->price) * 100, 2);
    }

    public function isDiscounted(): bool
    {
        return $this->isOnSale();
    }

    public function hasVariants(): bool
    {
        return $this->product_type === 'variable' && $this->variants()->exists();
    }

    public function isSimple(): bool
    {
        return $this->product_type === 'simple';
    }

    public function isVariable(): bool
    {
        return $this->product_type === 'variable';
    }

    public function getAvailableStockAttribute(): int
    {
        return max(0, $this->stock_quantity);
    }
    // ========================================
    // MEDIA HELPER METHODS
    // ========================================


    /**
     * Check if product has featured image
     */
    public function hasFeaturedImage(): bool
    {
        return $this->hasMedia('featured_image');
    }

    /**
     * Check if product has gallery images
     */
    public function hasGalleryImages(): bool
    {
        return $this->hasMedia('gallery');
    }



    /**
     * Check if product has SEO meta
     */
    public function hasSeoMeta(): bool
    {
        return $this->seoMeta()->exists();
    }


    /**
     * Product features (Brand, Color, Size, etc.)
     */
    public function features(): BelongsToMany
    {
        return $this->belongsToMany(ProductFeature::class, 'product_product_feature')
            ->withPivot('selected_values')
            ->withTimestamps()
            ->using(ProductProductFeaturePivot::class);
    }
    /**
     * Get feature value(s) by slug
     */
    public function getFeatureValue(string $featureSlug): ?array
    {
        $feature = $this->features()->where('slug', $featureSlug)->first();

        if (!$feature) {
            return null;
        }

        return $feature->pivot->selected_values ?? [];
    }

    /**
     * Get formatted feature for display
     */
    public function getFormattedFeatures(): array
    {
        return $this->features->map(function ($feature) {
            $selectedSlugs = $feature->pivot->selected_values ?? [];

            $selectedOptions = collect($feature->options)->filter(function ($option) use ($selectedSlugs) {
                return in_array($option['slug'], $selectedSlugs);
            });

            return [
                'name' => $feature->name,
                'values' => $selectedOptions->pluck('name')->join(', '),
            ];
        })->toArray();
    }
    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock_quantity', '<=', 0);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeNew($query)
    {
        return $query->where('is_new', true);
    }

    /**
     * Scope to get products currently on sale
     */
    public function scopeOnSale($query)
    {
        $now = Carbon::now();

        return $query->whereNotNull('sale_price')
            ->whereColumn('sale_price', '<', 'price')
            ->where(function ($q) use ($now) {
                $q->where(function ($subQ) use ($now) {
                    // Both dates set
                    $subQ->whereNotNull('date_on_sale_from')
                        ->whereNotNull('date_on_sale_to')
                        ->where('date_on_sale_from', '<=', $now)
                        ->where('date_on_sale_to', '>=', $now);
                })
                    ->orWhere(function ($subQ) use ($now) {
                        // Only start date set
                        $subQ->whereNotNull('date_on_sale_from')
                            ->whereNull('date_on_sale_to')
                            ->where('date_on_sale_from', '<=', $now);
                    })
                    ->orWhere(function ($subQ) use ($now) {
                        // Only end date set
                        $subQ->whereNull('date_on_sale_from')
                            ->whereNotNull('date_on_sale_to')
                            ->where('date_on_sale_to', '>=', $now);
                    })
                    ->orWhere(function ($subQ) {
                        // No dates set (always on sale)
                        $subQ->whereNull('date_on_sale_from')
                            ->whereNull('date_on_sale_to');
                    });
            });
    }

    /**
     * Scope to include active price in query
     */
    public function scopeWithActiveSalePrice($query)
    {
        $now = Carbon::now();

        return $query->addSelect([
            '*',
            'active_price' => Product::selectRaw('
                CASE
                    WHEN sale_price IS NOT NULL
                        AND sale_price < price
                        AND (
                            (date_on_sale_from IS NULL AND date_on_sale_to IS NULL)
                            OR (date_on_sale_from <= ? AND date_on_sale_to >= ?)
                            OR (date_on_sale_from <= ? AND date_on_sale_to IS NULL)
                            OR (date_on_sale_from IS NULL AND date_on_sale_to >= ?)
                        )
                    THEN sale_price
                    ELSE price
                END
            ', [$now, $now, $now, $now])
        ]);
    }

    public function scopeDiscounted($query)
    {
        return $this->scopeOnSale($query);
    }

    public function scopeByVendor($query, int $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }

    public function scopeByBrand($query, int $brandId)
    {
        return $query->where('brand_id', $brandId);
    }

    public function scopeByCategory($query, int $categoryId)
    {
        return $query->whereHas('categories', function ($q) use ($categoryId) {
            $q->where('product_categories.id', $categoryId);
        });
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByType($query, string $productType)
    {
        return $query->where('product_type', $productType);
    }

    public function scopePriceBetween($query, float $min, float $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'ILIKE', "%{$keyword}%")
                ->orWhere('slug', 'ILIKE', "%{$keyword}%")
                ->orWhere('sku', 'ILIKE', "%{$keyword}%")
                ->orWhere('short_description', 'ILIKE', "%{$keyword}%")
                ->orWhere('description', 'ILIKE', "%{$keyword}%")
                ->orWhereHas('brand', function ($brandQuery) use ($keyword) {
                    $brandQuery->where('name', 'ILIKE', "%{$keyword}%");
                })
                ->orWhereHas('vendor', function ($vendorQuery) use ($keyword) {
                    $vendorQuery->where('shop_name', 'ILIKE', "%{$keyword}%");
                });
        });
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('product')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
