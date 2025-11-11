<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo};
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * KnowledgeBasePostTag Model
 *
 * Database Table: knowledge_base_post_tag
 * Persian Name: جدول ارتباط پایگاه دانش و برچسب‌ها
 *
 * @property int $id
 * @property int $knowledge_base_id
 * @property int $post_tag_id
 * @property \Illuminate\Support\Carbon $created_at
 *
 * @property-read \App\Models\KnowledgeBase $knowledgeBase
 * @property-read \App\Models\PostTag $postTag
 *
 * @method static \Illuminate\Database\Eloquent\Builder byKnowledgeBase(int $knowledgeBaseId)
 * @method static \Illuminate\Database\Eloquent\Builder byPostTag(int $tagId)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class KnowledgeBasePostTag extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'knowledge_base_id',
        'post_tag_id',
        'created_at',
    ];

    protected $casts = [
        'knowledge_base_id' => 'integer',
        'post_tag_id' => 'integer',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function knowledgeBase(): BelongsTo
    {
        return $this->belongsTo(KnowledgeBase::class, 'knowledge_base_id');
    }

    public function postTag(): BelongsTo
    {
        return $this->belongsTo(PostTag::class, 'post_tag_id');
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByKnowledgeBase($query, int $knowledgeBaseId)
    {
        return $query->where('knowledge_base_id', $knowledgeBaseId);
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
            ->useLogName('knowledge_base_post_tag')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}