<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo};
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * PostPostTag Model
 *
 * Database Table: post_post_tag
 * Persian Name: جدول ارتباط مطالب و برچسب‌ها
 *
 * @property int $id
 * @property int $post_id
 * @property int $post_tag_id
 * @property \Illuminate\Support\Carbon $created_at
 *
 * @property-read \App\Models\Post $post
 * @property-read \App\Models\PostTag $postTag
 *
 * @method static \Illuminate\Database\Eloquent\Builder byPost(int $postId)
 * @method static \Illuminate\Database\Eloquent\Builder byPostTag(int $tagId)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class PostPostTag extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'post_id',
        'post_tag_id',
        'created_at',
    ];

    protected $casts = [
        'post_id' => 'integer',
        'post_tag_id' => 'integer',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

    public function postTag(): BelongsTo
    {
        return $this->belongsTo(PostTag::class, 'post_tag_id');
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByPost($query, int $postId)
    {
        return $query->where('post_id', $postId);
    }

    public function scopeByPostTag($query, int $tagId)
    {
        return $query->where('post_tag_id', $tagId);
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('post_post_tag')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}