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
 * Order Model
 *
 * Database Table: orders
 * Persian Name: سفارش
 *
 * @property int $id
 * @property string $order_number
 * @property int $user_id
 * @property int|null $vendor_id
 * @property string|null $payment_method
 * @property string $payment_status
 * @property string $order_status
 * @property float $subtotal
 * @property float $discount_amount
 * @property float $tax_amount
 * @property float $shipping_cost
 * @property float $total_amount
 * @property string $currency
 * @property string|null $notes
 * @property string|null $customer_notes
 * @property string|null $admin_notes
 * @property int|null $shipping_address_id
 * @property int|null $billing_address_id
 * @property \Illuminate\Support\Carbon|null $shipped_at
 * @property \Illuminate\Support\Carbon|null $delivered_at
 * @property \Illuminate\Support\Carbon|null $cancelled_at
 * @property string|null $cancellation_reason
 * @property string|null $tracking_number
 * @property string|null $postal_barcode
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Vendor|null $vendor
 * @property-read \App\Models\UserAddress|null $shippingAddress
 * @property-read \App\Models\UserAddress|null $billingAddress
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderItem> $items
 * @property-read int|null $items_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderStatusHistory> $statusHistories
 * @property-read int|null $status_histories_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderReturn> $returns
 * @property-read int|null $returns_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Factor> $factors
 * @property-read int|null $factors_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Transaction> $transactions
 * @property-read int|null $transactions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InstallmentOrder> $installmentOrders
 * @property-read int|null $installment_orders_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OfficialInvoice> $officialInvoices
 * @property-read int|null $official_invoices_count
 *
 * // Computed Attributes
 * @property-read bool $isPaid
 * @property-read bool $isPendingPayment
 * @property-read bool $isFailedPayment
 * @property-read bool $isRefunded
 * @property-read bool $isPartiallyRefunded
 * @property-read bool $isPending
 * @property-read bool $isProcessing
 * @property-read bool $isShipped
 * @property-read bool $isDelivered
 * @property-read bool $isCancelled
 * @property-read bool $isReturned
 * @property-read bool $isPaidWithInstallment
 * @property-read bool $isPaidOnline
 * @property-read bool $isPaidWithCash
 * @property-read bool $isShippable
 * @property-read float $totalRefunded
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> byVendor(int $vendorId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> byOrderStatus(string $orderStatus)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> byPaymentStatus(string $paymentStatus)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> paid()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> pendingPayment()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> failedPayment()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> pending()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> processing()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> shipped()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> delivered()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> cancelled()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> returned()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> withInstallment()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> byPaymentMethod(string $paymentMethod)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> byDateRange(\Carbon\Carbon $from, \Carbon\Carbon $to)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> search(string $keyword)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order> recent(int $days)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Order extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_number',
        'user_id',
        'vendor_id',
        'payment_method',
        'payment_status',
        'order_status',
        'subtotal',
        'discount_amount',
        'tax_amount',
        'shipping_cost',
        'total_amount',
        'currency',
        'notes',
        'customer_notes',
        'admin_notes',
        'shipping_address_id',
        'billing_address_id',
        'shipped_at',
        'delivered_at',
        'cancelled_at',
        'cancellation_reason',
        'tracking_number',
        'postal_barcode',
        'ip_address',
        'user_agent',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'vendor_id' => 'integer',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'shipping_address_id' => 'integer',
        'billing_address_id' => 'integer',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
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

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function shippingAddress(): BelongsTo
    {
        return $this->belongsTo(UserAddress::class, 'shipping_address_id');
    }

    public function billingAddress(): BelongsTo
    {
        return $this->belongsTo(UserAddress::class, 'billing_address_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function returns(): HasMany
    {
        return $this->hasMany(OrderReturn::class);
    }

    public function factors(): HasMany
    {
        return $this->hasMany(Factor::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function installmentOrders(): HasMany
    {
        return $this->hasMany(InstallmentOrder::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isPendingPayment(): bool
    {
        return $this->payment_status === 'pending';
    }

    public function isFailedPayment(): bool
    {
        return $this->payment_status === 'failed';
    }

    public function isRefunded(): bool
    {
        return $this->payment_status === 'refunded';
    }

    public function isPartiallyRefunded(): bool
    {
        return $this->payment_status === 'partial';
    }

    public function isPending(): bool
    {
        return $this->order_status === 'pending';
    }

    public function isProcessing(): bool
    {
        return $this->order_status === 'processing';
    }

    public function isShipped(): bool
    {
        return $this->order_status === 'shipped';
    }

    public function isDelivered(): bool
    {
        return $this->order_status === 'delivered';
    }

    public function isCancelled(): bool
    {
        return $this->order_status === 'cancelled';
    }

    public function isReturned(): bool
    {
        return $this->order_status === 'returned';
    }

    public function isPaidWithInstallment(): bool
    {
        return $this->payment_method === 'installment';
    }

    public function isPaidOnline(): bool
    {
        return $this->payment_method === 'online';
    }

    public function isPaidWithCash(): bool
    {
        return $this->payment_method === 'cash';
    }

    public function isShippable(): bool
    {
        return $this->order_status !== 'cancelled' && $this->order_status !== 'returned';
    }

    public function getTotalRefundedAttribute(): float
    {
        // This would typically pull from related refund records if they exist
        return 0.00; // Placeholder - would need to implement actual calculation
    }


    /**
     * Detect Related Shipping Method
     */
    public function shippingMethod(): BelongsTo
    {
        return $this->belongsTo(ShippingMethod::class, 'shipping_method_id');
    }


    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByVendor($query, int $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }

    public function scopeByOrderStatus($query, string $orderStatus)
    {
        return $query->where('order_status', $orderStatus);
    }

    public function scopeByPaymentStatus($query, string $paymentStatus)
    {
        return $query->where('payment_status', $paymentStatus);
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopePendingPayment($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function scopeFailedPayment($query)
    {
        return $query->where('payment_status', 'failed');
    }

    public function scopePending($query)
    {
        return $query->where('order_status', 'pending');
    }

    public function scopeProcessing($query)
    {
        return $query->where('order_status', 'processing');
    }

    public function scopeShipped($query)
    {
        return $query->where('order_status', 'shipped');
    }

    public function scopeDelivered($query)
    {
        return $query->where('order_status', 'delivered');
    }

    public function scopeCancelled($query)
    {
        return $query->where('order_status', 'cancelled');
    }

    public function scopeReturned($query)
    {
        return $query->where('order_status', 'returned');
    }

    public function scopeWithInstallment($query)
    {
        return $query->where('payment_method', 'installment');
    }

    public function scopeByPaymentMethod($query, string $paymentMethod)
    {
        return $query->where('payment_method', $paymentMethod);
    }

    public function scopeByDateRange($query, \Carbon\Carbon $from, \Carbon\Carbon $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('order_number', 'ILIKE', "%{$keyword}%")
              ->orWhere('tracking_number', 'ILIKE', "%{$keyword}%")
              ->orWhere('postal_barcode', 'ILIKE', "%{$keyword}%")
              ->orWhere('notes', 'ILIKE', "%{$keyword}%")
              ->orWhere('customer_notes', 'ILIKE', "%{$keyword}%")
              ->orWhere('admin_notes', 'ILIKE', "%{$keyword}%")
              ->orWhere('cancellation_reason', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%")
                           ->orWhere('phone', 'ILIKE', "%{$keyword}%");
              })
              ->orWhereHas('vendor', function ($vendorQuery) use ($keyword) {
                  $vendorQuery->where('shop_name', 'ILIKE', "%{$keyword}%");
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('order')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
