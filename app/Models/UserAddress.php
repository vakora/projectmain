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
 * UserAddress Model
 *
 * Database Table: user_addresses
 * Persian Name: آدرس کاربر
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $title
 * @property int $province_id
 * @property int $city_id
 * @property string|null $postal_code
 * @property string $address
 * @property float|null $latitude
 * @property float|null $longitude
 * @property bool $is_default
 * @property string|null $recipient_name
 * @property string|null $recipient_phone
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Province $province
 * @property-read \App\Models\City $city
 *
 * // Computed Attributes
 * @property-read bool $isDefault
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\UserAddress> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\UserAddress> byProvince(int $provinceId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\UserAddress> byCity(int $cityId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\UserAddress> isDefault()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\UserAddress> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class UserAddress extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'province_id',
        'city_id',
        'postal_code',
        'address',
        'latitude',
        'longitude',
        'is_default',
        'recipient_name',
        'recipient_phone',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'province_id' => 'integer',
        'city_id' => 'integer',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_default' => 'boolean',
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

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isDefault(): bool
    {
        return $this->is_default;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByProvince($query, int $provinceId)
    {
        return $query->where('province_id', $provinceId);
    }

    public function scopeByCity($query, int $cityId)
    {
        return $query->where('city_id', $cityId);
    }

    public function scopeIsDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'ILIKE', "%{$keyword}%")
              ->orWhere('address', 'ILIKE', "%{$keyword}%")
              ->orWhere('postal_code', 'ILIKE', "%{$keyword}%")
              ->orWhere('recipient_name', 'ILIKE', "%{$keyword}%")
              ->orWhere('recipient_phone', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('user_address')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}