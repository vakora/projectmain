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
 * Transaction Model
 *
 * Database Table: transactions
 * Persian Name: تراکنش
 *
 * @property int $id
 * @property string|null $transactionable_type
 * @property int|null $transactionable_id
 * @property int|null $order_id
 * @property int $user_id
 * @property int|null $payment_gateway_id
 * @property string $transaction_number
 * @property float $amount
 * @property string $currency
 * @property string $status
 * @property string|null $payment_method
 * @property array|null $gateway_response
 * @property string|null $tracking_code
 * @property string|null $reference_number
 * @property string|null $ip_address
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\User $user
 * @property-read \App\Models\PaymentGateway|null $paymentGateway
 * @property-read \App\Models\Order|null $order
 * @property-read mixed $transactionable
 *
 * // Computed Attributes
 * @property-read bool $isSuccessful
 * @property-read bool $isPending
 * @property-read bool $isFailed
 * @property-read bool $isRefunded
 * @property-read bool $isOnlinePayment
 * @property-read bool $isCashPayment
 * @property-read bool $isChequePayment
 * @property-read bool $isInstallmentPayment
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> byOrder(int $orderId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> byGateway(int $gatewayId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> successful()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> pending()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> failed()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> refunded()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> byPaymentMethod(string $method)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> onlinePayment()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> cashPayment()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> chequePayment()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> installmentPayment()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> byAmount(float $min, float $max)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> byDateRange(\Carbon\Carbon $from, \Carbon\Carbon $to)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Transaction> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Transaction extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'transactionable_type',
        'transactionable_id',
        'order_id',
        'user_id',
        'payment_gateway_id',
        'transaction_number',
        'amount',
        'currency',
        'status',
        'payment_method',
        'gateway_response',
        'tracking_code',
        'reference_number',
        'ip_address',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'order_id' => 'integer',
        'user_id' => 'integer',
        'payment_gateway_id' => 'integer',
        'amount' => 'decimal:2',
        'gateway_response' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function transactionable()
    {
        return $this->morphTo();
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isSuccessful(): bool
    {
        return $this->status === 'successful';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }

    public function isOnlinePayment(): bool
    {
        return $this->payment_method === 'online';
    }

    public function isCashPayment(): bool
    {
        return $this->payment_method === 'cash';
    }

    public function isChequePayment(): bool
    {
        return $this->payment_method === 'cheque';
    }

    public function isInstallmentPayment(): bool
    {
        return $this->payment_method === 'credit';
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByOrder($query, int $orderId)
    {
        return $query->where('order_id', $orderId);
    }

    public function scopeByGateway($query, int $gatewayId)
    {
        return $query->where('payment_gateway_id', $gatewayId);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeSuccessful($query)
    {
        return $query->where('status', 'successful');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeRefunded($query)
    {
        return $query->where('status', 'refunded');
    }

    public function scopeByPaymentMethod($query, string $method)
    {
        return $query->where('payment_method', $method);
    }

    public function scopeOnlinePayment($query)
    {
        return $query->where('payment_method', 'online');
    }

    public function scopeCashPayment($query)
    {
        return $query->where('payment_method', 'cash');
    }

    public function scopeChequePayment($query)
    {
        return $query->where('payment_method', 'cheque');
    }

    public function scopeInstallmentPayment($query)
    {
        return $query->where('payment_method', 'credit');
    }

    public function scopeByAmount($query, float $min, float $max)
    {
        return $query->whereBetween('amount', [$min, $max]);
    }

    public function scopeByDateRange($query, \Carbon\Carbon $from, \Carbon\Carbon $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('transaction_number', 'ILIKE', "%{$keyword}%")
              ->orWhere('tracking_code', 'ILIKE', "%{$keyword}%")
              ->orWhere('reference_number', 'ILIKE', "%{$keyword}%")
              ->orWhere('status', 'ILIKE', "%{$keyword}%")
              ->orWhere('payment_method', 'ILIKE', "%{$keyword}%")
              ->orWhere('currency', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%");
              })
              ->orWhereHas('order', function ($orderQuery) use ($keyword) {
                  $orderQuery->where('order_number', 'ILIKE', "%{$keyword}%");
              })
              ->orWhereHas('paymentGateway', function ($gatewayQuery) use ($keyword) {
                  $gatewayQuery->where('name', 'ILIKE', "%{$keyword}%")
                              ->orWhere('provider', 'ILIKE', "%{$keyword}%");
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('transaction')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}