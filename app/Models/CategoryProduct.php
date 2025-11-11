<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, BelongsToMany, HasOne};
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * CategoryProduct Model
 *
 * Database Table: category_product
 * Persian Name: جدول رابطه محصولات و دسته‌بندی‌ها
 *
 * @property int $id
 * @property int $product_id
 * @property int $product_category_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read \App\Models\Product $product
 * @property-read \App\Models\ProductCategory $category
 *
 * @method static \Illuminate\Database\Eloquent\Builder forProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder forCategory(int $categoryId)
 * @method static \Illuminate\Database\Eloquent\Builder byProductAndCategory(int $productId, int $categoryId)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class CategoryProduct extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'product_id',
        'product_category_id',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'product_id' => 'integer',
        'product_category_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $hidden = [];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeForProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeForCategory($query, int $categoryId)
    {
        return $query->where('product_category_id', $categoryId);
    }

    public function scopeByProductAndCategory($query, int $productId, int $categoryId)
    {
        return $query->where('product_id', $productId)
            ->where('product_category_id', $categoryId);
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('category_product')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}