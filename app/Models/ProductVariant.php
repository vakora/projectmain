<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, BelongsToMany, HasOne};
use Carbon\Carbon;

/**
 * ProductVariant Model
 *
 * Database Table: product_variants
 * Persian Name: تنوع محصول
 *
 * @property int $id
 * @property int $product_id
 * @property string $sku
 * @property string|null $name
 * @property float $price
 * @property float|null $compare_price
 * @property int $stock_quantity
 * @property int $low_stock_threshold
 * @property string|null $image
 * @property array|null $attribute_values
 * @property bool $is_default
 * @property string $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Product $product
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderItem> $orderItems
 * @property-read int|null $order_items_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CartItem> $cartItems
 * @property-read int|null $cart_items_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StockHistory> $stockHistories
 * @property-read int|null $stock_histories_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PriceHistory> $priceHistories
 * @property-read int|null $price_histories_count
 *
 * // Computed Attributes
 * @property-read bool $isDefault
 * @property-read bool $isInStock
 * @property-read bool $isOutOfStock
 * @property-read bool $isLowStock
 * @property-read bool $isActive
 * @property-read bool $isInactive
 * @property-read bool $isDiscounted
 * @property-read float|null $discountPercentage
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductVariant> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductVariant> inStock()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductVariant> outOfStock()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductVariant> lowStock()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductVariant> byProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductVariant> isDefault()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductVariant> discounted()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductVariant> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ProductVariant extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'sku',
        'name',
        'price',
        'sale_price',
        'installment_price',
        'cost_price',
        'compare_price',
        'stock_quantity',
        'low_stock_threshold',
        'image',
        'attribute_values',
        'is_default',
        'status',
        'date_on_sale_from',
        'date_on_sale_to',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'product_id' => 'integer',
        'price' => 'integer',
        'sale_price' => 'integer',
        'installment_price' => 'integer',
        'cost_price' => 'integer',
        'compare_price' => 'integer',
        'stock_quantity' => 'integer',
        'low_stock_threshold' => 'integer',
        'attribute_values' => 'array',
        'is_default' => 'boolean',
        'date_on_sale_from' => 'datetime',
        'date_on_sale_to' => 'datetime',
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

    /**
     * The attribute values that belong to this variant
     */
    public function attributeValues(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductAttributeValue::class,
            'product_attribute_value_product_variant',
            'product_variant_id',
            'product_attribute_value_id'
        )->withTimestamps();
    }


    // ===========================================
    // Business Logic
    // ===========================================

    public function isOnSale(): bool
    {
        if (!$this->sale_price || $this->sale_price >= $this->price) {
            return false;
        }

        $now = Carbon::now();
        $afterStart = !$this->date_on_sale_from || $now->gte($this->date_on_sale_from);
        $beforeEnd = !$this->date_on_sale_to || $now->lte($this->date_on_sale_to);

        return $afterStart && $beforeEnd;
    }

    public function getActivePriceAttribute(): int
    {
        return $this->isOnSale() ? ($this->sale_price ?? $this->price) : $this->price;
    }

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


    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function stockHistories(): HasMany
    {
        return $this->hasMany(StockHistory::class);
    }

    public function priceHistories(): HasMany
    {
        return $this->hasMany(PriceHistory::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isDefault(): bool
    {
        return $this->is_default;
    }

    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    public function isOutOfStock(): bool
    {
        return $this->stock_quantity <= 0;
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->low_stock_threshold;
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isInactive(): bool
    {
        return $this->status !== 'active';
    }


    public function scopeDiscounted($q)
    {
        return $q->whereNotNull('sale_price')
                 ->whereColumn('sale_price', '<', 'price');
    }

    public function scopeOnSale($q)
    {
        $now = Carbon::now();

        return $q->whereNotNull('sale_price')
                 ->whereColumn('sale_price', '<', 'price')
                 ->where(function ($subQ) use ($now) {
                     $subQ->whereNull('date_on_sale_from')
                           ->orWhere('date_on_sale_from', '<=', $now);
                 })
                 ->where(function ($subQ) use ($now) {
                     $subQ->whereNull('date_on_sale_to')
                           ->orWhere('date_on_sale_to', '>=', $now);
                 });
    }
    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock_quantity', '<=', 0);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock_quantity', '<=', 'low_stock_threshold');
    }

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeIsDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('sku', 'ILIKE', "%{$keyword}%")
              ->orWhere('name', 'ILIKE', "%{$keyword}%")
              ->orWhere('attribute_values', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('product_variant')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
