<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo};
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * PostCategoryPost Model
 *
 * Database Table: post_category_post
 * Persian Name: جدول ارتباط مطالب و دسته‌بندی‌ها
 *
 * @property int $id
 * @property int $post_id
 * @property int $post_category_id
 * @property \Illuminate\Support\Carbon $created_at
 *
 * @property-read \App\Models\Post $post
 * @property-read \App\Models\PostCategory $postCategory
 *
 * @method static \Illuminate\Database\Eloquent\Builder byPost(int $postId)
 * @method static \Illuminate\Database\Eloquent\Builder byPostCategory(int $categoryId)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class PostCategoryPost extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'post_id',
        'post_category_id',
        'created_at',
    ];

    protected $casts = [
        'post_id' => 'integer',
        'post_category_id' => 'integer',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

    public function postCategory(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class, 'post_category_id');
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByPost($query, int $postId)
    {
        return $query->where('post_id', $postId);
    }

    public function scopeByPostCategory($query, int $categoryId)
    {
        return $query->where('post_category_id', $categoryId);
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('post_category_post')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}