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
 * InstallmentPayment Model
 *
 * Database Table: installment_payments
 * Persian Name: پرداخت اقساطی
 *
 * @property int $id
 * @property int $installment_order_id
 * @property int $payment_number
 * @property \Illuminate\Support\Carbon $due_date
 * @property float $amount
 * @property float $late_fee
 * @property float $total_amount
 * @property float $paid_amount
 * @property \Illuminate\Support\Carbon|null $payment_date
 * @property string|null $payment_method
 * @property string $payment_status
 * @property string|null $cheque_number
 * @property string|null $cheque_status
 * @property int $days_overdue
 * @property string|null $hamkaran_receipt_id
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\InstallmentOrder $installmentOrder
 *
 * // Computed Attributes
 * @property-read bool $isPending
 * @property-read bool $isPaid
 * @property-read bool $isOverdue
 * @property-read bool $isDefaulted
 * @property-read bool $isCashPayment
 * @property-read bool $isChequePayment
 * @property-read bool $isOnlinePayment
 * @property-read bool $hasCheque
 * @property-read bool $isChequeCleared
 * @property-read bool $isChequeBounced
 * @property-read bool $isChequePending
 * @property-read bool $isSyncedWithHamkaran
 * @property-read float $remainingAmount
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> byInstallmentOrder(int $orderId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> pending()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> paid()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> overdue()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> defaulted()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> byPaymentMethod(string $method)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> cashPayment()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> chequePayment()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> onlinePayment()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> byChequeStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> chequeCleared()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> chequeBounced()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> chequePending()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> overduePayments()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> upcomingPayments()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPayment> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class InstallmentPayment extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'installment_order_id',
        'payment_number',
        'due_date',
        'amount',
        'late_fee',
        'total_amount',
        'paid_amount',
        'payment_date',
        'payment_method',
        'payment_status',
        'cheque_number',
        'cheque_status',
        'days_overdue',
        'hamkaran_receipt_id',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'installment_order_id' => 'integer',
        'payment_number' => 'integer',
        'due_date' => 'date',
        'amount' => 'decimal:2',
        'late_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'days_overdue' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function installmentOrder(): BelongsTo
    {
        return $this->belongsTo(InstallmentOrder::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isPending(): bool
    {
        return $this->payment_status === 'pending';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isOverdue(): bool
    {
        return $this->payment_status === 'overdue';
    }

    public function isDefaulted(): bool
    {
        return $this->payment_status === 'defaulted';
    }

    public function isCashPayment(): bool
    {
        return $this->payment_method === 'cash';
    }

    public function isChequePayment(): bool
    {
        return $this->payment_method === 'cheque';
    }

    public function isOnlinePayment(): bool
    {
        return $this->payment_method === 'online';
    }

    public function hasCheque(): bool
    {
        return !empty($this->cheque_number);
    }

    public function isChequeCleared(): bool
    {
        return $this->cheque_status === 'cleared';
    }

    public function isChequeBounced(): bool
    {
        return $this->cheque_status === 'bounced';
    }

    public function isChequePending(): bool
    {
        return $this->cheque_status === 'pending';
    }

    public function isSyncedWithHamkaran(): bool
    {
        return !empty($this->hamkaran_receipt_id);
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, $this->total_amount - $this->paid_amount);
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByInstallmentOrder($query, int $orderId)
    {
        return $query->where('installment_order_id', $orderId);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('payment_status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('payment_status', 'overdue');
    }

    public function scopeDefaulted($query)
    {
        return $query->where('payment_status', 'defaulted');
    }

    public function scopeByPaymentMethod($query, string $method)
    {
        return $query->where('payment_method', $method);
    }

    public function scopeCashPayment($query)
    {
        return $query->where('payment_method', 'cash');
    }

    public function scopeChequePayment($query)
    {
        return $query->where('payment_method', 'cheque');
    }

    public function scopeOnlinePayment($query)
    {
        return $query->where('payment_method', 'online');
    }

    public function scopeByChequeStatus($query, string $status)
    {
        return $query->where('cheque_status', $status);
    }

    public function scopeChequeCleared($query)
    {
        return $query->where('cheque_status', 'cleared');
    }

    public function scopeChequeBounced($query)
    {
        return $query->where('cheque_status', 'bounced');
    }

    public function scopeChequePending($query)
    {
        return $query->where('cheque_status', 'pending');
    }

    public function scopeOverduePayments($query)
    {
        return $query->where('due_date', '<', now())
                     ->where('payment_status', '!=', 'paid');
    }

    public function scopeUpcomingPayments($query)
    {
        return $query->where('due_date', '>=', now())
                     ->where('payment_status', '!=', 'paid');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('cheque_number', 'ILIKE', "%{$keyword}%")
              ->orWhere('cheque_status', 'ILIKE', "%{$keyword}%")
              ->orWhere('payment_method', 'ILIKE', "%{$keyword}%")
              ->orWhere('payment_status', 'ILIKE', "%{$keyword}%")
              ->orWhere('hamkaran_receipt_id', 'ILIKE', "%{$keyword}%")
              ->orWhere('notes', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('installmentOrder', function ($orderQuery) use ($keyword) {
                  $orderQuery->whereHas('user', function ($userQuery) use ($keyword) {
                      $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                               ->orWhere('email', 'ILIKE', "%{$keyword}%");
                  });
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('installment_payment')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}