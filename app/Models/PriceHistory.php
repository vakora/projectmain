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
 * PriceHistory Model
 *
 * Database Table: price_histories
 * Persian Name: تاریخچه قیمت
 *
 * @property int $id
 * @property int $product_id
 * @property int|null $product_variant_id
 * @property float $old_price
 * @property float $new_price
 * @property float|null $change_percentage
 * @property int|null $changed_by
 * @property string|null $change_reason
 * @property bool $flagged_as_suspicious
 * @property \Illuminate\Support\Carbon $created_at
 *
 * // Relationships
 * @property-read \App\Models\Product $product
 * @property-read \App\Models\ProductVariant|null $productVariant
 * @property-read \App\Models\User|null $changedBy
 *
 * // Computed Attributes
 * @property-read bool $isPriceIncrease
 * @property-read bool $isPriceDecrease
 * @property-read bool $isFlaggedAsSuspicious
 * @property-read float $priceChangeAmount
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceHistory> byProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceHistory> byVariant(int $variantId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceHistory> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceHistory> priceIncreases()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceHistory> priceDecreases()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceHistory> flaggedAsSuspicious()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceHistory> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class PriceHistory extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'product_variant_id',
        'old_price',
        'new_price',
        'change_percentage',
        'changed_by',
        'change_reason',
        'flagged_as_suspicious',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'product_id' => 'integer',
        'product_variant_id' => 'integer',
        'old_price' => 'decimal:2',
        'new_price' => 'decimal:2',
        'change_percentage' => 'decimal:2',
        'changed_by' => 'integer',
        'flagged_as_suspicious' => 'boolean',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function productVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isPriceIncrease(): bool
    {
        return $this->new_price > $this->old_price;
    }

    public function isPriceDecrease(): bool
    {
        return $this->new_price < $this->old_price;
    }

    public function isFlaggedAsSuspicious(): bool
    {
        return $this->flagged_as_suspicious;
    }

    public function getPriceChangeAmountAttribute(): float
    {
        return $this->new_price - $this->old_price;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeByVariant($query, int $variantId)
    {
        return $query->where('product_variant_id', $variantId);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('changed_by', $userId);
    }

    public function scopePriceIncreases($query)
    {
        return $query->whereColumn('new_price', '>', 'old_price');
    }

    public function scopePriceDecreases($query)
    {
        return $query->whereColumn('new_price', '<', 'old_price');
    }

    public function scopeFlaggedAsSuspicious($query)
    {
        return $query->where('flagged_as_suspicious', true);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('change_reason', 'ILIKE', "%{$keyword}%")
              ->orWhere('old_price', 'ILIKE', "%{$keyword}%")
              ->orWhere('new_price', 'ILIKE', "%{$keyword}%")
              ->orWhere('change_percentage', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('price_history')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}