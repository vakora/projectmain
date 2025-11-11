<?php

namespace App\Models;

use Filament\Forms\Components\RichEditor\FileAttachmentProviders\SpatieMediaLibraryFileAttachmentProvider;
use Filament\Forms\Components\RichEditor\Models\Concerns\InteractsWithRichContent;
use Filament\Forms\Components\RichEditor\Models\Contracts\HasRichContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\{BelongsToMany, MorphOne};
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ProductTag extends Model  implements HasRichContent
{
    use SoftDeletes, InteractsWithRichContent;

    protected $fillable = [
        'name',
        'slug',
        'image',
        'content',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];


    // ═══════════════════════════════════════════
    // Relationships
    // ═══════════════════════════════════════════

    /**
     * Relation with Products
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_product_tag')
            ->withTimestamps();
    }

    /**
     * Relation Product Discounts
     */
    public function discounts(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductDiscount::class,
            'product_discount_product_tag',
            'product_tag_id',
            'product_discount_id'
        )->withTimestamps();
    }

    /**
     * Seo Relationship
     */
    public function seoMeta(): MorphOne
    {
        return $this->morphOne(SeoMeta::class, 'metable');
    }

    // ═══════════════════════════════════════════
    // Scopes
    // ═══════════════════════════════════════════

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }
}
