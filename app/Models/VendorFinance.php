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
 * VendorFinance Model
 *
 * Database Table: vendor_finances
 * Persian Name: مالی فروشنده
 *
 * @property int $id
 * @property int $vendor_id
 * @property string $transaction_type
 * @property float $amount
 * @property float $balance
 * @property int|null $reference_id
 * @property string|null $reference_type
 * @property string|null $description
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $settlement_date
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Vendor $vendor
 *
 * // Computed Attributes
 * @property-read bool $isPending
 * @property-read bool $isCompleted
 * @property-read bool $isCancelled
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorFinance> byVendor(int $vendorId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorFinance> byTransactionType(string $transactionType)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorFinance> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorFinance> pending()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorFinance> completed()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorFinance> cancelled()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorFinance> withReference(string $referenceType, int $referenceId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorFinance> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class VendorFinance extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'vendor_id',
        'transaction_type',
        'amount',
        'balance',
        'reference_id',
        'reference_type',
        'description',
        'status',
        'settlement_date',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'vendor_id' => 'integer',
        'amount' => 'decimal:2',
        'balance' => 'decimal:2',
        'reference_id' => 'integer',
        'settlement_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByVendor($query, int $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }

    public function scopeByTransactionType($query, string $transactionType)
    {
        return $query->where('transaction_type', $transactionType);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeWithReference($query, string $referenceType, int $referenceId)
    {
        return $query->where('reference_type', $referenceType)->where('reference_id', $referenceId);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('transaction_type', 'ILIKE', "%{$keyword}%")
              ->orWhere('description', 'ILIKE', "%{$keyword}%")
              ->orWhere('status', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('vendor_finance')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}