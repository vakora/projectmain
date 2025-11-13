<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, BelongsToMany, HasOne};
use Illuminate\Database\Eloquent\Builder;

class Ticket extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'ticket_number',
        'user_id',
        'department',
        'subject',
        'priority',
        'status',
        'assigned_to',
        'closed_at',
        'closed_by',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'assigned_to' => 'integer',
        'closed_by' => 'integer',
        'closed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // BOOT METHOD - تولید خودکار شماره تیکت
    // ========================================

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            if (empty($ticket->ticket_number)) {
                $ticket->ticket_number = static::generateTicketNumber();
            }
        });
    }

    /**
     * تولید شماره یکتای تیکت
     */
    public static function generateTicketNumber(): string
    {
        do {
            // فرمت: TKT-YYYYMMDD-XXXX (مثال: TKT-20251113-0001)
            $date = now()->format('Ymd');
            $randomNumber = str_pad((string)rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $ticketNumber = "TKT-{$date}-{$randomNumber}";
        } while (static::where('ticket_number', $ticketNumber)->exists());

        return $ticketNumber;
    }

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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

    public function scopeByUser(Builder $query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByVendor(Builder $query, int $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }

    public function scopeByDepartment(Builder $query, string $department)
    {
        return $query->where('department', $department);
    }

    public function scopeByPriority(Builder $query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeByStatus(Builder $query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByAssignee(Builder $query, int $agentId)
    {
        return $query->where('assigned_to', $agentId);
    }

    public function scopeOpen(Builder $query)
    {
        return $query->where('status', 'open');
    }

    public function scopeInProgress(Builder $query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeWaitingCustomer(Builder $query)
    {
        return $query->where('status', 'waiting_customer');
    }

    public function scopeResolved(Builder $query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeClosed(Builder $query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeLowPriority(Builder $query)
    {
        return $query->where('priority', 'low');
    }

    public function scopeMediumPriority(Builder $query)
    {
        return $query->where('priority', 'medium');
    }

    public function scopeHighPriority(Builder $query)
    {
        return $query->where('priority', 'high');
    }

    public function scopeUrgentPriority(Builder $query)
    {
        return $query->where('priority', 'urgent');
    }

    public function scopeAssigned(Builder $query)
    {
        return $query->whereNotNull('assigned_to');
    }

    public function scopeUnassigned(Builder $query)
    {
        return $query->whereNull('assigned_to');
    }

    public function scopeSearch(Builder $query, string $keyword)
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
