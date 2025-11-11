<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\{BelongsToMany, HasMany};
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * ShippingMethod Model
 *
 * Database Table: shipping_methods
 * Persian Name: روش ارسال
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string $type
 * @property string $zone_type
 * @property float $base_price
 * @property float $price_per_kg
 * @property float $price_per_km
 * @property float|null $free_shipping_threshold
 * @property bool $has_tax
 * @property string|null $tax_setting_key
 * @property int|null $max_weight
 * @property int|null $max_length
 * @property int|null $max_width
 * @property int|null $max_height
 * @property int|null $estimated_delivery_days_min
 * @property int|null $estimated_delivery_days_max
 * @property array|null $available_delivery_dates
 * @property string|null $carrier
 * @property string|null $tracking_url
 * @property array|null $location_coverage
 * @property array|null $user_groups_config
 * @property array|null $category_config
 * @property bool $is_active
 * @property bool $requires_address
 * @property bool $requires_phone
 * @property int $order
 * @property array|null $settings
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Province[] $provinces
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\City[] $cities
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\UserGroup[] $userGroups
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\ProductCategory[] $productCategories
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Order[] $orders
 *
 * @method static \Illuminate\Database\Eloquent\Builder active()
 * @method static \Illuminate\Database\Eloquent\Builder byType(string $type)
 * @method static \Illuminate\Database\Eloquent\Builder byZoneType(string $zoneType)
 * @method static \Illuminate\Database\Eloquent\Builder forLocation(int $provinceId, ?int $cityId = null)
 * @method static \Illuminate\Database\Eloquent\Builder forUserGroup(int $userGroupId)
 * @method static \Illuminate\Database\Eloquent\Builder forProductCategory(int $categoryId)
 * @method static \Illuminate\Database\Eloquent\Builder ordered()
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ShippingMethod extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'name',
        'description',
        'type',
        'zone_type',
        'base_price',
        'price_per_kg',
        'price_per_km',
        'free_shipping_threshold',
        'has_tax',
        'tax_setting_key',
        'max_weight',
        'max_length',
        'max_width',
        'max_height',
        'estimated_delivery_days_min',
        'estimated_delivery_days_max',
        'available_delivery_dates',
        'carrier',
        'tracking_url',
        'location_coverage',         // JSON field for location configurations
        'user_groups_config',         // JSON field for user group configurations
        'category_config',            // JSON field for category configurations
        'is_active',
        'requires_address',
        'requires_phone',
        'order',
        'settings',
    ];

    protected $casts = [
        // Decimal fields
        'base_price' => 'decimal:2',
        'price_per_kg' => 'decimal:2',
        'price_per_km' => 'decimal:2',
        'free_shipping_threshold' => 'decimal:2',

        // Boolean fields
        'has_tax' => 'boolean',
        'is_active' => 'boolean',
        'requires_address' => 'boolean',
        'requires_phone' => 'boolean',

        // Integer fields
        'max_weight' => 'integer',
        'max_length' => 'integer',
        'max_width' => 'integer',
        'max_height' => 'integer',
        'estimated_delivery_days_min' => 'integer',
        'estimated_delivery_days_max' => 'integer',
        'order' => 'integer',

        // Array/JSON fields
        'available_delivery_dates' => 'array',
        'location_coverage' => 'array',      // Stores province/city configs
        'user_groups_config' => 'array',     // Stores user group discounts
        'category_config' => 'array',        // Stores category adjustments
        'settings' => 'array',

        // Datetime fields
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS (for pivot table management)
    // ========================================

    /**
     * استان‌های تحت پوشش (Pivot Table Relationship)
     * این رابطه فقط برای مدیریت جدول واسط استفاده می‌شود
     */
    public function provinces(): BelongsToMany
    {
        return $this->belongsToMany(Province::class, 'shipping_method_location')
            ->withPivot(['price_adjustment', 'adjustment_type', 'delivery_days_adjustment', 'is_available'])
            ->withTimestamps();
    }

    /**
     * شهرهای تحت پوشش (Pivot Table Relationship)
     */
    public function cities(): BelongsToMany
    {
        return $this->belongsToMany(City::class, 'shipping_method_location')
            ->withPivot(['price_adjustment', 'adjustment_type', 'delivery_days_adjustment', 'is_available'])
            ->withTimestamps();
    }

    /**
     * گروه‌های کاربری مجاز (Pivot Table Relationship)
     */
    public function userGroups(): BelongsToMany
    {
        return $this->belongsToMany(UserGroup::class, 'shipping_method_user_group')
            ->withPivot(['discount_amount', 'discount_type'])
            ->withTimestamps();
    }

    /**
     * دسته‌بندی‌های محصول مجاز (Pivot Table Relationship)
     */
    public function productCategories(): BelongsToMany
    {
        return $this->belongsToMany(ProductCategory::class, 'product_category_shipping_method')
            ->withPivot(['price_adjustment', 'adjustment_type'])
            ->withTimestamps();
    }

    /**
     * سفارشات با این روش ارسال
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'shipping_method_id');
    }

    // ========================================
    // ACCESSORS & MUTATORS (for JSON data)
    // ========================================

    /**
     * دریافت تنظیمات منطقه از JSON
     */
    public function getLocationCoverageAttribute($value): array
    {
        if (is_string($value)) {
            return json_decode($value, true) ?? [];
        }
        return $value ?? [];
    }

    /**
     * ذخیره تنظیمات منطقه به JSON
     */
    public function setLocationCoverageAttribute($value): void
    {
        $this->attributes['location_coverage'] = is_array($value)
            ? json_encode($value)
            : $value;
    }

    /**
     * دریافت تنظیمات گروه‌های کاربری از JSON
     */
    public function getUserGroupsConfigAttribute($value): array
    {
        if (is_string($value)) {
            return json_decode($value, true) ?? [];
        }
        return $value ?? [];
    }

    /**
     * ذخیره تنظیمات گروه‌های کاربری به JSON
     */
    public function setUserGroupsConfigAttribute($value): void
    {
        $this->attributes['user_groups_config'] = is_array($value)
            ? json_encode($value)
            : $value;
    }

    /**
     * دریافت تنظیمات دسته‌بندی از JSON
     */
    public function getCategoryConfigAttribute($value): array
    {
        if (is_string($value)) {
            return json_decode($value, true) ?? [];
        }
        return $value ?? [];
    }

    /**
     * ذخیره تنظیمات دسته‌بندی به JSON
     */
    public function setCategoryConfigAttribute($value): void
    {
        $this->attributes['category_config'] = is_array($value)
            ? json_encode($value)
            : $value;
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    /**
     * محاسبه هزینه ارسال
     */
    public function calculateCost(
        float $weight,
        ?int $provinceId = null,
        ?int $cityId = null,
        ?int $userGroupId = null,
        ?int $productCategoryId = null,
        ?float $distance = null
    ): float {
        $cost = (float) $this->base_price;

        // هزینه براساس وزن
        if ($weight > 0) {
            $cost += ($weight / 1000) * (float) $this->price_per_kg;
        }

        // هزینه براساس مسافت (برای درون شهری)
        if ($distance && $this->zone_type === 'intracity') {
            $cost += $distance * (float) $this->price_per_km;
        }

        // تعدیل قیمت براساس منطقه (از JSON)
        if ($provinceId || $cityId) {
            $locationAdjustment = $this->getLocationPriceAdjustmentFromJson($provinceId, $cityId);
            $cost += $locationAdjustment;
        }

        // تخفیف براساس گروه کاربری (از JSON)
        if ($userGroupId) {
            $groupDiscount = $this->getUserGroupDiscountFromJson($userGroupId);
            $cost -= $groupDiscount;
        }

        // تعدیل براساس دسته‌بندی محصول (از JSON)
        if ($productCategoryId) {
            $categoryAdjustment = $this->getCategoryPriceAdjustmentFromJson($productCategoryId);
            $cost += $categoryAdjustment;
        }

        return max(0, $cost);
    }

    /**
     * محاسبه مالیات ارسال
     */
    public function calculateTax(float $shippingCost): float
    {
        if (!$this->has_tax || !$this->tax_setting_key) {
            return 0;
        }

        $taxRate = Setting::where('name', $this->tax_setting_key)->value('value');
        if (!$taxRate) {
            return 0;
        }

        return ($shippingCost * (float) $taxRate) / 100;
    }

    /**
     * بررسی در دسترس بودن برای منطقه (از JSON)
     */
    public function isAvailableForLocation(?int $provinceId = null, ?int $cityId = null): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $locations = $this->location_coverage ?? [];

        foreach ($locations as $location) {
            // Check city match first (more specific)
            if ($cityId && isset($location['city_id']) && $location['city_id'] == $cityId) {
                return $location['is_available'] ?? true;
            }

            // Then check province match
            if ($provinceId && isset($location['province_id']) && $location['province_id'] == $provinceId) {
                // If no city specified or city is null, this covers whole province
                if (!isset($location['city_id']) || $location['city_id'] === null) {
                    return $location['is_available'] ?? true;
                }
            }
        }

        return false;
    }

    /**
     * بررسی مجاز بودن برای گروه کاربری (از JSON)
     */
    public function isAvailableForUserGroup(int $userGroupId): bool
    {
        $groups = $this->user_groups_config ?? [];

        foreach ($groups as $group) {
            if (isset($group['user_group_id']) && $group['user_group_id'] == $userGroupId) {
                return true;
            }
        }

        return false;
    }

    /**
     * بررسی مجاز بودن برای دسته‌بندی محصول (از JSON)
     */
    public function isAvailableForCategory(int $categoryId): bool
    {
        $categories = $this->category_config ?? [];

        foreach ($categories as $category) {
            if (isset($category['product_category_id']) && $category['product_category_id'] == $categoryId) {
                return true;
            }
        }

        return false;
    }

    /**
     * دریافت تعدیل قیمت منطقه از JSON
     */
    protected function getLocationPriceAdjustmentFromJson(?int $provinceId, ?int $cityId): float
    {
        $locations = $this->location_coverage ?? [];

        foreach ($locations as $location) {
            // City-specific match (highest priority)
            if ($cityId && isset($location['city_id']) && $location['city_id'] == $cityId) {
                return $this->calculateAdjustment(
                    $location['price_adjustment'] ?? 0,
                    $location['adjustment_type'] ?? 'fixed'
                );
            }

            // Province-wide match (if no city specified in config)
            if ($provinceId && isset($location['province_id']) && $location['province_id'] == $provinceId) {
                if (!isset($location['city_id']) || $location['city_id'] === null) {
                    return $this->calculateAdjustment(
                        $location['price_adjustment'] ?? 0,
                        $location['adjustment_type'] ?? 'fixed'
                    );
                }
            }
        }

        return 0;
    }

    /**
     * دریافت تخفیف گروه کاربری از JSON
     */
    protected function getUserGroupDiscountFromJson(int $userGroupId): float
    {
        $groups = $this->user_groups_config ?? [];

        foreach ($groups as $group) {
            if (isset($group['user_group_id']) && $group['user_group_id'] == $userGroupId) {
                return $this->calculateAdjustment(
                    $group['discount_amount'] ?? 0,
                    $group['discount_type'] ?? 'fixed',
                    true
                );
            }
        }

        return 0;
    }

    /**
     * دریافت تعدیل قیمت دسته‌بندی از JSON
     */
    protected function getCategoryPriceAdjustmentFromJson(int $categoryId): float
    {
        $categories = $this->category_config ?? [];

        foreach ($categories as $category) {
            if (isset($category['product_category_id']) && $category['product_category_id'] == $categoryId) {
                return $this->calculateAdjustment(
                    $category['price_adjustment'] ?? 0,
                    $category['adjustment_type'] ?? 'fixed'
                );
            }
        }

        return 0;
    }

    /**
     * محاسبه تعدیل (مبلغ ثابت یا درصدی)
     */
    protected function calculateAdjustment(float $amount, string $type, bool $isDiscount = false): float
    {
        if ($type === 'percentage') {
            $basePrice = (float) $this->base_price;
            $calculated = ($basePrice * $amount) / 100;
            return $isDiscount ? $calculated : $calculated;
        }

        return $amount;
    }

    /**
     * Accessor: Ensure day_name is always present
     */
    protected function availableDeliveryDates(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                // Parse JSON if needed
                if (is_string($value)) {
                    $value = json_decode($value, true);
                }

                // Default day names mapping
                $dayNames = [
                    'saturday' => 'شنبه',
                    'sunday' => 'یکشنبه',
                    'monday' => 'دوشنبه',
                    'tuesday' => 'سه‌شنبه',
                    'wednesday' => 'چهارشنبه',
                    'thursday' => 'پنجشنبه',
                    'friday' => 'جمعه',
                ];

                // If empty or null, return default structure
                if (empty($value)) {
                    $result = [];
                    foreach ($dayNames as $key => $name) {
                        $result[] = [
                            'day_key' => $key,
                            'day_name' => $name,
                            'value' => false,
                        ];
                    }
                    return $result;
                }

                // If already in correct format, ensure day_name exists
                if (isset($value[0]['day_key'])) {
                    return collect($value)->map(function ($item) use ($dayNames) {
                        // Add day_name if missing
                        if (empty($item['day_name']) && isset($item['day_key'])) {
                            $item['day_name'] = $dayNames[$item['day_key']] ?? $item['day_key'];
                        }
                        return $item;
                    })->toArray();
                }

                // Convert from simple object format {"saturday": true} to repeater format
                $result = [];
                foreach ($dayNames as $key => $name) {
                    $result[] = [
                        'day_key' => $key,
                        'day_name' => $name,
                        'value' => $value[$key] ?? false,
                    ];
                }

                return $result;
            },
            set: function ($value) {
                // Ensure value is array
                if (is_string($value)) {
                    $value = json_decode($value, true);
                }

                // Store the complete structure with day_name
                return $value;
            }
        );
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByZoneType($query, string $zoneType)
    {
        return $query->where('zone_type', $zoneType)
            ->orWhere('zone_type', 'both');
    }

    public function scopeForLocation($query, int $provinceId, ?int $cityId = null)
    {
        return $query->where('is_active', true)
            ->where(function ($q) use ($provinceId, $cityId) {
                $q->whereRaw("location_coverage::jsonb @> '[{\"province_id\": " . $provinceId . "}]'::jsonb")
                    ->when($cityId, function ($query) use ($cityId) {
                        $query->orWhereRaw("location_coverage::jsonb @> '[{\"city_id\": " . $cityId . "}]'::jsonb");
                    });
            });
    }

    public function scopeForUserGroup($query, int $userGroupId)
    {
        return $query->whereRaw("user_groups_config::jsonb @> '[{\"user_group_id\": " . $userGroupId . "}]'::jsonb");
    }

    public function scopeForProductCategory($query, int $categoryId)
    {
        return $query->whereRaw("category_config::jsonb @> '[{\"product_category_id\": " . $categoryId . "}]'::jsonb");
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('shipping_method')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
