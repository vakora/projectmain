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
 * OrderReturn Model
 *
 * Database Table: order_returns
 * Persian Name: مرجوعی سفارش
 *
 * @property int $id
 * @property int $order_id
 * @property int $user_id
 * @property string $return_number
 * @property string|null $reason
 * @property string|null $description
 * @property string $status
 * @property float|null $refund_amount
 * @property string|null $refund_method
 * @property array|null $images
 * @property int|null $approved_by
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Order $order
 * @property-read \App\Models\User $user
 * @property-read \App\Models\User|null $approvedBy
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderReturnItem> $items
 * @property-read int|null $items_count
 *
 * // Computed Attributes
 * @property-read bool $isRequested
 * @property-read bool $isApproved
 * @property-read bool $isRejected
 * @property-read bool $isCompleted
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderReturn> byOrder(int $orderId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderReturn> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderReturn> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderReturn> requested()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderReturn> approved()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderReturn> rejected()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderReturn> completed()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderReturn> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class OrderReturn extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id',
        'user_id',
        'return_number',
        'reason',
        'description',
        'status',
        'refund_amount',
        'refund_method',
        'images',
        'approved_by',
        'approved_at',
        'completed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'order_id' => 'integer',
        'user_id' => 'integer',
        'refund_amount' => 'decimal:2',
        'images' => 'array',
        'approved_by' => 'integer',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderReturnItem::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isRequested(): bool
    {
        return $this->status === 'requested';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByOrder($query, int $orderId)
    {
        return $query->where('order_id', $orderId);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeRequested($query)
    {
        return $query->where('status', 'requested');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('return_number', 'ILIKE', "%{$keyword}%")
              ->orWhere('reason', 'ILIKE', "%{$keyword}%")
              ->orWhere('description', 'ILIKE', "%{$keyword}%")
              ->orWhere('refund_method', 'ILIKE', "%{$keyword}%")
              ->orWhere('status', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%");
              })
              ->orWhereHas('order', function ($orderQuery) use ($keyword) {
                  $orderQuery->where('order_number', 'ILIKE', "%{$keyword}%");
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('order_return')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}