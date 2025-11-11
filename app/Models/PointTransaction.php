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
 * PointTransaction Model
 *
 * Database Table: point_transactions
 * Persian Name: تراکنش امتیاز
 *
 * @property int $id
 * @property int $customer_club_score_id
 * @property int $points
 * @property string $transaction_type
 * @property int|null $reference_id
 * @property string|null $reference_type
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property \Illuminate\Support\Carbon $created_at
 *
 * // Relationships
 * @property-read \App\Models\CustomerClubScore $customerClubScore
 *
 * // Computed Attributes
 * @property-read bool $isCredit
 * @property-read bool $isDebit
 * @property-read bool $hasExpired
 * @property-read bool $isExpiringSoon
 * @property-read int $daysUntilExpiration
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PointTransaction> byCustomerClubScore(int $scoreId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PointTransaction> byType(string $type)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PointTransaction> credits()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PointTransaction> debits()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PointTransaction> expired()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PointTransaction> expiringSoon(int $days = 7)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PointTransaction> withReference(string $type, int $id)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\PointTransaction> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class PointTransaction extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_club_score_id',
        'points',
        'transaction_type',
        'reference_id',
        'reference_type',
        'description',
        'expires_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'customer_club_score_id' => 'integer',
        'points' => 'integer',
        'reference_id' => 'integer',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function customerClubScore(): BelongsTo
    {
        return $this->belongsTo(CustomerClubScore::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isCredit(): bool
    {
        return $this->points > 0;
    }

    public function isDebit(): bool
    {
        return $this->points < 0;
    }

    public function hasExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function isExpiringSoon(): bool
    {
        return $this->expires_at && $this->expires_at->between(now(), now()->addDays(7));
    }

    public function getDaysUntilExpirationAttribute(): int
    {
        if (!$this->expires_at) {
            return -1; // No expiration
        }
        
        return now()->diffInDays($this->expires_at, false); // false means don't return absolute value
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByCustomerClubScore($query, int $scoreId)
    {
        return $query->where('customer_club_score_id', $scoreId);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('transaction_type', $type);
    }

    public function scopeCredits($query)
    {
        return $query->where('points', '>', 0);
    }

    public function scopeDebits($query)
    {
        return $query->where('points', '<', 0);
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<', now());
    }

    public function scopeExpiringSoon($query, int $days = 7)
    {
        return $query->whereBetween('expires_at', [now(), now()->addDays($days)]);
    }

    public function scopeWithReference($query, string $type, int $id)
    {
        return $query->where('reference_type', $type)->where('reference_id', $id);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('transaction_type', 'ILIKE', "%{$keyword}%")
              ->orWhere('description', 'ILIKE', "%{$keyword}%")
              ->orWhere('reference_type', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('customerClubScore', function ($scoreQuery) use ($keyword) {
                  $scoreQuery->whereHas('user', function ($userQuery) use ($keyword) {
                      $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                               ->orWhere('email', 'ILIKE', "%{$keyword}%");
                  });
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('point_transaction')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}