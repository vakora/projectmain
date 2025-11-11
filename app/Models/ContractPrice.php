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
 * ContractPrice Model
 *
 * Database Table: contract_prices
 * Persian Name: قیمت قرارداد
 *
 * @property int $id
 * @property int $user_id
 * @property int $product_id
 * @property string|null $contract_number
 * @property float $unit_price
 * @property int $min_quantity
 * @property int|null $max_quantity
 * @property float|null $discount_percentage
 * @property \Illuminate\Support\Carbon|null $valid_from
 * @property \Illuminate\Support\Carbon|null $valid_until
 * @property string|null $terms
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Product $product
 *
 * // Computed Attributes
 * @property-read bool $isActive
 * @property-read bool $isInactive
 * @property-read bool $isValidNow
 * @property-read bool $isExpired
 * @property-read bool $isValidInFuture
 * @property-read float $discountAmount
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ContractPrice> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ContractPrice> byProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ContractPrice> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ContractPrice> inactive()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ContractPrice> validNow()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ContractPrice> expired()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ContractPrice> byContractNumber(string $number)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ContractPrice> byMinQuantity(int $minQty)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ContractPrice> byMaxQuantity(int $maxQty)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ContractPrice> withDiscount()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ContractPrice> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ContractPrice extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'product_id',
        'contract_number',
        'unit_price',
        'min_quantity',
        'max_quantity',
        'discount_percentage',
        'valid_from',
        'valid_until',
        'terms',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'product_id' => 'integer',
        'unit_price' => 'decimal:2',
        'min_quantity' => 'integer',
        'max_quantity' => 'integer',
        'discount_percentage' => 'decimal:2',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'is_active' => 'boolean',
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

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function isInactive(): bool
    {
        return !$this->is_active;
    }

    public function isValidNow(): bool
    {
        $now = now();
        
        $hasStarted = $this->valid_from ? $this->valid_from->lessThanOrEqualTo($now) : true;
        $hasEnded = $this->valid_until ? $this->valid_until->lessThan($now) : false;
        
        return $this->isActive() && $hasStarted && !$hasEnded;
    }

    public function isExpired(): bool
    {
        return $this->valid_until && $this->valid_until->isPast();
    }

    public function isValidInFuture(): bool
    {
        return $this->valid_from && $this->valid_from->isFuture();
    }

    public function getDiscountAmountAttribute(): float
    {
        if (!$this->discount_percentage) {
            return 0.00;
        }
        
        return round($this->unit_price * ($this->discount_percentage / 100), 2);
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeValidNow($query)
    {
        $now = now();
        return $query->where('is_active', true)
                     ->where(function ($q) use ($now) {
                         $q->whereNull('valid_from')
                           ->orWhere('valid_from', '<=', $now);
                     })
                     ->where(function ($q) use ($now) {
                         $q->whereNull('valid_until')
                           ->orWhere('valid_until', '>', $now);
                     });
    }

    public function scopeExpired($query)
    {
        return $query->whereNotNull('valid_until')
                     ->where('valid_until', '<', now());
    }

    public function scopeByContractNumber($query, string $number)
    {
        return $query->where('contract_number', $number);
    }

    public function scopeByMinQuantity($query, int $minQty)
    {
        return $query->where('min_quantity', $minQty);
    }

    public function scopeByMaxQuantity($query, int $maxQty)
    {
        return $query->where('max_quantity', $maxQty);
    }

    public function scopeWithDiscount($query)
    {
        return $query->whereNotNull('discount_percentage')
                     ->where('discount_percentage', '>', 0);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('contract_number', 'ILIKE', "%{$keyword}%")
              ->orWhere('terms', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%")
                           ->orWhere('company_name', 'ILIKE', "%{$keyword}%");
              })
              ->orWhereHas('product', function ($productQuery) use ($keyword) {
                  $productQuery->where('name', 'ILIKE', "%{$keyword}%")
                              ->orWhere('slug', 'ILIKE', "%{$keyword}%")
                              ->orWhere('sku', 'ILIKE', "%{$keyword}%");
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('contract_price')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}