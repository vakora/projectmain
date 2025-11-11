<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProductDiscount extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
        'type',
        'value',
        'max_discount_amount',
        'min_cart_amount',
        'min_quantity',
        'max_usage_per_user',
        'max_usage_total',
        'current_usage',
        'start_date',
        'end_date',
        'user_group_id',
        'is_active',
        'priority',
        'stackable',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'min_cart_amount' => 'decimal:2',
        'min_quantity' => 'integer',
        'max_usage_per_user' => 'integer',
        'max_usage_total' => 'integer',
        'current_usage' => 'integer',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'priority' => 'integer',
        'stackable' => 'boolean',
    ];

    // ═══════════════════════════════════════════
    // Relationships
    // ═══════════════════════════════════════════

    public function userGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductCategory::class,
            'category_product_discount',
            'product_discount_id',
            'product_category_id'
        )->withTimestamps();
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductTag::class,
            'product_discount_product_tag',
            'product_discount_id',
            'product_tag_id'
        )->withTimestamps();
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'product_product_discount',
            'product_discount_id',
            'product_id'
        )->withTimestamps();
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'product_discount_user',
            'product_discount_id',
            'user_id'
        )->withTimestamps();
    }

    public function paymentGateways(): BelongsToMany
    {
        return $this->belongsToMany(
            PaymentGateway::class,
            'payment_gateway_product_discount',
            'product_discount_id',
            'payment_gateway_id'
        )->withTimestamps();
    }

    // ═══════════════════════════════════════════
    // Scopes
    // ═══════════════════════════════════════════

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('start_date')
                    ->orWhere('start_date', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            });
    }

    public function scopeByPriority($query)
    {
        return $query->orderBy('priority', 'desc');
    }

    // ═══════════════════════════════════════════
    // Methods
    // ═══════════════════════════════════════════

    /**
     * محاسبه مبلغ تخفیف
     */
    public function calculateDiscount(float $amount): float
    {
        if ($this->type === 'percentage') {
            $discount = ($amount * $this->value) / 100;

            if ($this->max_discount_amount && $discount > $this->max_discount_amount) {
                return $this->max_discount_amount;
            }

            return $discount;
        }

        return min($this->value, $amount);
    }

    /**
     * آیا تخفیف قابل استفاده است؟
     */
    public function isUsable(?int $userId = null): bool
    {
        // بررسی فعال بودن
        if (!$this->is_active) {
            return false;
        }

        // بررسی تاریخ
        $now = now();
        if ($this->start_date && $this->start_date > $now) {
            return false;
        }
        if ($this->end_date && $this->end_date < $now) {
            return false;
        }

        // بررسی محدودیت کل
        if ($this->max_usage_total && $this->current_usage >= $this->max_usage_total) {
            return false;
        }

        // بررسی محدودیت کاربر
        if ($userId && $this->max_usage_per_user) {
            $userUsage = \DB::table('order_discounts')
                ->where('product_discount_id', $this->id)
                ->whereHas('order', fn($q) => $q->where('user_id', $userId))
                ->count();

            if ($userUsage >= $this->max_usage_per_user) {
                return false;
            }
        }

        return true;
    }

    /**
     * آیا برای این محصول قابل اعمال است؟
     */
    public function isApplicableToProduct(Product $product): bool
    {
        // اگر محصولات خاص تعریف شده
        if ($this->products()->exists()) {
            return $this->products()->where('products.id', $product->id)->exists();
        }

        // اگر دسته‌بندی خاص تعریف شده
        if ($this->categories()->exists()) {
            return $product->categories()
                ->whereIn('product_categories.id', $this->categories()->pluck('id'))
                ->exists();
        }

        // اگر تگ خاص تعریف شده
        if ($this->tags()->exists()) {
            return $product->tags()
                ->whereIn('product_tags.id', $this->tags()->pluck('id'))
                ->exists();
        }

        // اگر هیچ شرطی نیست، برای همه
        return true;
    }
}
