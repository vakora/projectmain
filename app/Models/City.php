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
 * City Model
 *
 * Database Table: cities
 * Persian Name: شهر
 *
 * @property int $id
 * @property int $province_id
 * @property string $name
 * @property string $slug
 * @property string|null $code
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Province $province
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserAddress> $userAddresses
 * @property-read int|null $user_addresses_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VendorWorkingPlace> $vendorWorkingPlaces
 * @property-read int|null $vendor_working_places_count
 *
 * // Computed Attributes
 * @property-read bool $isActive
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\City> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\City> byProvince(int $provinceId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\City> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class City extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'province_id',
        'name',
        'slug',
        'code',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'province_id' => 'integer',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function userAddresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    public function vendorWorkingPlaces(): HasMany
    {
        return $this->hasMany(VendorWorkingPlace::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isActive(): bool
    {
        return $this->is_active;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByProvince($query, int $provinceId)
    {
        return $query->where('province_id', $provinceId);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'ILIKE', "%{$keyword}%")
              ->orWhere('code', 'ILIKE', "%{$keyword}%")
              ->orWhere('slug', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('city')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}