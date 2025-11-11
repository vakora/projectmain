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
 * OrderReturnItem Model
 *
 * Database Table: order_return_items
 * Persian Name: آیتم مرجوعی سفارش
 *
 * @property int $id
 * @property int $order_return_id
 * @property int $order_item_id
 * @property int $product_id
 * @property int $quantity
 * @property string|null $reason
 * @property string|null $condition
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\OrderReturn $orderReturn
 * @property-read \App\Models\OrderItem $orderItem
 * @property-read \App\Models\Product $product
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderReturnItem> byReturn(int $returnId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderReturnItem> byOrderItem(int $orderItemId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderReturnItem> byProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderReturnItem> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class OrderReturnItem extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_return_id',
        'order_item_id',
        'product_id',
        'quantity',
        'reason',
        'condition',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'order_return_id' => 'integer',
        'order_item_id' => 'integer',
        'product_id' => 'integer',
        'quantity' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function orderReturn(): BelongsTo
    {
        return $this->belongsTo(OrderReturn::class);
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByReturn($query, int $returnId)
    {
        return $query->where('order_return_id', $returnId);
    }

    public function scopeByOrderItem($query, int $orderItemId)
    {
        return $query->where('order_item_id', $orderItemId);
    }

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('reason', 'ILIKE', "%{$keyword}%")
              ->orWhere('condition', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('order_return_item')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}