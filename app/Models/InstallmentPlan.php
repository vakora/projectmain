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
 * InstallmentPlan Model
 *
 * Database Table: installment_plans
 * Persian Name: طرح اقساطی
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property int $duration_months
 * @property float $down_payment_percentage
 * @property float $interest_rate
 * @property string $interest_calculation_type
 * @property float|null $late_fee_percentage
 * @property string $late_fee_calculation_type
 * @property float|null $min_purchase_amount
 * @property float|null $max_purchase_amount
 * @property float $early_settlement_discount
 * @property bool $is_active
 * @property string|null $terms_and_conditions
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InstallmentOrder> $installmentOrders
 * @property-read int|null $installment_orders_count
 *
 * // Computed Attributes
 * @property-read bool $isActive
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPlan> active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPlan> byDuration(int $months)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\InstallmentPlan> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class InstallmentPlan extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'duration_months',
        'down_payment_percentage',
        'interest_rate',
        'interest_calculation_type',
        'late_fee_percentage',
        'late_fee_calculation_type',
        'min_purchase_amount',
        'max_purchase_amount',
        'early_settlement_discount',
        'is_active',
        'terms_and_conditions',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'duration_months' => 'integer',
        'down_payment_percentage' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'late_fee_percentage' => 'decimal:2',
        'min_purchase_amount' => 'decimal:2',
        'max_purchase_amount' => 'decimal:2',
        'early_settlement_discount' => 'decimal:2',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function installmentOrders(): HasMany
    {
        return $this->hasMany(InstallmentOrder::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isActive(): bool
    {
        return $this->is_active;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByDuration($query, int $months)
    {
        return $query->where('duration_months', $months);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'ILIKE', "%{$keyword}%")
              ->orWhere('description', 'ILIKE', "%{$keyword}%")
              ->orWhere('terms_and_conditions', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('installment_plan')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}