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
 * VendorRating Model
 *
 * Database Table: vendor_ratings
 * Persian Name: امتیاز فروشنده
 *
 * @property int $id
 * @property int $vendor_id
 * @property int $order_id
 * @property int $user_id
 * @property int|null $shipping_rating
 * @property int|null $sales_rating
 * @property float|null $overall_rating
 * @property string|null $comment
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Vendor $vendor
 * @property-read \App\Models\Order $order
 * @property-read \App\Models\User $user
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorRating> byVendor(int $vendorId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorRating> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorRating> byOrder(int $orderId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorRating> withMinimumRating(int $minRating)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorRating> withMaximumRating(int $maxRating)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorRating> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class VendorRating extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'vendor_id',
        'order_id',
        'user_id',
        'shipping_rating',
        'sales_rating',
        'overall_rating',
        'comment',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'vendor_id' => 'integer',
        'order_id' => 'integer',
        'user_id' => 'integer',
        'shipping_rating' => 'integer',
        'sales_rating' => 'integer',
        'overall_rating' => 'decimal:2',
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

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByVendor($query, int $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByOrder($query, int $orderId)
    {
        return $query->where('order_id', $orderId);
    }

    public function scopeWithMinimumRating($query, int $minRating)
    {
        return $query->where('overall_rating', '>=', $minRating);
    }

    public function scopeWithMaximumRating($query, int $maxRating)
    {
        return $query->where('overall_rating', '<=', $maxRating);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('comment', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%");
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
            ->useLogName('vendor_rating')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}