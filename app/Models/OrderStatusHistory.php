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
 * OrderStatusHistory Model
 *
 * Database Table: order_status_histories
 * Persian Name: تاریخچه وضعیت سفارش
 *
 * @property int $id
 * @property int $order_id
 * @property string|null $old_status
 * @property string $new_status
 * @property int|null $changed_by
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon $created_at
 *
 * // Relationships
 * @property-read \App\Models\Order $order
 * @property-read \App\Models\User|null $changedBy
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderStatusHistory> byOrder(int $orderId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderStatusHistory> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderStatusHistory> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\OrderStatusHistory> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class OrderStatusHistory extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id',
        'old_status',
        'new_status',
        'changed_by',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'order_id' => 'integer',
        'changed_by' => 'integer',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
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
        return $query->where('changed_by', $userId);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('new_status', $status);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('old_status', 'ILIKE', "%{$keyword}%")
              ->orWhere('new_status', 'ILIKE', "%{$keyword}%")
              ->orWhere('notes', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('order_status_history')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}