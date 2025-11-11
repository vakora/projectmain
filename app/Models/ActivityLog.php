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
 * ActivityLog Model
 *
 * Database Table: activity_logs
 * Persian Name: لاگ فعالیت
 *
 * @property int $id
 * @property string|null $log_name
 * @property string $description
 * @property string|null $subject_type
 * @property int|null $subject_id
 * @property string|null $causer_type
 * @property int|null $causer_id
 * @property array|null $properties
 * @property string|null $event
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property \Illuminate\Support\Carbon $created_at
 *
 * // Relationships
 * @property-read mixed $subject
 * @property-read mixed $causer
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog> byLogName(string $logName)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog> byEvent(string $event)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog> bySubject(string $type, int $id)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog> byCauser(string $type, int $id)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog> byDateRange(\Carbon\Carbon $from, \Carbon\Carbon $to)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ActivityLog extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'log_name',
        'description',
        'subject_type',
        'subject_id',
        'causer_type',
        'causer_id',
        'properties',
        'event',
        'ip_address',
        'user_agent',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'subject_id' => 'integer',
        'causer_id' => 'integer',
        'properties' => 'array',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function subject()
    {
        return $this->morphTo();
    }

    public function causer()
    {
        return $this->morphTo();
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByLogName($query, string $logName)
    {
        return $query->where('log_name', $logName);
    }

    public function scopeByEvent($query, string $event)
    {
        return $query->where('event', $event);
    }

    public function scopeBySubject($query, string $type, int $id)
    {
        return $query->where('subject_type', $type)->where('subject_id', $id);
    }

    public function scopeByCauser($query, string $type, int $id)
    {
        return $query->where('causer_type', $type)->where('causer_id', $id);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('causer_type', User::class)->where('causer_id', $userId);
    }

    public function scopeByDateRange($query, \Carbon\Carbon $from, \Carbon\Carbon $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('log_name', 'ILIKE', "%{$keyword}%")
              ->orWhere('description', 'ILIKE', "%{$keyword}%")
              ->orWhere('event', 'ILIKE', "%{$keyword}%")
              ->orWhere('ip_address', 'ILIKE', "%{$keyword}%")
              ->orWhere('user_agent', 'ILIKE', "%{$keyword}%")
              ->orWhereJsonContains('properties', $keyword);
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('activity_log')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}