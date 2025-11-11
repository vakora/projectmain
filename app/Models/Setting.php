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
 * Setting Model
 *
 * Database Table: settings
 * Persian Name: تنظیم
 *
 * @property int $id
 * @property string $group
 * @property string $key
 * @property string|null $value
 * @property string $type
 * @property bool $is_public
 * @property string|null $description
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Computed Attributes
 * @property-read bool $isPublic
 * @property-read mixed $decodedValue
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Setting> byGroup(string $group)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Setting> byKey(string $key)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Setting> byType(string $type)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Setting> public()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Setting> private()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Setting> textType()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Setting> numberType()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Setting> booleanType()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Setting> jsonType()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Setting> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Setting extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'is_public',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_public' => 'boolean',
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
        if ($this->type === 'json' && $this->value) {
            return json_decode($this->value, true);
        } elseif ($this->type === 'boolean') {
            return $this->value === 'true' || $this->value === '1';
        } elseif ($this->type === 'number') {
            return is_numeric($this->value) ? (float)$this->value : (int)$this->value;
        }
        
        return $this->value;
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

    public function scopeTextType($query)
    {
        return $query->where('type', 'text');
    }

    public function scopeNumberType($query)
    {
        return $query->where('type', 'number');
    }

    public function scopeBooleanType($query)
    {
        return $query->where('type', 'boolean');
    }

    public function scopeJsonType($query)
    {
        return $query->where('type', 'json');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('group', 'ILIKE', "%{$keyword}%")
              ->orWhere('key', 'ILIKE', "%{$keyword}%")
              ->orWhere('value', 'ILIKE', "%{$keyword}%")
              ->orWhere('type', 'ILIKE', "%{$keyword}%")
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