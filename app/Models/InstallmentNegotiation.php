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
 * InstallmentNegotiation Model
 *
 * Database Table: installment_negotiations
 * Persian Name: مذاکره اقساطی
 *
 * @property int $id
 * @property int $installment_order_id
 * @property int $user_id
 * @property string $request_type
 * @property string|null $current_status
 * @property array|null $requested_terms
 * @property string|null $reason
 * @property string $status
 * @property string|null $admin_response
 * @property int|null $handled_by
 * @property \Illuminate\Support\Carbon|null $handled_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\InstallmentOrder $installmentOrder
 * @property-read \App\Models\User $user
 * @property-read \App\Models\User|null $handledBy
 *
 * // Computed Attributes
 * @property-read bool $isPending
 * @property-read bool $isApproved
 * @property-read bool $isRejected
 * @property-read bool $isExtensionRequest
 * @property-read bool $isRestructureRequest
 * @property-read bool $isSettlementRequest
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentNegotiation> byInstallmentOrder(int $orderId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentNegotiation> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentNegotiation> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentNegotiation> pending()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentNegotiation> approved()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentNegotiation> rejected()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentNegotiation> byRequestType(string $requestType)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentNegotiation> extensionRequest()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentNegotiation> restructureRequest()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentNegotiation> settlementRequest()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentNegotiation> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class InstallmentNegotiation extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'installment_order_id',
        'user_id',
        'request_type',
        'current_status',
        'requested_terms',
        'reason',
        'status',
        'admin_response',
        'handled_by',
        'handled_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'installment_order_id' => 'integer',
        'user_id' => 'integer',
        'requested_terms' => 'array',
        'handled_by' => 'integer',
        'handled_at' => 'datetime',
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isExtensionRequest(): bool
    {
        return $this->request_type === 'extension';
    }

    public function isRestructureRequest(): bool
    {
        return $this->request_type === 'restructure';
    }

    public function isSettlementRequest(): bool
    {
        return $this->request_type === 'settlement';
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByInstallmentOrder($query, int $orderId)
    {
        return $query->where('installment_order_id', $orderId);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeByRequestType($query, string $requestType)
    {
        return $query->where('request_type', $requestType);
    }

    public function scopeExtensionRequest($query)
    {
        return $query->where('request_type', 'extension');
    }

    public function scopeRestructureRequest($query)
    {
        return $query->where('request_type', 'restructure');
    }

    public function scopeSettlementRequest($query)
    {
        return $query->where('request_type', 'settlement');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('request_type', 'ILIKE', "%{$keyword}%")
              ->orWhere('current_status', 'ILIKE', "%{$keyword}%")
              ->orWhere('reason', 'ILIKE', "%{$keyword}%")
              ->orWhere('status', 'ILIKE', "%{$keyword}%")
              ->orWhere('admin_response', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%");
              })
              ->orWhereHas('installmentOrder', function ($orderQuery) use ($keyword) {
                  $orderQuery->whereHas('order', function ($orderSubQuery) use ($keyword) {
                      $orderSubQuery->where('order_number', 'ILIKE', "%{$keyword}%");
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
            ->useLogName('installment_negotiation')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}