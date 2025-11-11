<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ProductFeature extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'options',
        'is_filterable',
        'is_required',
        'is_active',
        'order',
    ];

    protected $casts = [
        'options' => 'array',
        'is_filterable' => 'boolean',
        'is_required' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Auto-generate slug from name
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($feature) {
            if (empty($feature->slug)) {
                $feature->slug = Str::slug($feature->name);
            }
        });

        static::updating(function ($feature) {
            if ($feature->isDirty('name') && empty($feature->slug)) {
                $feature->slug = Str::slug($feature->name);
            }
        });
    }

    /**
     * Products that have this feature
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_product_feature')
            ->withPivot('selected_values')
            ->withTimestamps();
    }

    /**
     * Get options as key-value array for Select
     */
    public function getOptionsForSelect(): array
    {
        if (empty($this->options)) {
            return [];
        }

        return collect($this->options)->mapWithKeys(function ($option) {
            return [$option['slug'] => $option['name']];
        })->toArray();
    }

    /**
     * Scope: Active features
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Filterable features
     */
    public function scopeFilterable($query)
    {
        return $query->where('is_filterable', true);
    }

    /**
     * Scope: Ordered
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }
}
