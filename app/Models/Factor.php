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
 * Factor Model
 *
 * Database Table: factors
 * Persian Name: فاکتور
 *
 * @property int $id
 * @property int $order_id
 * @property string $factor_number
 * @property string $factor_type
 * @property float $total_amount
 * @property float $paid_amount
 * @property float $remaining_amount
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $issue_date
 * @property \Illuminate\Support\Carbon|null $due_date
 * @property string $hamkaran_sync_status
 * @property string|null $hamkaran_reference_id
 * @property string|null $hamkaran_factor_id
 * @property array|null $documents
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Order $order
 *
 * // Computed Attributes
 * @property-read bool $isPending
 * @property-read bool $isPaid
 * @property-read bool $isCancelled
 * @property-read bool $isRefunded
 * @property-read bool $isRegularType
 * @property-read bool $isLegalType
 * @property-read bool $isSyncedWithHamkaran
 * @property-read bool $isPendingSyncWithHamkaran
 * @property-read bool $hasDocuments
 * @property-read float $paymentPercentage
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Factor> byOrder(int $orderId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Factor> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Factor> pending()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Factor> paid()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Factor> cancelled()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Factor> refunded()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Factor> byFactorType(string $factorType)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Factor> regularType()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Factor> legalType()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Factor> syncedWithHamkaran()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Factor> pendingSyncWithHamkaran()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Factor> byDateRange(\Carbon\Carbon $from, \Carbon\Carbon $to)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Factor> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Factor extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id',
        'factor_number',
        'factor_type',
        'total_amount',
        'paid_amount',
        'remaining_amount',
        'status',
        'issue_date',
        'due_date',
        'hamkaran_sync_status',
        'hamkaran_reference_id',
        'hamkaran_factor_id',
        'documents',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'order_id' => 'integer',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'issue_date' => 'datetime',
        'due_date' => 'datetime',
        'documents' => 'array',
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

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }

    public function isRegularType(): bool
    {
        return $this->factor_type === 'regular';
    }

    public function isLegalType(): bool
    {
        return $this->factor_type === 'legal';
    }

    public function isSyncedWithHamkaran(): bool
    {
        return $this->hamkaran_sync_status === 'synced';
    }

    public function isPendingSyncWithHamkaran(): bool
    {
        return $this->hamkaran_sync_status === 'pending';
    }

    public function hasDocuments(): bool
    {
        return !empty($this->documents) && is_array($this->documents) && count($this->documents) > 0;
    }

    public function getPaymentPercentageAttribute(): float
    {
        if ($this->total_amount == 0) {
            return 100.0;
        }
        
        return round(($this->paid_amount / $this->total_amount) * 100, 2);
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByOrder($query, int $orderId)
    {
        return $query->where('order_id', $orderId);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeRefunded($query)
    {
        return $query->where('status', 'refunded');
    }

    public function scopeByFactorType($query, string $factorType)
    {
        return $query->where('factor_type', $factorType);
    }

    public function scopeRegularType($query)
    {
        return $query->where('factor_type', 'regular');
    }

    public function scopeLegalType($query)
    {
        return $query->where('factor_type', 'legal');
    }

    public function scopeSyncedWithHamkaran($query)
    {
        return $query->where('hamkaran_sync_status', 'synced');
    }

    public function scopePendingSyncWithHamkaran($query)
    {
        return $query->where('hamkaran_sync_status', 'pending');
    }

    public function scopeByDateRange($query, \Carbon\Carbon $from, \Carbon\Carbon $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('factor_number', 'ILIKE', "%{$keyword}%")
              ->orWhere('factor_type', 'ILIKE', "%{$keyword}%")
              ->orWhere('status', 'ILIKE', "%{$keyword}%")
              ->orWhere('hamkaran_reference_id', 'ILIKE', "%{$keyword}%")
              ->orWhere('hamkaran_factor_id', 'ILIKE', "%{$keyword}%")
              ->orWhere('notes', 'ILIKE', "%{$keyword}%")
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
            ->useLogName('factor')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}