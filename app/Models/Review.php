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
 * Review Model
 *
 * Database Table: reviews
 * Persian Name: نظر
 *
 * @property int $id
 * @property int $product_id
 * @property int $user_id
 * @property int|null $order_id
 * @property int|null $rating
 * @property string|null $title
 * @property string|null $comment
 * @property string|null $advantages
 * @property string|null $disadvantages
 * @property array|null $images
 * @property bool $is_verified_purchase
 * @property bool $is_approved
 * @property int $helpful_count
 * @property int $not_helpful_count
 * @property string|null $vendor_reply
 * @property \Illuminate\Support\Carbon|null $vendor_replied_at
 * @property int|null $approved_by
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Product $product
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Order|null $order
 * @property-read \App\Models\User|null $approvedBy
 *
 * // Computed Attributes
 * @property-read bool $isApproved
 * @property-read bool $isPendingApproval
 * @property-read bool $isVerifiedPurchase
 * @property-read bool $hasVendorReply
 * @property-read int $netHelpfulCount
 * @property-read float $helpfulPercentage
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review> approved()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review> pendingApproval()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review> byProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review> byOrder(int $orderId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review> byRating(int $rating)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review> verifiedPurchase()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review> withVendorReply()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review> helpful(int $minCount)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Review> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Review extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'user_id',
        'order_id',
        'rating',
        'title',
        'comment',
        'advantages',
        'disadvantages',
        'images',
        'is_verified_purchase',
        'is_approved',
        'helpful_count',
        'not_helpful_count',
        'vendor_reply',
        'vendor_replied_at',
        'approved_by',
        'approved_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'product_id' => 'integer',
        'user_id' => 'integer',
        'order_id' => 'integer',
        'rating' => 'integer',
        'is_verified_purchase' => 'boolean',
        'is_approved' => 'boolean',
        'helpful_count' => 'integer',
        'not_helpful_count' => 'integer',
        'images' => 'array',
        'vendor_replied_at' => 'datetime',
        'approved_by' => 'integer',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isApproved(): bool
    {
        return $this->is_approved;
    }

    public function isPendingApproval(): bool
    {
        return !$this->is_approved;
    }

    public function isVerifiedPurchase(): bool
    {
        return $this->is_verified_purchase;
    }

    public function hasVendorReply(): bool
    {
        return !empty($this->vendor_reply);
    }

    public function getNetHelpfulCountAttribute(): int
    {
        return $this->helpful_count - $this->not_helpful_count;
    }

    public function getHelpfulPercentageAttribute(): float
    {
        $total = $this->helpful_count + $this->not_helpful_count;
        return $total > 0 ? round(($this->helpful_count / $total) * 100, 2) : 0.0;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopePendingApproval($query)
    {
        return $query->where('is_approved', false);
    }

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByOrder($query, int $orderId)
    {
        return $query->where('order_id', $orderId);
    }

    public function scopeByRating($query, int $rating)
    {
        return $query->where('rating', $rating);
    }

    public function scopeVerifiedPurchase($query)
    {
        return $query->where('is_verified_purchase', true);
    }

    public function scopeWithVendorReply($query)
    {
        return $query->whereNotNull('vendor_reply');
    }

    public function scopeHelpful($query, int $minCount)
    {
        return $query->where('helpful_count', '>=', $minCount);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'ILIKE', "%{$keyword}%")
              ->orWhere('comment', 'ILIKE', "%{$keyword}%")
              ->orWhere('advantages', 'ILIKE', "%{$keyword}%")
              ->orWhere('disadvantages', 'ILIKE', "%{$keyword}%")
              ->orWhere('vendor_reply', 'ILIKE', "%{$keyword}%")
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
            ->useLogName('review')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}