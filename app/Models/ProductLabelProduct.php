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
 * ProductLabelProduct Model
 *
 * Database Table: product_label_product
 * Persian Name: جدول رابطه برچسب‌ها و محصولات
 *
 * @property int $id
 * @property int $product_id
 * @property int $product_label_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read \App\Models\Product $product
 * @property-read \App\Models\ProductLabel $label
 *
 * @method static \Illuminate\Database\Eloquent\Builder forProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder forLabel(int $labelId)
 * @method static \Illuminate\Database\Eloquent\Builder byProductAndLabel(int $productId, int $labelId)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ProductLabelProduct extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'product_id',
        'product_label_id',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'product_id' => 'integer',
        'product_label_id' => 'integer',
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

    public function label(): BelongsTo
    {
        return $this->belongsTo(ProductLabel::class, 'product_label_id');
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

    public function scopeForLabel($query, int $labelId)
    {
        return $query->where('product_label_id', $labelId);
    }

    public function scopeByProductAndLabel($query, int $productId, int $labelId)
    {
        return $query->where('product_id', $productId)
                    ->where('product_label_id', $labelId);
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('product_label_product')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}