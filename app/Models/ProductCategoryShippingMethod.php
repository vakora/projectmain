<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo};
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * ProductCategoryShippingMethod Model
 *
 * Database Table: product_category_shipping_method
 * Persian Name: جدول ارتباط دسته‌بندی محصولات و روش‌های ارسال
 *
 * @property int $id
 * @property int $product_category_id
 * @property int $shipping_method_id
 * @property \Illuminate\Support\Carbon $created_at
 *
 * @property-read \App\Models\ProductCategory $productCategory
 * @property-read \App\Models\ShippingMethod $shippingMethod
 *
 * @method static \Illuminate\Database\Eloquent\Builder byProductCategory(int $categoryId)
 * @method static \Illuminate\Database\Eloquent\Builder byShippingMethod(int $methodId)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ProductCategoryShippingMethod extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'product_category_id',
        'shipping_method_id',
        'created_at',
    ];

    protected $casts = [
        'product_category_id' => 'integer',
        'shipping_method_id' => 'integer',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function productCategory(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function shippingMethod(): BelongsTo
    {
        return $this->belongsTo(ShippingMethod::class, 'shipping_method_id');
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByProductCategory($query, int $categoryId)
    {
        return $query->where('product_category_id', $categoryId);
    }

    public function scopeByShippingMethod($query, int $methodId)
    {
        return $query->where('shipping_method_id', $methodId);
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('product_category_shipping_method')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}