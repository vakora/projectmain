<?php

declare(strict_types=1);

namespace App\Models;

use Filament\Forms\Components\RichEditor\FileAttachmentProviders\SpatieMediaLibraryFileAttachmentProvider;
use Filament\Forms\Components\RichEditor\Models\Concerns\InteractsWithRichContent;
use Filament\Forms\Components\RichEditor\Models\Contracts\HasRichContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, BelongsToMany, HasOne, MorphOne};
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Post Model
 *
 * Database Table: posts
 * Persian Name: مطلب
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $content
 * @property string|null $excerpt
 * @property string|null $featured_image
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $published_at
 * @property int|null $author_id
 * @property int $views_count
 * @property int $reading_time
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * // Relationships
 * @property-read \App\Models\User|null $author
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PostCategory> $categories
 * @property-read int|null $categories_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PostTag> $tags
 * @property-read int|null $tags_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Comment> $comments
 * @property-read int|null $comments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SeoMeta> $seoMeta
 * @property-read int|null $seo_meta_count
 *
 * // Computed Attributes
 * @property-read bool $isActive
 * @property-read bool $isPublished
 * @property-read bool $isDraft
 * @property-read bool $isScheduled
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Post> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Post> published()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Post> draft()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Post> byAuthor(int $authorId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Post> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Post> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Post extends Model implements HasRichContent
{
    use HasFactory, LogsActivity, SoftDeletes,  InteractsWithRichContent;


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
        'status',
        'published_at',
        'author_id',
        'views_count',
        'reading_time',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'author_id' => 'integer',
        'views_count' => 'integer',
        'reading_time' => 'integer',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        // Auto-sync SEO metadata
        static::created(function ($post) {
            // SEO will be auto-saved via Filament's relationship
        });

        static::updated(function ($post) {
            // SEO will be auto-saved via Filament's relationship
        });
    }

    // ========================================
    // RELATIONSHIPS
    // ========================================



    /**
     * Get the post author
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Get all categories for this post
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            PostCategory::class,      // Related model
            'category_post',          // Pivot table name
            'post_id',                // Foreign key on pivot table for current model
            'post_category_id'        // Foreign key on pivot table for related model
        )->withTimestamps();
    }

    /**
     * Get all tags for this post
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            PostTag::class,           // Related model
            'post_post_tag',          // Pivot table name
            'post_id',                // Foreign key on pivot table for current model
            'post_tag_id'             // Foreign key on pivot table for related model
        )->withTimestamps();
    }

    /**
     * Get the SEO metadata for this post
     */
    public function seoMeta(): MorphOne
    {
        return $this->morphOne(SeoMeta::class, 'metable');
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isActive(): bool
    {
        return $this->status === 'published';
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isScheduled(): bool
    {
        return $this->status === 'scheduled';
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope to get only published posts
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeByAuthor($query, int $authorId)
    {
        return $query->where('author_id', $authorId);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }


    /**
     * Scope to get scheduled posts
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled')
            ->whereNotNull('published_at')
            ->where('published_at', '>', now());
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'ILIKE', "%{$keyword}%")
                ->orWhere('slug', 'ILIKE', "%{$keyword}%")
                ->orWhere('content', 'ILIKE', "%{$keyword}%")
                ->orWhere('excerpt', 'ILIKE', "%{$keyword}%")
                ->orWhere('status', 'ILIKE', "%{$keyword}%")
                ->orWhereHas('author', function ($authorQuery) use ($keyword) {
                    $authorQuery->where('username', 'ILIKE', "%{$keyword}%")
                        ->orWhere('email', 'ILIKE', "%{$keyword}%");
                });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('post')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
