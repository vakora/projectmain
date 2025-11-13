<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, MorphOne, BelongsToMany, HasOne};


use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Filament\Forms\Components\RichEditor\Models\Concerns\InteractsWithRichContent;
use Filament\Forms\Components\RichEditor\Models\Contracts\HasRichContent;
use Filament\Forms\Components\RichEditor\FileAttachmentProviders\SpatieMediaLibraryFileAttachmentProvider;


/**
 * Page Model
 *
 * Database Table: pages
 * Persian Name: صفحه
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $content
 * @property string|null $excerpt
 * @property string|null $featured_image
 * @property string $template
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $published_at
 * @property int|null $author_id
 * @property int $order
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * // Relationships
 * @property-read \App\Models\User|null $author
 * @property-read \App\Models\SeoMeta|null $seoMeta
 *
 * // Computed Attributes
 * @property-read bool $isActive
 * @property-read bool $isPublished
 * @property-read bool $isDraft
 * @property-read bool $isScheduled
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder<\App\Models\Page> active()
 * @method static \Illuminate\Database\Eloquent\Builder<\App\Models\Page> published()
 * @method static \Illuminate\Database\Eloquent\Builder<\App\Models\Page> draft()
 * @method static \Illuminate\Database\Eloquent\Builder<\App\Models\Page> byAuthor(int $authorId)
 * @method static \Illuminate\Database\Eloquent\Builder<\App\Models\Page> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder<\App\Models\Page> byTemplate(string $template)
 * @method static \Illuminate\Database\Eloquent\Builder<\App\Models\Page> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Page extends Model implements HasRichContent, HasMedia
{
    use InteractsWithMedia;
    use HasFactory, LogsActivity, SoftDeletes, InteractsWithRichContent;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'galleries',
        'template',
        'status',
        'published_at',
        'author_id',
        'order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'author_id' => 'integer',
        'order' => 'integer',
        'published_at' => 'datetime',
        'galleries' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];


    /**
     * Boot the model and register event listeners.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_images')
            ->useDisk('public')
            ->singleFile(); // Only one featured image

    }
    /**
     * Register media conversions
     */
    public function registerMediaConversions(\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    {
        $this->addMediaConversion('thumbnail')
            ->width(200)
            ->height(200)
            ->sharpen(10);

        $this->addMediaConversion('large')
            ->width(1200)
            ->height(800)
            ->sharpen(5);
    }
    // ========================================
    // RELATIONSHIPS
    // ========================================



    /**
     * Get the featured image media
     */
    public function featuredImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'featured_image_id');
    }

    /**
     * Get all gallery media items
     */
    public function getGalleryMediaAttribute()
    {
        if (empty($this->galleries)) {
            return collect();
        }

        $mediaIds = is_array($this->galleries) ? $this->galleries : json_decode($this->galleries, true);

        if (empty($mediaIds)) {
            return collect();
        }

        // Get media and maintain order
        $media = Media::whereIn('id', $mediaIds)->get();

        return $media->sortBy(function ($item) use ($mediaIds) {
            return array_search($item->id, $mediaIds);
        })->values();
    }

    /**
     * Get the author of the page.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\User, \App\Models\Page>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Get the SEO meta record for the page (polymorphic).
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphOne<\App\Models\SeoMeta>
     */
    public function seoMeta(): MorphOne
    {
        return $this->morphOne(SeoMeta::class, 'metable');
    }

    // ========================================
    // ACCESSOR ATTRIBUTES
    // ========================================

    /**
     * Check if the page is active (published).
     */
    protected function isActive(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: fn() => $this->status === 'published',
        );
    }

    /**
     * Check if the page is published.
     */
    protected function isPublished(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: fn() => $this->status === 'published',
        );
    }

    /**
     * Check if the page is a draft.
     */
    protected function isDraft(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: fn() => $this->status === 'draft',
        );
    }

    /**
     * Check if the page is scheduled.
     */
    protected function isScheduled(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: fn() => $this->status === 'scheduled',
        );
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    /**
     * Scope a query to only include active (published) pages.
     *
     * @param \Illuminate\Database\Eloquent\Builder<\App\Models\Page> $query
     * @return \Illuminate\Database\Eloquent\Builder<\App\Models\Page>
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to only include published pages.
     *
     * @param \Illuminate\Database\Eloquent\Builder<\App\Models\Page> $query
     * @return \Illuminate\Database\Eloquent\Builder<\App\Models\Page>
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to only include draft pages.
     *
     * @param \Illuminate\Database\Eloquent\Builder<\App\Models\Page> $query
     * @return \Illuminate\Database\Eloquent\Builder<\App\Models\Page>
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope a query to filter pages by author.
     *
     * @param \Illuminate\Database\Eloquent\Builder<\App\Models\Page> $query
     * @param int $authorId
     * @return \Illuminate\Database\Eloquent\Builder<\App\Models\Page>
     */
    public function scopeByAuthor($query, int $authorId)
    {
        return $query->where('author_id', $authorId);
    }

    /**
     * Scope a query to filter pages by status.
     *
     * @param \Illuminate\Database\Eloquent\Builder<\App\Models\Page> $query
     * @param string $status
     * @return \Illuminate\Database\Eloquent\Builder<\App\Models\Page>
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to filter pages by template.
     *
     * @param \Illuminate\Database\Eloquent\Builder<\App\Models\Page> $query
     * @param string $template
     * @return \Illuminate\Database\Eloquent\Builder<\App\Models\Page>
     */
    public function scopeByTemplate($query, string $template)
    {
        return $query->where('template', $template);
    }

    /**
     * Scope a query to search pages by keyword.
     *
     * @param \Illuminate\Database\Eloquent\Builder<\App\Models\Page> $query
     * @param string $keyword
     * @return \Illuminate\Database\Eloquent\Builder<\App\Models\Page>
     */
    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'ILIKE', "%{$keyword}%")
                ->orWhere('slug', 'ILIKE', "%{$keyword}%")
                ->orWhere('content', 'ILIKE', "%{$keyword}%")
                ->orWhere('excerpt', 'ILIKE', "%{$keyword}%")
                ->orWhere('template', 'ILIKE', "%{$keyword}%")
                ->orWhere('status', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    /**
     * Configure the activity log options.
     *
     * @return \Spatie\Activitylog\LogOptions
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('page')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
