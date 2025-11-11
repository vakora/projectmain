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
 * TorobPriceSync Model
 *
 * Database Table: torob_price_syncs
 * Persian Name: همگام‌سازی قیمت ترب
 *
 * @property int $id
 * @property int $product_id
 * @property float|null $torob_price
 * @property float $our_price
 * @property float $price_difference
 * @property int $competitor_count
 * @property \Illuminate\Support\Carbon|null $last_synced_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Product $product
 *
 * // Computed Attributes
 * @property-read bool $hasPriceDifference
 * @property-read bool $isOurPriceLower
 * @property-read bool $isOurPriceHigher
 * @property-read float $priceDifferencePercentage
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TorobPriceSync> byProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TorobPriceSync> hasPriceDifference()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TorobPriceSync> ourPriceLower()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TorobPriceSync> ourPriceHigher()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TorobPriceSync> byCompetitorCount(int $count)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TorobPriceSync> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TorobPriceSync extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'torob_price',
        'our_price',
        'price_difference',
        'competitor_count',
        'last_synced_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'product_id' => 'integer',
        'torob_price' => 'decimal:2',
        'our_price' => 'decimal:2',
        'price_difference' => 'decimal:2',
        'competitor_count' => 'integer',
        'last_synced_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function hasPriceDifference(): bool
    {
        return $this->price_difference != 0;
    }

    public function isOurPriceLower(): bool
    {
        return $this->price_difference < 0;
    }

    public function isOurPriceHigher(): bool
    {
        return $this->price_difference > 0;
    }

    public function getPriceDifferencePercentageAttribute(): float
    {
        if ($this->our_price == 0) {
            return 0.0;
        }
        
        return round(abs(($this->price_difference / $this->our_price) * 100), 2);
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeHasPriceDifference($query)
    {
        return $query->where('price_difference', '!=', 0);
    }

    public function scopeOurPriceLower($query)
    {
        return $query->where('price_difference', '<', 0);
    }

    public function scopeOurPriceHigher($query)
    {
        return $query->where('price_difference', '>', 0);
    }

    public function scopeByCompetitorCount($query, int $count)
    {
        return $query->where('competitor_count', $count);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->whereHas('product', function ($productQuery) use ($keyword) {
                $productQuery->where('name', 'ILIKE', "%{$keyword}%")
                            ->orWhere('slug', 'ILIKE', "%{$keyword}%")
                            ->orWhere('sku', 'ILIKE', "%{$keyword}%");
            });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('torob_price_sync')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}