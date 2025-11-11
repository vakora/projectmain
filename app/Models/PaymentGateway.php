<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * PaymentGateway Model
 *
 * Database Table: payment_gateways
 * Persian Name: درگاه پرداخت
 *
 * @property int $id
 * @property string $name نام درگاه
 * @property string $provider شناسه سرویس (zarinpal, digipay, etc.)
 * @property array|null $config تنظیمات اختصاصی درگاه
 * @property bool $is_active وضعیت فعال
 * @property bool $is_default درگاه پیش‌فرض
 * @property string|null $logo لوگو
 * @property string|null $description توضیحات
 * @property int $sort_order ترتیب نمایش
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Transaction> $transactions
 * @property-read int|null $transactions_count
 * @property-read string $provider_name نام سرویس دهنده
 * @property-read bool $is_installment آیا درگاه اقساطی است
 *
 * @method static \Illuminate\Database\Eloquent\Builder active()
 * @method static \Illuminate\Database\Eloquent\Builder default()
 * @method static \Illuminate\Database\Eloquent\Builder byProvider(string $provider)
 */
class PaymentGateway extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'provider',
        'config',
        'is_active',
        'is_default',
        'is_installment',
        'logo',
        'description',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'is_installment' => 'boolean',
        'config' => 'array',
        'sort_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $attributes = [
        'is_active' => true,
        'is_installment' => false,
        'is_default' => false,
        'sort_order' => 0,
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'payment_gateway_id');
    }

    // ========================================
    // ACCESSORS & MUTATORS
    // ========================================

    /**
     * Get the provider service instance
     */
    public function getServiceAttribute()
    {
        return app('payment.factory')->make($this->provider, $this->config ?? []);
    }

    /**
     * Get provider display name
     */
    public function getProviderNameAttribute(): string
    {
        $providers = self::getAvailableProviders();
        return $providers[$this->provider] ?? $this->provider;
    }

    /**
     * Check if this is an installment gateway
     */
    public function getIsInstallmentAttribute(): bool
    {
        return str_contains(strtolower($this->provider), 'installment')
            || str_contains(strtolower($this->provider), 'azki');
    }

    // ========================================
    // BUSINESS LOGIC
    // ========================================

    /**
     * Check if gateway is active
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    /**
     * Check if gateway is installment
     */
    public function isInstallment(): bool
    {
        return $this->is_installment === true;
    }

    /**
     * Check if gateway is default
     */
    public function isDefault(): bool
    {
        return $this->is_default === true;
    }

    /**
     * Get configuration value
     */
    public function getConfig(string $key, $default = null)
    {
        return data_get($this->config, $key, $default);
    }

    /**
     * Set configuration value
     */
    public function setConfig(string $key, $value): void
    {
        $config = $this->config ?? [];
        data_set($config, $key, $value);
        $this->config = $config;
    }

    /**
     * Get all available payment providers from services directory
     */
    public static function getAvailableProviders(): array
    {
        $providers = [];
        $servicesPath = app_path('Services/Payment');

        if (!is_dir($servicesPath)) {
            return $providers;
        }

        $files = glob($servicesPath . '/*Gateway.php');

        foreach ($files as $file) {
            $className = basename($file, '.php');
            $fullClassName = "App\\Services\\Payment\\{$className}";

            if (class_exists($fullClassName)) {
                try {
                    $instance = app($fullClassName, ['config' => []]);
                    $providerKey = $instance->getProviderKey();
                    $providers[$providerKey] = $instance->getProviderName();
                } catch (\Exception $e) {
                    continue;
                }
            }
        }

        return $providers;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeByProvider($query, string $provider)
    {
        return $query->where('provider', $provider);
    }

    public function scopeInstallment($query)
    {
        return $query->where('provider', 'LIKE', '%installment%')
            ->orWhere('provider', 'LIKE', '%azki%');
    }

    // ========================================
    // EVENTS
    // ========================================

    protected static function booted(): void
    {
        // Ensure only one default gateway
        static::saving(function (PaymentGateway $gateway) {
            if ($gateway->is_default) {
                self::where('id', '!=', $gateway->id)
                    ->where('is_default', true)
                    ->update(['is_default' => false]);
            }
        });
    }

    // ========================================
    // ACTIVITY LOG
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('payment_gateway')
            ->logOnlyDirty()
            ->logOnly([
                'name',
                'provider',
                'is_active',
                'is_default',
                'sort_order',
            ])
            ->dontSubmitEmptyLogs();
    }
}
