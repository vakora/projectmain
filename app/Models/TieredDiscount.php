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
 * TieredDiscount Model
 *
 * Database Table: tiered_discounts
 * Persian Name: تخفیف مدار
 *
 * @property int $id
 * @property int $product_id
 * @property int|null $user_group_id
 * @property int $min_quantity
 * @property int|null $max_quantity
 * @property float|null $discount_percentage
 * @property float|null $discount_amount
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Product $product
 * @property-read \App\Models\UserGroup|null $userGroup
 *
 * // Computed Attributes
 * @property-read bool $isActive
 * @property-read bool $isInactive
 * @property-read bool $isPercentageBased
 * @property-read bool $isAmountBased
 * @property-read bool $hasMaximumQuantity
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TieredDiscount> byProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TieredDiscount> byUserGroup(int $groupId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TieredDiscount> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TieredDiscount> inactive()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TieredDiscount> percentageBased()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TieredDiscount> amountBased()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TieredDiscount> byMinQuantity(int $minQty)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TieredDiscount> byMaxQuantity(int $maxQty)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TieredDiscount> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TieredDiscount extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'user_group_id',
        'min_quantity',
        'max_quantity',
        'discount_percentage',
        'discount_amount',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'product_id' => 'integer',
        'user_group_id' => 'integer',
        'min_quantity' => 'integer',
        'max_quantity' => 'integer',
        'discount_percentage' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'is_active' => 'boolean',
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

    public function userGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function isInactive(): bool
    {
        return !$this->is_active;
    }

    public function isPercentageBased(): bool
    {
        return $this->discount_percentage !== null;
    }

    public function isAmountBased(): bool
    {
        return $this->discount_amount !== null;
    }

    public function hasMaximumQuantity(): bool
    {
        return $this->max_quantity !== null;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeByUserGroup($query, int $groupId)
    {
        return $query->where('user_group_id', $groupId);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopePercentageBased($query)
    {
        return $query->whereNotNull('discount_percentage');
    }

    public function scopeAmountBased($query)
    {
        return $query->whereNotNull('discount_amount');
    }

    public function scopeByMinQuantity($query, int $minQty)
    {
        return $query->where('min_quantity', $minQty);
    }

    public function scopeByMaxQuantity($query, int $maxQty)
    {
        return $query->where('max_quantity', $maxQty);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->whereHas('product', function ($productQuery) use ($keyword) {
                $productQuery->where('name', 'ILIKE', "%{$keyword}%")
                            ->orWhere('slug', 'ILIKE', "%{$keyword}%")
                            ->orWhere('sku', 'ILIKE', "%{$keyword}%");
            })
            ->orWhereHas('userGroup', function ($groupQuery) use ($keyword) {
                $groupQuery->where('name', 'ILIKE', "%{$keyword}%")
                          ->orWhere('description', 'ILIKE', "%{$keyword}%");
            });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('tiered_discount')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}