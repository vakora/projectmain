<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo};
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * BannerPage Model
 *
 * Database Table: banner_page
 * Persian Name: جدول ارتباط بنرها و صفحات (محل نمایش)
 *
 * @property int $id
 * @property int $banner_id
 * @property int $page_id
 * @property \Illuminate\Support\Carbon $created_at
 *
 * @property-read \App\Models\Banner $banner
 * @property-read \App\Models\Page $page
 *
 * @method static \Illuminate\Database\Eloquent\Builder byBanner(int $bannerId)
 * @method static \Illuminate\Database\Eloquent\Builder byPage(int $pageId)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class BannerPage extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'banner_id',
        'page_id',
        'created_at',
    ];

    protected $casts = [
        'banner_id' => 'integer',
        'page_id' => 'integer',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function banner(): BelongsTo
    {
        return $this->belongsTo(Banner::class, 'banner_id');
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'page_id');
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByBanner($query, int $bannerId)
    {
        return $query->where('banner_id', $bannerId);
    }

    public function scopeByPage($query, int $pageId)
    {
        return $query->where('page_id', $pageId);
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('banner_page')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}