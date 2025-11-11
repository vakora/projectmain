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
 * Ticket Model
 *
 * Database Table: tickets
 * Persian Name: تیکت
 *
 * @property int $id
 * @property string $ticket_number
 * @property int $user_id
 * @property int|null $vendor_id
 * @property string|null $department
 * @property string $subject
 * @property string $priority
 * @property string $status
 * @property int|null $assigned_to
 * @property \Illuminate\Support\Carbon|null $closed_at
 * @property int|null $closed_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Vendor|null $vendor
 * @property-read \App\Models\User|null $assignedTo
 * @property-read \App\Models\User|null $closedBy
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketMessage> $messages
 * @property-read int|null $messages_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VoipCall> $voipCalls
 * @property-read int|null $voip_calls_count
 *
 * // Computed Attributes
 * @property-read bool $isOpen
 * @property-read bool $isInProgress
 * @property-read bool $isWaitingCustomer
 * @property-read bool $isResolved
 * @property-read bool $isClosed
 * @property-read bool $isLowPriority
 * @property-read bool $isMediumPriority
 * @property-read bool $isHighPriority
 * @property-read bool $isUrgentPriority
 * @property-read bool $hasAgentAssigned
 * @property-read bool $isClosedByAgent
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> byVendor(int $vendorId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> byDepartment(string $department)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> byPriority(string $priority)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> byStatus(string $status)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> byAssignee(int $agentId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> open()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> inProgress()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> waitingCustomer()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> resolved()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> closed()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> lowPriority()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> mediumPriority()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> highPriority()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> urgentPriority()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> assigned()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> unassigned()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ticket> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Ticket extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ticket_number',
        'user_id',
        'vendor_id',
        'department',
        'subject',
        'priority',
        'status',
        'assigned_to',
        'closed_at',
        'closed_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'vendor_id' => 'integer',
        'assigned_to' => 'integer',
        'closed_by' => 'integer',
        'closed_at' => 'datetime',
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

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class);
    }

    public function voipCalls(): HasMany
    {
        return $this->hasMany(VoipCall::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    public function isWaitingCustomer(): bool
    {
        return $this->status === 'waiting_customer';
    }

    public function isResolved(): bool
    {
        return $this->status === 'resolved';
    }

    public function isClosed(): bool
    {
        return $this->status === 'closed';
    }

    public function isLowPriority(): bool
    {
        return $this->priority === 'low';
    }

    public function isMediumPriority(): bool
    {
        return $this->priority === 'medium';
    }

    public function isHighPriority(): bool
    {
        return $this->priority === 'high';
    }

    public function isUrgentPriority(): bool
    {
        return $this->priority === 'urgent';
    }

    public function hasAgentAssigned(): bool
    {
        return $this->assigned_to !== null;
    }

    public function isClosedByAgent(): bool
    {
        return $this->closed_by !== null;
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByVendor($query, int $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }

    public function scopeByDepartment($query, string $department)
    {
        return $query->where('department', $department);
    }

    public function scopeByPriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByAssignee($query, int $agentId)
    {
        return $query->where('assigned_to', $agentId);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeWaitingCustomer($query)
    {
        return $query->where('status', 'waiting_customer');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeLowPriority($query)
    {
        return $query->where('priority', 'low');
    }

    public function scopeMediumPriority($query)
    {
        return $query->where('priority', 'medium');
    }

    public function scopeHighPriority($query)
    {
        return $query->where('priority', 'high');
    }

    public function scopeUrgentPriority($query)
    {
        return $query->where('priority', 'urgent');
    }

    public function scopeAssigned($query)
    {
        return $query->whereNotNull('assigned_to');
    }

    public function scopeUnassigned($query)
    {
        return $query->whereNull('assigned_to');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('ticket_number', 'ILIKE', "%{$keyword}%")
              ->orWhere('subject', 'ILIKE', "%{$keyword}%")
              ->orWhere('department', 'ILIKE', "%{$keyword}%")
              ->orWhere('priority', 'ILIKE', "%{$keyword}%")
              ->orWhere('status', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
                           ->orWhere('email', 'ILIKE', "%{$keyword}%")
                           ->orWhere('phone', 'ILIKE', "%{$keyword}%");
              })
              ->orWhereHas('vendor', function ($vendorQuery) use ($keyword) {
                  $vendorQuery->where('shop_name', 'ILIKE', "%{$keyword}%");
              })
              ->orWhereHas('assignedTo', function ($assigneeQuery) use ($keyword) {
                  $assigneeQuery->where('username', 'ILIKE', "%{$keyword}%")
                               ->orWhere('email', 'ILIKE', "%{$keyword}%");
              });
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('ticket')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}