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
 * ProformaInvoice Model
 *
 * Database Table: proforma_invoices
 * Persian Name: پیش‌فاکتور
 *
 * @property int $id
 * @property string $invoice_number
 * @property int $user_id
 * @property string $status
 * @property float $subtotal
 * @property float $tax_amount
 * @property float $discount_amount
 * @property float $total_amount
 * @property \Illuminate\Support\Carbon|null $valid_until
 * @property string|null $notes
 * @property int|null $converted_order_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Order|null $convertedOrder
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProformaInvoiceItem> $items
 * @property-read int|null $items_count
 *
 * // Computed Attributes
 * @property-read bool $isDraft
 * @property-read bool $isSent
 * @property-read bool $isAccepted
 * @property-read bool $isConvertedToOrder
 * @property-read bool $isValidNow
 * @property-read bool $isExpired
 * @property-read bool $hasItems
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoice> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoice> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoice> draft()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoice> sent()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoice> accepted()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoice> convertedToOrder()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoice> validNow()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoice> expired()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoice> byInvoiceNumber(string $number)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoice> byDateRange(\Carbon\Carbon $from, \Carbon\Carbon $to)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoice> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ProformaInvoice extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_number',
        'user_id',
        'status',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'valid_until',
        'notes',
        'converted_order_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'converted_order_id' => 'integer',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'valid_until' => 'datetime',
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

    public function convertedOrder(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'converted_order_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProformaInvoiceItem::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isSent(): bool
    {
        return $this->status === 'sent';
    }

    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }

    public function isConvertedToOrder(): bool
    {
        return $this->status === 'converted_to_order';
    }

    public function isValidNow(): bool
    {
        $now = now();
        
        $hasExpired = $this->valid_until ? $this->valid_until->lessThan($now) : false;
        
        return !$hasExpired;
    }

    public function isExpired(): bool
    {
        return $this->valid_until && $this->valid_until->isPast();
    }

    public function hasItems(): bool
    {
        return $this->items()->count() > 0;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeConvertedToOrder($query)
    {
        return $query->where('status', 'converted_to_order');
    }

    public function scopeValidNow($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('valid_until')
              ->orWhere('valid_until', '>', now());
        });
    }

    public function scopeExpired($query)
    {
        return $query->whereNotNull('valid_until')
                     ->where('valid_until', '<', now());
    }

    public function scopeByInvoiceNumber($query, string $number)
    {
        return $query->where('invoice_number', $number);
    }

    public function scopeByDateRange($query, \Carbon\Carbon $from, \Carbon\Carbon $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('invoice_number', 'ILIKE', "%{$keyword}%")
              ->orWhere('notes', 'ILIKE', "%{$keyword}%")
              ->orWhere('status', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%")
                           ->orWhere('company_name', 'ILIKE', "%{$keyword}%");
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('proforma_invoice')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}