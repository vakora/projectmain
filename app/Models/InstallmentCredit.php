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
 * InstallmentCredit Model
 *
 * Database Table: installment_credits
 * Persian Name: اعتبار اقساطی
 *
 * @property int $id
 * @property int $user_id
 * @property float $total_credit_limit
 * @property float $used_credit
 * @property float $available_credit
 * @property string $credit_status
 * @property string|null $national_code
 * @property string|null $verification_code
 * @property string $verification_status
 * @property \Illuminate\Support\Carbon|null $verification_date
 * @property int|null $verified_by
 * @property array|null $documents
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\User $user
 * @property-read \App\Models\User|null $verifiedBy
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InstallmentOrder> $installmentOrders
 * @property-read int|null $installment_orders_count
 *
 * // Computed Attributes
 * @property-read bool $isActive
 * @property-read bool $isSuspended
 * @property-read bool $isRevoked
 * @property-read bool $isPendingVerification
 * @property-read bool $isApprovedVerification
 * @property-read bool $isRejectedVerification
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentCredit> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentCredit> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentCredit> suspended()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentCredit> revoked()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentCredit> byVerificationStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentCredit> pendingVerification()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentCredit> approvedVerification()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentCredit> rejectedVerification()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentCredit> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class InstallmentCredit extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'total_credit_limit',
        'used_credit',
        'available_credit',
        'credit_status',
        'national_code',
        'verification_code',
        'verification_status',
        'verification_date',
        'verified_by',
        'documents',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'total_credit_limit' => 'decimal:2',
        'used_credit' => 'decimal:2',
        'available_credit' => 'decimal:2',
        'verification_date' => 'datetime',
        'verified_by' => 'integer',
        'documents' => 'array',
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

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function installmentOrders(): HasMany
    {
        return $this->hasMany(InstallmentOrder::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isActive(): bool
    {
        return $this->credit_status === 'active';
    }

    public function isSuspended(): bool
    {
        return $this->credit_status === 'suspended';
    }

    public function isRevoked(): bool
    {
        return $this->credit_status === 'revoked';
    }

    public function isPendingVerification(): bool
    {
        return $this->verification_status === 'pending';
    }

    public function isApprovedVerification(): bool
    {
        return $this->verification_status === 'approved';
    }

    public function isRejectedVerification(): bool
    {
        return $this->verification_status === 'rejected';
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeActive($query)
    {
        return $query->where('credit_status', 'active');
    }

    public function scopeSuspended($query)
    {
        return $query->where('credit_status', 'suspended');
    }

    public function scopeRevoked($query)
    {
        return $query->where('credit_status', 'revoked');
    }

    public function scopeByVerificationStatus($query, string $status)
    {
        return $query->where('verification_status', $status);
    }

    public function scopePendingVerification($query)
    {
        return $query->where('verification_status', 'pending');
    }

    public function scopeApprovedVerification($query)
    {
        return $query->where('verification_status', 'approved');
    }

    public function scopeRejectedVerification($query)
    {
        return $query->where('verification_status', 'rejected');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('national_code', 'ILIKE', "%{$keyword}%")
              ->orWhere('verification_code', 'ILIKE', "%{$keyword}%")
              ->orWhere('credit_status', 'ILIKE', "%{$keyword}%")
              ->orWhere('verification_status', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%")
                           ->orWhere('phone', 'ILIKE', "%{$keyword}%");
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('installment_credit')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}