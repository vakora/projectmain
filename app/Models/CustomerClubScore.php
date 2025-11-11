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
 * CustomerClubScore Model
 *
 * Database Table: customer_club_scores
 * Persian Name: امتیاز باشگاه مشتریان
 *
 * @property int $id
 * @property int $user_id
 * @property int $total_points
 * @property int $available_points
 * @property int $used_points
 * @property string $tier
 * @property \Illuminate\Support\Carbon|null $tier_updated_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PointTransaction> $pointTransactions
 * @property-read int|null $point_transactions_count
 *
 * // Computed Attributes
 * @property-read bool $isBronzeTier
 * @property-read bool $isSilverTier
 * @property-read bool $isGoldTier
 * @property-read bool $isPlatinumTier
 * @property-read float $pointsPercentageToNextTier
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\CustomerClubScore> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\CustomerClubScore> byTier(string $tier)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\CustomerClubScore> bronzeTier()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\CustomerClubScore> silverTier()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\CustomerClubScore> goldTier()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\CustomerClubScore> platinumTier()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\CustomerClubScore> withAvailablePoints(int $minPoints)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\CustomerClubScore> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class CustomerClubScore extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'total_points',
        'available_points',
        'used_points',
        'tier',
        'tier_updated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'total_points' => 'integer',
        'available_points' => 'integer',
        'used_points' => 'integer',
        'tier_updated_at' => 'datetime',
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

    public function pointTransactions(): HasMany
    {
        return $this->hasMany(PointTransaction::class, 'customer_club_score_id');
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isBronzeTier(): bool
    {
        return $this->tier === 'bronze';
    }

    public function isSilverTier(): bool
    {
        return $this->tier === 'silver';
    }

    public function isGoldTier(): bool
    {
        return $this->tier === 'gold';
    }

    public function isPlatinumTier(): bool
    {
        return $this->tier === 'platinum';
    }

    public function getPointsPercentageToNextTierAttribute(): float
    {
        // This is a simplified calculation - in reality, you would have specific point thresholds for each tier
        switch ($this->tier) {
            case 'bronze':
                // Assume 1000 points needed for silver
                return $this->available_points < 1000 ? round(($this->available_points / 1000) * 100, 2) : 100.0;
            case 'silver':
                // Assume 2000 points needed for gold (from silver start)
                return $this->available_points < 2000 ? round(($this->available_points / 2000) * 100, 2) : 100.0;
            case 'gold':
                // Assume 3000 points needed for platinum (from gold start)
                return $this->available_points < 3000 ? round(($this->available_points / 3000) * 100, 2) : 100.0;
            default:
                return 100.0; // Platinum tier or undefined
        }
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByTier($query, string $tier)
    {
        return $query->where('tier', $tier);
    }

    public function scopeBronzeTier($query)
    {
        return $query->where('tier', 'bronze');
    }

    public function scopeSilverTier($query)
    {
        return $query->where('tier', 'silver');
    }

    public function scopeGoldTier($query)
    {
        return $query->where('tier', 'gold');
    }

    public function scopePlatinumTier($query)
    {
        return $query->where('tier', 'platinum');
    }

    public function scopeWithAvailablePoints($query, int $minPoints)
    {
        return $query->where('available_points', '>=', $minPoints);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('tier', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%")
                           ->orWhere('phone', 'ILIKE', "%{$keyword}%");
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('customer_club_score')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}