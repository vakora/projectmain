<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, BelongsToMany, HasOne, MorphTo};

/**
 * Comment Model
 *
 * Database Table: comments
 * Persian Name: نظر
 *
 * @property int $id
 * @property string $commentable_type
 * @property int $commentable_id
 * @property int $user_id
 * @property int|null $parent_id
 * @property string $comment
 * @property bool $is_approved
 * @property int|null $approved_by
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\User $user
 * @property-read \App\Models\User|null $approvedBy
 * @property-read \App\Models\Comment|null $parent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Comment> $replies
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $commentable
 *
 * // Computed Attributes
 * @property-read bool $isApproved
 * @property-read bool $isPendingApproval
 * @property-read bool $isReply
 * @property-read bool $isRoot
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Comment> approved()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Comment> pendingApproval()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Comment> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Comment> byCommentable(string $type, int $id)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Comment> byParent(int $parentId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Comment> root()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Comment> replies()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Comment> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Comment extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'commentable_type',
        'commentable_id',
        'user_id',
        'parent_id',
        'comment',
        'is_approved',
        'approved_by',
        'approved_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'parent_id' => 'integer',
        'is_approved' => 'boolean',
        'approved_by' => 'integer',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isApproved(): bool
    {
        return $this->is_approved;
    }

    public function isPendingApproval(): bool
    {
        return !$this->is_approved;
    }

    public function isReply(): bool
    {
        return $this->parent_id !== null;
    }

    public function isRoot(): bool
    {
        return $this->parent_id === null;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopePendingApproval($query)
    {
        return $query->where('is_approved', false);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByCommentable($query, string $type, int $id)
    {
        return $query->where('commentable_type', $type)
                     ->where('commentable_id', $id);
    }

    public function scopeByParent($query, int $parentId)
    {
        return $query->where('parent_id', $parentId);
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeReplies($query)
    {
        return $query->whereNotNull('parent_id');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('comment', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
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
            ->useLogName('comment')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}