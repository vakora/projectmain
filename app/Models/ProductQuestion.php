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
 * ProductQuestion Model
 *
 * Database Table: product_questions
 * Persian Name: سوال محصول
 *
 * @property int $id
 * @property int $product_id
 * @property int $user_id
 * @property string $question
 * @property string|null $answer
 * @property int|null $answered_by
 * @property string|null $answered_by_type
 * @property bool $is_approved
 * @property \Illuminate\Support\Carbon|null $answered_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Product $product
 * @property-read \App\Models\User $user
 * @property-read \App\Models\User|null $answeredBy
 *
 * // Computed Attributes
 * @property-read bool $isApproved
 * @property-read bool $isAnswered
 * @property-read bool $isAnsweredByAdmin
 * @property-read bool $isAnsweredByVendor
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductQuestion> approved()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductQuestion> byProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductQuestion> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductQuestion> answered()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductQuestion> unanswered()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductQuestion> byAnsweredByType(string $type)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProductQuestion> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ProductQuestion extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'user_id',
        'question',
        'answer',
        'answered_by',
        'answered_by_type',
        'is_approved',
        'answered_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'product_id' => 'integer',
        'user_id' => 'integer',
        'answered_by' => 'integer',
        'is_approved' => 'boolean',
        'answered_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function answeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'answered_by');
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isApproved(): bool
    {
        return $this->is_approved;
    }

    public function isAnswered(): bool
    {
        return $this->answer !== null && $this->answered_at !== null;
    }

    public function isAnsweredByAdmin(): bool
    {
        return $this->answered_by_type === 'admin';
    }

    public function isAnsweredByVendor(): bool
    {
        return $this->answered_by_type === 'vendor';
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeAnswered($query)
    {
        return $query->whereNotNull('answer')->whereNotNull('answered_at');
    }

    public function scopeUnanswered($query)
    {
        return $query->whereNull('answer')->whereNull('answered_at');
    }

    public function scopeByAnsweredByType($query, string $type)
    {
        return $query->where('answered_by_type', $type);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('question', 'ILIKE', "%{$keyword}%")
              ->orWhere('answer', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%");
              })
              ->orWhereHas('product', function ($productQuery) use ($keyword) {
                  $productQuery->where('name', 'ILIKE', "%{$keyword}%")
                              ->orWhere('slug', 'ILIKE', "%{$keyword}%");
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('product_question')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}