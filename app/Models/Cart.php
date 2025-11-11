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
 * Cart Model
 *
 * Database Table: carts
 * Persian Name: سبد خرید
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $session_id
 * @property string $cart_type
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CartItem> $items
 * @property-read int|null $items_count
 *
 * // Computed Attributes
 * @property-read bool $isCurrentType
 * @property-read bool $isFutureType
 * @property-read bool $isForGuestUser
 * @property-read bool $isForRegisteredUser
 * @property-read int $itemsCount
 * @property-read float $totalPrice
 * @property-read float $totalDiscount
 * @property-read float $totalTax
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Cart> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Cart> bySession(string $sessionId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Cart> currentType()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Cart> futureType()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Cart> forGuest()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Cart> forRegisteredUser()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Cart> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Cart extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'session_id',
        'cart_type',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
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

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isCurrentType(): bool
    {
        return $this->cart_type === 'current';
    }

    public function isFutureType(): bool
    {
        return $this->cart_type === 'future';
    }

    public function isForGuestUser(): bool
    {
        return $this->user_id === null && !empty($this->session_id);
    }

    public function isForRegisteredUser(): bool
    {
        return $this->user_id !== null;
    }

    public function getItemsCountAttribute(): int
    {
        return $this->items()->count();
    }

    public function getTotalPriceAttribute(): float
    {
        return $this->items->sum(function ($item) {
            return $item->quantity * $item->price_snapshot;
        });
    }

    public function getTotalDiscountAttribute(): float
    {
        // Implementation would depend on specific discount calculation logic
        return 0.00;
    }

    public function getTotalTaxAttribute(): float
    {
        // Implementation would depend on specific tax calculation logic
        return 0.00;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeBySession($query, string $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    public function scopeCurrentType($query)
    {
        return $query->where('cart_type', 'current');
    }

    public function scopeFutureType($query)
    {
        return $query->where('cart_type', 'future');
    }

    public function scopeForGuest($query)
    {
        return $query->whereNull('user_id');
    }

    public function scopeForRegisteredUser($query)
    {
        return $query->whereNotNull('user_id');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('session_id', 'ILIKE', "%{$keyword}%")
              ->orWhere('cart_type', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%");
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('cart')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}