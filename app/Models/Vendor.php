<?php

declare(strict_types=1);

namespace App\Models;

use Filament\Forms\Components\RichEditor\Models\Concerns\InteractsWithRichContent;
use Filament\Forms\Components\RichEditor\Models\Contracts\HasRichContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, BelongsToMany, HasOne};
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Vendor Model
 *
 * Database Table: vendors
 * Persian Name: فروشنده
 *
 * @property int $id
 * @property int $user_id
 * @property string $shop_name
 * @property string $shop_slug
 * @property string|null $shop_description
 * @property string|null $shop_logo
 * @property string|null $shop_banner
 * @property string|null $legal_name
 * @property string|null $registration_number
 * @property string|null $economic_code
 * @property string|null $national_id
 * @property bool $shahkar_verified
 * @property \Illuminate\Support\Carbon|null $shahkar_verification_date
 * @property string $status
 * @property float $commission_rate
 * @property float $rating
 * @property float $total_sales
 * @property int $total_orders
 * @property array|null $working_hours
 * @property bool $is_featured
 * @property \Illuminate\Support\Carbon|null $approval_date
 * @property int|null $approved_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * // Relationships
 * @property-read \App\Models\User $user
 * @property-read \App\Models\User|null $approvedBy
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VendorWorkingPlace> $workingPlaces
 * @property-read int|null $working_places_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VendorFinance> $finances
 * @property-read int|null $finances_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VendorRating> $ratings
 * @property-read int|null $ratings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product> $products
 * @property-read int|null $products_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Order> $orders
 * @property-read int|null $orders_count
 *
 * // Computed Attributes
 * @property-read bool $shahkarVerified
 * @property-read bool $isFeatured
 * @property-read bool $isActive
 * @property-read bool $isPending
 * @property-read bool $isApproved
 * @property-read bool $isRejected
 * @property-read bool $isSuspended
 * @property-read bool $isBlocked
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Vendor> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Vendor> pending()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Vendor> approved()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Vendor> rejected()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Vendor> suspended()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Vendor> blocked()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Vendor> featured()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Vendor> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Vendor> shahkarVerified()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Vendor> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Vendor extends Model implements  HasRichContent, HasMedia
{
    use HasFactory, LogsActivity, SoftDeletes,  InteractsWithRichContent, InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'shop_name',
        'shop_slug',
        'shop_description',
        'legal_name',
        'registration_number',
        'economic_code',
        'national_id',
        'shahkar_verified',
        'shahkar_verification_date',
        'status',
        'commission_rate',
        'rating',
        'total_sales',
        'total_orders',
        'working_hours',
        'is_featured',
        'approval_date',
        'approved_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'shahkar_verified' => 'boolean',
        'shahkar_verification_date' => 'datetime',
        'commission_rate' => 'decimal:2',
        'rating' => 'decimal:2',
        'total_sales' => 'decimal:2',
        'total_orders' => 'integer',
        'working_hours' => 'array',
        'is_featured' => 'boolean',
        'approval_date' => 'datetime',
        'approved_by' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];


    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function workingPlaces(): HasMany
    {
        return $this->hasMany(VendorWorkingPlace::class);
    }

    public function finances(): HasMany
    {
        return $this->hasMany(VendorFinance::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(VendorRating::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function shahkarVerified(): bool
    {
        return $this->shahkar_verified;
    }

    public function isFeatured(): bool
    {
        return $this->is_featured;
    }

    public function isActive(): bool
    {
        return $this->status === 'approved';
    }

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

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function isBlocked(): bool
    {
        return $this->status === 'blocked';
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('status', 'approved');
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

    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }

    public function scopeBlocked($query)
    {
        return $query->where('status', 'blocked');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeShahkarVerified($query)
    {
        return $query->where('shahkar_verified', true);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('shop_name', 'ILIKE', "%{$keyword}%")
              ->orWhere('shop_slug', 'ILIKE', "%{$keyword}%")
              ->orWhere('shop_description', 'ILIKE', "%{$keyword}%")
              ->orWhere('legal_name', 'ILIKE', "%{$keyword}%")
              ->orWhere('registration_number', 'ILIKE', "%{$keyword}%")
              ->orWhere('economic_code', 'ILIKE', "%{$keyword}%")
              ->orWhere('national_id', 'ILIKE', "%{$keyword}%")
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
            ->useLogName('vendor')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
