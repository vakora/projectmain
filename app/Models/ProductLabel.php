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
 * ProductLabel Model
 *
 * Database Table: product_labels
 * Persian Name: برچسب محصول
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $color
 * @property string|null $background_color
 * @property string|null $icon
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product> $products
 * @property-read int|null $products_count
 *
 * // Computed Attributes
 * @property-read bool $isActive
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductLabel> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductLabel> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ProductLabel extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'color',
        'background_color',
        'icon',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_label_product');
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isActive(): bool
    {
        return $this->is_active;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'ILIKE', "%{$keyword}%")
              ->orWhere('slug', 'ILIKE', "%{$keyword}%")
              ->orWhere('color', 'ILIKE', "%{$keyword}%")
              ->orWhere('background_color', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('product_label')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}