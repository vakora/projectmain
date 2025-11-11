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
 * HamkaranSync Model
 *
 * Database Table: hamkaran_syncs
 * Persian Name: همگام‌سازی همکاران
 *
 * @property int $id
 * @property string $sync_type
 * @property string $status
 * @property array|null $data
 * @property array|null $response
 * @property string|null $error_message
 * @property int $synced_records
 * @property int $failed_records
 * @property \Illuminate\Support\Carbon|null $started_at
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Computed Attributes
 * @property-read bool $isPending
 * @property-read bool $isProcessing
 * @property-read bool $isCompleted
 * @property-read bool $isFailed
 * @property-read bool $isProductImportType
 * @property-read bool $isPriceUpdateType
 * @property-read bool $isStockUpdateType
 * @property-read bool $isOrderExportType
 * @property-read bool $isInstallmentSyncType
 * @property-read int $totalRecords
 * @property-read int $successRate
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HamkaranSync> byType(string $type)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HamkaranSync> productImport()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HamkaranSync> priceUpdate()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HamkaranSync> stockUpdate()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HamkaranSync> orderExport()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HamkaranSync> installmentSync()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HamkaranSync> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HamkaranSync> pending()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HamkaranSync> processing()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HamkaranSync> completed()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HamkaranSync> failed()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HamkaranSync> byDateRange(\Carbon\Carbon $from, \Carbon\Carbon $to)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\HamkaranSync> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class HamkaranSync extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sync_type',
        'status',
        'data',
        'response',
        'error_message',
        'synced_records',
        'failed_records',
        'started_at',
        'completed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'data' => 'array',
        'response' => 'array',
        'synced_records' => 'integer',
        'failed_records' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isProductImportType(): bool
    {
        return $this->sync_type === 'product_import';
    }

    public function isPriceUpdateType(): bool
    {
        return $this->sync_type === 'price_update';
    }

    public function isStockUpdateType(): bool
    {
        return $this->sync_type === 'stock_update';
    }

    public function isOrderExportType(): bool
    {
        return $this->sync_type === 'order_export';
    }

    public function isInstallmentSyncType(): bool
    {
        return $this->sync_type === 'installment_sync';
    }

    public function getTotalRecordsAttribute(): int
    {
        return $this->synced_records + $this->failed_records;
    }

    public function getSuccessRateAttribute(): int
    {
        $total = $this->getTotalRecordsAttribute();
        return $total > 0 ? (int) round(($this->synced_records / $total) * 100) : 0;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByType($query, string $type)
    {
        return $query->where('sync_type', $type);
    }

    public function scopeProductImport($query)
    {
        return $query->where('sync_type', 'product_import');
    }

    public function scopePriceUpdate($query)
    {
        return $query->where('sync_type', 'price_update');
    }

    public function scopeStockUpdate($query)
    {
        return $query->where('sync_type', 'stock_update');
    }

    public function scopeOrderExport($query)
    {
        return $query->where('sync_type', 'order_export');
    }

    public function scopeInstallmentSync($query)
    {
        return $query->where('sync_type', 'installment_sync');
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeByDateRange($query, \Carbon\Carbon $from, \Carbon\Carbon $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('sync_type', 'ILIKE', "%{$keyword}%")
              ->orWhere('status', 'ILIKE', "%{$keyword}%")
              ->orWhere('error_message', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('hamkaran_sync')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}
