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
 * ProformaInvoiceItem Model
 *
 * Database Table: proforma_invoice_items
 * Persian Name: آیتم پیش‌فاکتور
 *
 * @property int $id
 * @property int $proforma_invoice_id
 * @property int $product_id
 * @property int $quantity
 * @property float $unit_price
 * @property float $discount_percentage
 * @property float $tax_percentage
 * @property float $total_price
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\ProformaInvoice $proformaInvoice
 * @property-read \App\Models\Product $product
 *
 * // Computed Attributes
 * @property-read float $discountAmount
 * @property-read float $taxAmount
 * @property-read float $subtotal
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoiceItem> byProformaInvoice(int $invoiceId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoiceItem> byProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoiceItem> byQuantity(int $quantity)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ProformaInvoiceItem> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ProformaInvoiceItem extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'proforma_invoice_id',
        'product_id',
        'quantity',
        'unit_price',
        'discount_percentage',
        'tax_percentage',
        'total_price',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'proforma_invoice_id' => 'integer',
        'product_id' => 'integer',
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'tax_percentage' => 'decimal:2',
        'total_price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function proformaInvoice(): BelongsTo
    {
        return $this->belongsTo(ProformaInvoice::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function getDiscountAmountAttribute(): float
    {
        return round($this->unit_price * $this->quantity * ($this->discount_percentage / 100), 2);
    }

    public function getTaxAmountAttribute(): float
    {
        $discountedSubtotal = $this->unit_price * $this->quantity - $this->getDiscountAmountAttribute();
        return round($discountedSubtotal * ($this->tax_percentage / 100), 2);
    }

    public function getSubtotalAttribute(): float
    {
        return $this->unit_price * $this->quantity;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByProformaInvoice($query, int $invoiceId)
    {
        return $query->where('proforma_invoice_id', $invoiceId);
    }

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeByQuantity($query, int $quantity)
    {
        return $query->where('quantity', $quantity);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->whereHas('product', function ($productQuery) use ($keyword) {
                $productQuery->where('name', 'ILIKE', "%{$keyword}%")
                            ->orWhere('slug', 'ILIKE', "%{$keyword}%")
                            ->orWhere('sku', 'ILIKE', "%{$keyword}%");
            });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('proforma_invoice_item')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}