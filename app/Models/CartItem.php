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
 * CartItem Model
 *
 * Database Table: cart_items
 * Persian Name: آیتم سبد خرید
 *
 * @property int $id
 * @property int $cart_id
 * @property int $product_id
 * @property int|null $product_variant_id
 * @property int $quantity
 * @property float|null $price_snapshot
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Cart $cart
 * @property-read \App\Models\Product $product
 * @property-read \App\Models\ProductVariant|null $productVariant
 *
 * // Computed Attributes
 * @property-read float $totalPrice
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\CartItem> byCart(int $cartId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\CartItem> byProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\CartItem> byVariant(int $variantId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\CartItem> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class CartItem extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'cart_id',
        'product_id',
        'product_variant_id',
        'quantity',
        'price_snapshot',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'cart_id' => 'integer',
        'product_id' => 'integer',
        'product_variant_id' => 'integer',
        'quantity' => 'integer',
        'price_snapshot' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function productVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function getTotalPriceAttribute(): float
    {
        return $this->quantity * ($this->price_snapshot ?? $this->product->price);
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByCart($query, int $cartId)
    {
        return $query->where('cart_id', $cartId);
    }

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeByVariant($query, int $variantId)
    {
        return $query->where('product_variant_id', $variantId);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->whereHas('product', function ($productQuery) use ($keyword) {
                $productQuery->where('name', 'ILIKE', "%{$keyword}%")
                            ->orWhere('slug', 'ILIKE', "%{$keyword}%");
            })
            ->orWhereHas('productVariant', function ($variantQuery) use ($keyword) {
                $variantQuery->where('name', 'ILIKE', "%{$keyword}%")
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
            ->useLogName('cart_item')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}