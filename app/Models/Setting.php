<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'is_public',
        'description',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'value' => 'array', // این خط را اضافه کنید
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isPublic(): bool
    {
        return $this->is_public;
    }

    public function getDecodedValueAttribute()
    {
        $value = $this->attributes['value'] ?? null;

        if (!$value) {
            return null;
        }

        // اگر از cast استفاده می‌کنیم، Laravel خودکار decode می‌کند
        if (is_array($value)) {
            return $value;
        }

        // برای backward compatibility
        if ($this->type === 'json' && is_string($value)) {
            return json_decode($value, true);
        } elseif ($this->type === 'boolean') {
            return $value === 'true' || $value === '1' || $value === true;
        } elseif ($this->type === 'number') {
            return is_numeric($value) ? (strpos($value, '.') !== false ? (float)$value : (int)$value) : $value;
        }

        return $value;
    }

    // ========================================
    // STATIC HELPER METHODS
    // ========================================

    /**
     * دریافت یک تنظیم خاص
     */
    public static function get(string $key, $default = null)
    {
        return Cache::remember("setting_{$key}", 3600, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->decoded_value : $default;
        });
    }

    /**
     * ذخیره یک تنظیم
     */
    public static function set(string $key, $value, string $group = 'general', string $type = 'text'): void
    {
        // تعیین نوع خودکار
        if ($type === 'text' && is_array($value)) {
            $type = 'json';
        } elseif ($type === 'text' && is_bool($value)) {
            $type = 'boolean';
        } elseif ($type === 'text' && is_numeric($value)) {
            $type = 'number';
        }

        static::updateOrCreate(
            ['key' => $key, 'group' => $group],
            [
                'value' => $value, // Cast خودکار انجام می‌شود
                'type' => $type,
            ]
        );

        Cache::forget("setting_{$key}");
        Cache::forget('all_settings');
        Cache::forget("settings.group.{$group}");
    }

    /**
     * ذخیره چندین تنظیم به صورت یکجا
     */
    public static function setMany(array $settings, string $group = 'general'): void
    {
        foreach ($settings as $key => $value) {
            // تعیین نوع خودکار
            $type = 'text';
            if (is_array($value)) {
                $type = 'json';
            } elseif (is_bool($value)) {
                $type = 'boolean';
            } elseif (is_numeric($value)) {
                $type = 'number';
            }

            static::updateOrCreate(
                ['key' => $key, 'group' => $group],
                [
                    'value' => $value, // Cast خودکار به JSON
                    'type' => $type,
                ]
            );

            Cache::forget("setting_{$key}");
        }

        Cache::forget('all_settings');
        Cache::forget("settings.group.{$group}");
    }

    /**
     * Get all settings as key-value array
     */
    public static function getAllSettings(?string $group = null): array
    {
        $cacheKey = $group ? "settings.group.{$group}" : 'settings.all';

        return Cache::remember($cacheKey, 3600, function () use ($group) {
            $query = static::query();

            if ($group) {
                $query->where('group', $group);
            }

            $settings = $query->get();
            $result = [];

            foreach ($settings as $setting) {
                $result[$setting->key] = $setting->decoded_value;
            }

            return $result;
        });
    }

    /**
     * پاک کردن کش تنظیمات
     */
    public static function clearCache(?string $group = null): void
    {
        if ($group) {
            Cache::forget("settings.group.{$group}");
        }

        Cache::forget('all_settings');

        // پاک کردن کش تمام کلیدها
        $keys = static::pluck('key');
        foreach ($keys as $key) {
            Cache::forget("setting_{$key}");
        }

        // پاک کردن کش دپارتمان‌ها
        Cache::forget('ticket_departments_options');
    }

    /**
     * حذف یک تنظیم
     */
    public static function remove(string $key, ?string $group = null): void
    {
        $query = static::where('key', $key);

        if ($group) {
            $query->where('group', $group);
        }

        $query->delete();

        Cache::forget("setting_{$key}");
        Cache::forget('all_settings');

        if ($group) {
            Cache::forget("settings.group.{$group}");
        }
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByGroup($query, string $group)
    {
        return $query->where('group', $group);
    }

    public function scopeByKey($query, string $key)
    {
        return $query->where('key', $key);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopePrivate($query)
    {
        return $query->where('is_public', false);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('group', 'ILIKE', "%{$keyword}%")
                ->orWhere('key', 'ILIKE', "%{$keyword}%")
                ->orWhere('description', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('setting')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
