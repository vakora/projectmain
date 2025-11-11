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
 * PriceAlertSubscription Model
 *
 * Database Table: price_alert_subscriptions
 * Persian Name: اشتراک هشدار قیمت
 *
 * @property int $id
 * @property int $user_id
 * @property int $product_id
 * @property float|null $target_price
 * @property string $alert_type
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $notified_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Product $product
 *
 * // Computed Attributes
 * @property-read bool $isActive
 * @property-read bool $isNotified
 * @property-read bool $isPriceDrop
 * @property-read bool $isStockAvailable
 * @property-read bool $isSpecialDiscount
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceAlertSubscription> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceAlertSubscription> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceAlertSubscription> byProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceAlertSubscription> byAlertType(string $alertType)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceAlertSubscription> notified()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceAlertSubscription> notNotified()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PriceAlertSubscription> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class PriceAlertSubscription extends Model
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
        'target_price',
        'alert_type',
        'is_active',
        'notified_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'product_id' => 'integer',
        'target_price' => 'decimal:2',
        'is_active' => 'boolean',
        'notified_at' => 'datetime',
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

    public function isNotified(): bool
    {
        return $this->notified_at !== null;
    }

    public function isPriceDrop(): bool
    {
        return $this->alert_type === 'price_drop';
    }

    public function isStockAvailable(): bool
    {
        return $this->alert_type === 'stock_available';
    }

    public function isSpecialDiscount(): bool
    {
        return $this->alert_type === 'special_discount';
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeByAlertType($query, string $alertType)
    {
        return $query->where('alert_type', $alertType);
    }

    public function scopeNotified($query)
    {
        return $query->whereNotNull('notified_at');
    }

    public function scopeNotNotified($query)
    {
        return $query->whereNull('notified_at');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('alert_type', 'ILIKE', "%{$keyword}%")
              ->orWhere('target_price', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%");
              })
              ->orWhereHas('product', function ($productQuery) use ($keyword) {
                  $productQuery->where('name', 'ILIKE', "%{$keyword}%")
                              ->orWhere('slug', 'ILIKE', "%{$keyword}%");
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('price_alert_subscription')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}