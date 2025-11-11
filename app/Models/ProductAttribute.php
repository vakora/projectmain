<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * ProductAttribute Model
 *
 * Database Table: product_attributes
 * Persian Name: ویژگی محصول
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string $type (text|select|color|number|textarea)
 * @property bool $is_filterable
 * @property bool $is_variation
 * @property bool $is_required
 * @property bool $is_active
 * @property int $order
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * // Relationships
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductAttributeValue> $values
 * @property-read int|null $values_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductAttributeValue> $activeValues
 *
 * // Computed Attributes
 * @property-read bool $isFilterable
 * @property-read bool $isVariation
 * @property-read bool $isRequired
 * @property-read bool $isActive
 * @property-read bool $isColorType
 * @property-read bool $isSelectType
 * @property-read bool $isTextType
 * @property-read string $typeLabel
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductAttribute> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductAttribute> filterable()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductAttribute> variation()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductAttribute> required()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductAttribute> ofType(string $type)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductAttribute> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ProductAttribute extends Model
{
    use HasFactory;
    use LogsActivity;
    use SoftDeletes;

    /**
     * Available attribute types
     */
    public const TYPE_TEXT = 'text';
    public const TYPE_SELECT = 'select';
    public const TYPE_COLOR = 'color';
    public const TYPE_NUMBER = 'number';
    public const TYPE_TEXTAREA = 'textarea';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'is_filterable',
        'is_variation',
        'is_required',
        'is_active',
        'order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_filterable' => 'boolean',
        'is_variation' => 'boolean',
        'is_required' => 'boolean',
        'is_active' => 'boolean',
        'order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    /**
     * Get all values for this attribute
     */
    public function values(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class)->orderBy('order');
    }

    /**
     * Get active values for this attribute
     */
    public function activeValues(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class)
            ->where('is_active', true)
            ->orderBy('order');
    }

    // ========================================
    // ACCESSORS & MUTATORS
    // ========================================

    /**
     * Get type label in Persian
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            self::TYPE_TEXT => 'متن',
            self::TYPE_SELECT => 'انتخابی',
            self::TYPE_COLOR => 'رنگ',
            self::TYPE_NUMBER => 'عدد',
            self::TYPE_TEXTAREA => 'متن چندخطی',
            default => 'نامشخص',
        };
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function isFilterable(): bool
    {
        return $this->is_filterable;
    }

    public function isVariation(): bool
    {
        return $this->is_variation;
    }

    public function isRequired(): bool
    {
        return $this->is_required;
    }

    public function isColorType(): bool
    {
        return $this->type === self::TYPE_COLOR;
    }

    public function isSelectType(): bool
    {
        return $this->type === self::TYPE_SELECT;
    }

    public function isTextType(): bool
    {
        return $this->type === self::TYPE_TEXT;
    }

    public function isNumberType(): bool
    {
        return $this->type === self::TYPE_NUMBER;
    }

    public function isTextareaType(): bool
    {
        return $this->type === self::TYPE_TEXTAREA;
    }

    public function hasValues(): bool
    {
        return $this->values()->exists();
    }

    public function getValuesCount(): int
    {
        return $this->values()->count();
    }

    public function getActiveValuesCount(): int
    {
        return $this->activeValues()->count();
    }

    /**
     * Get available type options
     */
    public static function getTypeOptions(): array
    {
        return [
            self::TYPE_TEXT => 'متن (Text)',
            self::TYPE_SELECT => 'انتخابی (Select)',
            self::TYPE_COLOR => 'رنگ (Color)',
            self::TYPE_NUMBER => 'عدد (Number)',
            self::TYPE_TEXTAREA => 'متن چندخطی (Textarea)',
        ];
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFilterable($query)
    {
        return $query->where('is_filterable', true);
    }

    public function scopeVariation($query)
    {
        return $query->where('is_variation', true);
    }

    public function scopeRequired($query)
    {
        return $query->where('is_required', true);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'ILIKE', "%{$keyword}%")
              ->orWhere('slug', 'ILIKE', "%{$keyword}%")
              ->orWhere('description', 'ILIKE', "%{$keyword}%")
              ->orWhere('type', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('product_attribute')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
