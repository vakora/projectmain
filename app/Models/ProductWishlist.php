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
 * ProductWishlist Model
 *
 * Database Table: product_wishlist
 * Persian Name: محصول لیست علاقه‌مندی‌ها
 *
 * @property int $id
 * @property int $wishlist_id
 * @property int $product_id
 * @property \Illuminate\Support\Carbon $created_at
 *
 * // Relationships
 * @property-read \App\Models\Wishlist $wishlist
 * @property-read \App\Models\Product $product
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductWishlist> byWishlist(int $wishlistId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductWishlist> byProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductWishlist> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ProductWishlist extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'wishlist_id',
        'product_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'wishlist_id' => 'integer',
        'product_id' => 'integer',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function wishlist(): BelongsTo
    {
        return $this->belongsTo(Wishlist::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByWishlist($query, int $wishlistId)
    {
        return $query->where('wishlist_id', $wishlistId);
    }

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->whereHas('wishlist', function ($wishlistQuery) use ($keyword) {
                $wishlistQuery->where('name', 'ILIKE', "%{$keyword}%")
                             ->orWhereHas('user', function ($userQuery) use ($keyword) {
                                 $userQuery->where('username', 'ILIKE', "%{$keyword}%");
                             });
            })
            ->orWhereHas('product', function ($productQuery) use ($keyword) {
                $productQuery->where('name', 'ILIKE', "%{$keyword}%")
                            ->orWhere('slug', 'ILIKE', "%{$keyword}%");
            });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('product_wishlist')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}