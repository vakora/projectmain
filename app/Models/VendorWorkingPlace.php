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
 * VendorWorkingPlace Model
 *
 * Database Table: vendor_working_places
 * Persian Name: محل کار فروشنده
 *
 * @property int $id
 * @property int $vendor_id
 * @property string|null $name
 * @property int $province_id
 * @property int $city_id
 * @property string $address
 * @property string|null $postal_code
 * @property string|null $phone
 * @property bool $is_main
 * @property float|null $latitude
 * @property float|null $longitude
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Vendor $vendor
 * @property-read \App\Models\Province $province
 * @property-read \App\Models\City $city
 *
 * // Computed Attributes
 * @property-read bool $isMain
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorWorkingPlace> byVendor(int $vendorId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorWorkingPlace> byProvince(int $provinceId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorWorkingPlace> byCity(int $cityId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorWorkingPlace> isMain()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\VendorWorkingPlace> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class VendorWorkingPlace extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'vendor_id',
        'name',
        'province_id',
        'city_id',
        'address',
        'postal_code',
        'phone',
        'is_main',
        'latitude',
        'longitude',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'vendor_id' => 'integer',
        'province_id' => 'integer',
        'city_id' => 'integer',
        'is_main' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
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

    public function isMain(): bool
    {
        return $this->is_main;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByVendor($query, int $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }

    public function scopeByProvince($query, int $provinceId)
    {
        return $query->where('province_id', $provinceId);
    }

    public function scopeByCity($query, int $cityId)
    {
        return $query->where('city_id', $cityId);
    }

    public function scopeIsMain($query)
    {
        return $query->where('is_main', true);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'ILIKE', "%{$keyword}%")
              ->orWhere('address', 'ILIKE', "%{$keyword}%")
              ->orWhere('postal_code', 'ILIKE', "%{$keyword}%")
              ->orWhere('phone', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('vendor_working_place')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}