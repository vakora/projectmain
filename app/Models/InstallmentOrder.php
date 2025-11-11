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
 * InstallmentOrder Model
 *
 * Database Table: installment_orders
 * Persian Name: سفارش اقساطی
 *
 * @property int $id
 * @property int $order_id
 * @property int $user_id
 * @property int $installment_plan_id
 * @property int $installment_credit_id
 * @property float $total_amount
 * @property float $down_payment
 * @property float $installment_amount
 * @property float $total_interest
 * @property float $total_payable
 * @property int $number_of_installments
 * @property int $paid_installments
 * @property float|null $remaining_amount
 * @property string $status
 * @property float $early_settlement_discount_applied
 * @property float $total_late_fees
 * @property string $hamkaran_sync_status
 * @property string|null $hamkaran_reference_id
 * @property array|null $documents
 * @property bool $terms_accepted
 * @property \Illuminate\Support\Carbon|null $terms_accepted_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Order $order
 * @property-read \App\Models\User $user
 * @property-read \App\Models\InstallmentPlan $installmentPlan
 * @property-read \App\Models\InstallmentCredit $installmentCredit
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InstallmentPayment> $payments
 * @property-read int|null $payments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InstallmentNegotiation> $negotiations
 * @property-read int|null $negotiations_count
 *
 * // Computed Attributes
 * @property-read bool $isActive
 * @property-read bool $isPaid
 * @property-read bool $isOverdue
 * @property-read bool $isDefaulted
 * @property-read bool $isSettledEarly
 * @property-read bool $isSyncedWithHamkaran
 * @property-read bool $isPendingSyncWithHamkaran
 * @property-read bool $hasTermsAccepted
 * @property-read float $remainingInstallmentsCount
 * @property-read float $remainingBalance
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentOrder> byOrder(int $orderId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentOrder> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentOrder> byPlan(int $planId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentOrder> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentOrder> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentOrder> paid()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentOrder> overdue()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentOrder> defaulted()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentOrder> settledEarly()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentOrder> syncedWithHamkaran()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentOrder> pendingSyncWithHamkaran()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentOrder> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class InstallmentOrder extends Model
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
        'installment_plan_id',
        'installment_credit_id',
        'total_amount',
        'down_payment',
        'installment_amount',
        'total_interest',
        'total_payable',
        'number_of_installments',
        'paid_installments',
        'remaining_amount',
        'status',
        'early_settlement_discount_applied',
        'total_late_fees',
        'hamkaran_sync_status',
        'hamkaran_reference_id',
        'documents',
        'terms_accepted',
        'terms_accepted_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'order_id' => 'integer',
        'user_id' => 'integer',
        'installment_plan_id' => 'integer',
        'installment_credit_id' => 'integer',
        'total_amount' => 'decimal:2',
        'down_payment' => 'decimal:2',
        'installment_amount' => 'decimal:2',
        'total_interest' => 'decimal:2',
        'total_payable' => 'decimal:2',
        'number_of_installments' => 'integer',
        'paid_installments' => 'integer',
        'remaining_amount' => 'decimal:2',
        'early_settlement_discount_applied' => 'decimal:2',
        'total_late_fees' => 'decimal:2',
        'terms_accepted' => 'boolean',
        'terms_accepted_at' => 'datetime',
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function installmentPlan(): BelongsTo
    {
        return $this->belongsTo(InstallmentPlan::class);
    }

    public function installmentCredit(): BelongsTo
    {
        return $this->belongsTo(InstallmentCredit::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(InstallmentPayment::class);
    }

    public function negotiations(): HasMany
    {
        return $this->hasMany(InstallmentNegotiation::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isOverdue(): bool
    {
        return $this->status === 'overdue';
    }

    public function isDefaulted(): bool
    {
        return $this->status === 'defaulted';
    }

    public function isSettledEarly(): bool
    {
        return $this->status === 'settled_early';
    }

    public function isSyncedWithHamkaran(): bool
    {
        return $this->hamkaran_sync_status === 'synced';
    }

    public function isPendingSyncWithHamkaran(): bool
    {
        return $this->hamkaran_sync_status === 'pending';
    }

    public function hasTermsAccepted(): bool
    {
        return $this->terms_accepted;
    }

    public function getRemainingInstallmentsCountAttribute(): float
    {
        return max(0, $this->number_of_installments - $this->paid_installments);
    }

    public function getRemainingBalanceAttribute(): float
    {
        if ($this->remaining_amount !== null) {
            return $this->remaining_amount;
        }
        
        return max(0, $this->total_payable - ($this->paid_installments * $this->installment_amount));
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

    public function scopeByPlan($query, int $planId)
    {
        return $query->where('installment_plan_id', $planId);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function scopeDefaulted($query)
    {
        return $query->where('status', 'defaulted');
    }

    public function scopeSettledEarly($query)
    {
        return $query->where('status', 'settled_early');
    }

    public function scopeSyncedWithHamkaran($query)
    {
        return $query->where('hamkaran_sync_status', 'synced');
    }

    public function scopePendingSyncWithHamkaran($query)
    {
        return $query->where('hamkaran_sync_status', 'pending');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('hamkaran_reference_id', 'ILIKE', "%{$keyword}%")
              ->orWhere('status', 'ILIKE', "%{$keyword}%")
              ->orWhere('hamkaran_sync_status', 'ILIKE', "%{$keyword}%")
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
            ->useLogName('installment_order')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}