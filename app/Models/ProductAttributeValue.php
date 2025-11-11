<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany};

/**
 * ProductAttributeValue Model
 *
 * Database Table: product_attribute_values
 * Persian Name: مقدار ویژگی محصول
 *
 * @property int $id
 * @property int $product_attribute_id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string $value
 * @property int $order
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * // Relationships
 * @property-read \App\Models\ProductAttribute $attribute
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product> $products
 *
 * // Computed Attributes
 * @property-read bool $isActive
 * @property-read string|null $colorCodeFormatted
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductAttributeValue> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductAttributeValue> byAttribute(int $attributeId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductAttributeValue> colorType()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductAttributeValue> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ProductAttributeValue extends Model
{
    use HasFactory;
    use LogsActivity;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_attribute_id',
        'name',
        'slug',
        'description',
        'value',
        'order',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'product_attribute_id' => 'integer',
        'order' => 'integer',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    /**
     * Get the attribute this value belongs to
     */
    public function attribute(): BelongsTo
    {
        return $this->belongsTo(ProductAttribute::class, 'product_attribute_id');
    }

    /**
     * The products that use this attribute value
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withTimestamps();
    }


    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function isColorValue(): bool
    {
        return $this->attribute && $this->attribute->isColorType();
    }


    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByAttribute($query, int $attributeId)
    {
        return $query->where('product_attribute_id', $attributeId);
    }

    public function scopeColorType($query)
    {
        return $query->whereHas('attribute', function ($q) {
            $q->where('type', ProductAttribute::TYPE_COLOR);
        });
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'ILIKE', "%{$keyword}%")
              ->orWhere('slug', 'ILIKE', "%{$keyword}%")
              ->orWhere('value', 'ILIKE', "%{$keyword}%")
              ->orWhere('description', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('attribute', function ($attrQuery) use ($keyword) {
                  $attrQuery->where('name', 'ILIKE', "%{$keyword}%")
                           ->orWhere('slug', 'ILIKE', "%{$keyword}%");
              });
        });
    }

    /**
     * Scope for ordering
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }


    /**
     * The attribute this value belongs to
     */
    public function productAttribute(): BelongsTo
    {
        return $this->belongsTo(ProductAttribute::class, 'product_attribute_id');
    }

    /**
     * The product variants that use this attribute value
     */
    public function productVariants(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductVariant::class,
            'product_attribute_value_product_variant',
            'product_attribute_value_id',
            'product_variant_id'
        )->withTimestamps();
    }


    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('product_attribute_value')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
