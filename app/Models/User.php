<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasPermissions;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, BelongsToMany, HasOne};
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

use Filament\Panel;
/**
 * User Model
 *
 * Database Table: users
 * Persian Name: کاربر
 *
 * @property int $id
 * @property string|null $username
 * @property string $email
 * @property string $phone
 * @property string $password
 * @property string|null $national_code
 * @property string $user_type
 * @property string $status
 * @property string|null $first_name
 * @property string|null $last_name
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property \Illuminate\Support\Carbon|null $phone_verified_at
 * @property bool $is_legal_user
 * @property string|null $legal_verification_status
 * @property bool $shahkar_verified
 * @property \Illuminate\Support\Carbon|null $shahkar_verification_date
 * @property float|null $purchase_limit
 * @property string|null $avatar
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $last_login_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * // Relationships
 * @property-read \App\Models\UserProfile|null $profile
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserAddress> $addresses
 * @property-read int|null $addresses_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\LegalRequest> $legalRequest
 * @property-read int|null $legal_request_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserGroup> $groups
 * @property-read int|null $groups_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Vendor> $vendors
 * @property-read int|null $vendors_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Order> $orders
 * @property-read int|null $orders_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Review> $reviews
 * @property-read int|null $reviews_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Comment> $comments
 * @property-read int|null $comments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Ticket> $tickets
 * @property-read int|null $tickets_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Transaction> $transactions
 * @property-read int|null $transactions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ActivityLog> $activityLogs
 * @property-read int|null $activity_logs_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketMessage> $ticketMessages
 * @property-read int|null $ticket_messages_count
 * @property-read \App\Models\InstallmentCredit|null $installmentCredit
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InstallmentOrder> $installmentOrders
 * @property-read int|null $installment_orders_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PriceAlertSubscription> $priceAlertSubscriptions
 * @property-read int|null $price_alert_subscriptions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderReturn> $orderReturns
 * @property-read int|null $order_returns_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Cart> $carts
 * @property-read int|null $carts_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Wishlist> $wishlists
 * @property-read int|null $wishlists_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PointTransaction> $pointTransactions
 * @property-read int|null $point_transactions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PointRule> $pointRules
 * @property-read int|null $point_rules_count
 *
 * // Computed Attributes
 * @property-read bool $is_active
 * @property-read bool $is_banned
 * @property-read bool $is_vendor
 * @property-read bool $is_customer
 * @property-read bool $is_admin
 * @property-read bool $is_legal_customer
 * @property-read string $full_name
 * @property-read string $name
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User> byType(string $userType)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User> verified()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class User extends Authenticatable implements FilamentUser, HasMedia
{
    use HasApiTokens, HasFactory, Notifiable, LogsActivity, SoftDeletes, InteractsWithMedia,
        HasPermissions;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'phone',
        'password',
        'national_code',
        'user_type',
        'status',
        'email_verified_at',
        'phone_verified_at',
        'is_legal_user',
        'legal_verification_status',
        'shahkar_verified',
        'shahkar_verification_date',
        'purchase_limit',
        'avatar',
        'remember_token',
        'last_login_at',
        'first_name',
        'last_name',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'shahkar_verified' => 'boolean',
        'shahkar_verification_date' => 'datetime',
        'is_legal_user' => 'boolean',
        'purchase_limit' => 'decimal:2',
        'last_login_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'first_name' => 'string',
        'last_name' => 'string',
    ];


    /**
     * Register media collections
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('user_uploads')
            ->useDisk('public');

    }

    /**
     * Register media conversions
     */
    public function registerMediaConversions(?\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    {
        $this->addMediaConversion('thumbnail')
            ->width(200)
            ->height(200)
            ->sharpen(10)
            ->performOnCollections('user_uploads', 'avatars');
    }


    public function canAccessPanel(Panel $panel): bool
    {
       return true;
    }

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    public function legalRequest(): HasOne
    {
        return $this->hasOne(LegalRequest::class, 'user_id');
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(UserGroup::class, 'user_group_user');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    public function vendor(): HasOne
    {
        return $this->hasOne(Vendor::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }


    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'causer_id');
    }

    public function ticketMessages(): HasMany
    {
        return $this->hasMany(TicketMessage::class);
    }

    public function installmentCredit(): HasOne
    {
        return $this->hasOne(InstallmentCredit::class);
    }

    public function installmentOrders(): HasMany
    {
        return $this->hasMany(InstallmentOrder::class);
    }

    public function priceAlertSubscriptions(): HasMany
    {
        return $this->hasMany(PriceAlertSubscription::class);
    }

    public function orderReturns(): HasMany
    {
        return $this->hasMany(OrderReturn::class);
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function pointTransactions(): HasMany
    {
        return $this->hasMany(PointTransaction::class, 'user_id');
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isBanned(): bool
    {
        return $this->status === 'banned';
    }

    public function isVendor(): bool
    {
        return $this->user_type === 'vendor';
    }

    public function isCustomer(): bool
    {
        return $this->user_type === 'customer';
    }

    public function isAdmin(): bool
    {
        return $this->user_type === 'admin';
    }

    public function isLegalCustomer(): bool
    {
        return $this->user_type === 'legal_customer';
    }

    public function isVerified(): bool
    {
        return !is_null($this->email_verified_at) && !is_null($this->phone_verified_at);
    }

    /**
     * Get the user's full name attribute.
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        $firstName = $this->first_name ?? '';
        $lastName = $this->last_name ?? '';

        return trim($firstName . ' ' . $lastName);
    }

    /**
     * Get the name for the user model (required for Filament).
     *
     * @return string
     */
    public function getNameAttribute(): string
    {
        return $this->full_name;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByType($query, string $userType)
    {
        return $query->where('user_type', $userType);
    }

    public function scopeVerified($query)
    {
        return $query->whereNotNull('email_verified_at')->whereNotNull('phone_verified_at');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('username', 'ILIKE', "%{$keyword}%")
              ->orWhere('email', 'ILIKE', "%{$keyword}%")
              ->orWhere('phone', 'ILIKE', "%{$keyword}%")
              ->orWhere('national_code', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('user')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
