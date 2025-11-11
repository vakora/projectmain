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
 * LegalRequest Model
 *
 * Database Table: legal_requests
 * Persian Name: درخواست حقوقی
 *
 * @property int $id
 * @property int $user_id
 * @property string $company_name
 * @property string $company_number
 * @property string $company_address
 * @property string $company_phone
 * @property string|null $postal_code
 * @property string $status
 * @property array|null $documents
 * @property string|null $admin_notes
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property int|null $approved_by
 * @property \Illuminate\Support\Carbon|null $rejected_at
 * @property string|null $rejected_reason
 * @property int|null $rejected_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\User $user
 * @property-read \App\Models\User|null $approvedBy
 * @property-read \App\Models\User|null $rejectedBy
 *
 * // Computed Attributes
 * @property-read bool $isPending
 * @property-read bool $isApproved
 * @property-read bool $isRejected
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LegalRequest> pending()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LegalRequest> approved()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LegalRequest> rejected()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LegalRequest> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LegalRequest> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\LegalRequest> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class LegalRequest extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'company_name',
        'company_number',
        'company_address',
        'company_phone',
        'postal_code',
        'status',
        'documents',
        'admin_notes',
        'approved_at',
        'approved_by',
        'rejected_at',
        'rejected_reason',
        'rejected_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'documents' => 'array',
        'approved_at' => 'datetime',
        'approved_by' => 'integer',
        'rejected_at' => 'datetime',
        'rejected_by' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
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

    public function rejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('company_name', 'ILIKE', "%{$keyword}%")
              ->orWhere('company_number', 'ILIKE', "%{$keyword}%")
              ->orWhere('company_phone', 'ILIKE', "%{$keyword}%")
              ->orWhere('postal_code', 'ILIKE', "%{$keyword}%")
              ->orWhere('admin_notes', 'ILIKE', "%{$keyword}%")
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
            ->useLogName('legal_request')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}