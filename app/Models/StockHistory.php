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
 * StockHistory Model
 *
 * Database Table: stock_histories
 * Persian Name: تاریخچه موجودی
 *
 * @property int $id
 * @property int $product_id
 * @property int|null $product_variant_id
 * @property int $old_stock
 * @property int $new_stock
 * @property int $stock_change
 * @property string $change_type
 * @property int|null $reference_id
 * @property string $reference_type
 * @property int|null $changed_by
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon $created_at
 *
 * // Relationships
 * @property-read \App\Models\Product $product
 * @property-read \App\Models\ProductVariant|null $productVariant
 * @property-read \App\Models\User|null $changedBy
 *
 * // Computed Attributes
 * @property-read bool $isStockIncrease
 * @property-read bool $isStockDecrease
 * @property-read bool $isStockManualChange
 * @property-read bool $isStockSale
 * @property-read bool $isStockReturn
 * @property-read bool $isStockImport
 * @property-read bool $isStockAdjustment
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\StockHistory> byProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\StockHistory> byVariant(int $variantId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\StockHistory> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\StockHistory> stockIncreases()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\StockHistory> stockDecreases()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\StockHistory> byChangeType(string $changeType)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\StockHistory> withReference(string $referenceType, int $referenceId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\StockHistory> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class StockHistory extends Model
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
        'old_stock',
        'new_stock',
        'stock_change',
        'change_type',
        'reference_id',
        'reference_type',
        'changed_by',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'product_id' => 'integer',
        'product_variant_id' => 'integer',
        'old_stock' => 'integer',
        'new_stock' => 'integer',
        'stock_change' => 'integer',
        'reference_id' => 'integer',
        'changed_by' => 'integer',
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

    public function isStockIncrease(): bool
    {
        return $this->stock_change > 0;
    }

    public function isStockDecrease(): bool
    {
        return $this->stock_change < 0;
    }

    public function isStockManualChange(): bool
    {
        return $this->change_type === 'manual';
    }

    public function isStockSale(): bool
    {
        return $this->change_type === 'sale';
    }

    public function isStockReturn(): bool
    {
        return $this->change_type === 'return';
    }

    public function isStockImport(): bool
    {
        return $this->change_type === 'import';
    }

    public function isStockAdjustment(): bool
    {
        return $this->change_type === 'adjustment';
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

    public function scopeStockIncreases($query)
    {
        return $query->where('stock_change', '>', 0);
    }

    public function scopeStockDecreases($query)
    {
        return $query->where('stock_change', '<', 0);
    }

    public function scopeByChangeType($query, string $changeType)
    {
        return $query->where('change_type', $changeType);
    }

    public function scopeWithReference($query, string $referenceType, int $referenceId)
    {
        return $query->where('reference_type', $referenceType)->where('reference_id', $referenceId);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('change_type', 'ILIKE', "%{$keyword}%")
              ->orWhere('notes', 'ILIKE', "%{$keyword}%")
              ->orWhere('reference_type', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('stock_history')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}