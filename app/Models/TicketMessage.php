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
 * TicketMessage Model
 *
 * Database Table: ticket_messages
 * Persian Name: پیام تیکت
 *
 * @property int $id
 * @property int $ticket_id
 * @property int $user_id
 * @property string $message
 * @property bool $is_internal
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * // Relationships
 * @property-read \App\Models\Ticket $ticket
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TicketAttachment> $attachments
 * @property-read int|null $attachments_count
 *
 * // Computed Attributes
 * @property-read bool $isInternal
 * @property-read bool $isPublic
 * @property-read bool $isFromCustomer
 * @property-read bool $isFromAgent
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TicketMessage> byTicket(int $ticketId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TicketMessage> byUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TicketMessage> internal()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TicketMessage> public()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TicketMessage> fromCustomer()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TicketMessage> fromAgent()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TicketMessage> withAttachments()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TicketMessage> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TicketMessage extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ticket_id',
        'user_id',
        'message',
        'is_internal',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'ticket_id' => 'integer',
        'user_id' => 'integer',
        'is_internal' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function isInternal(): bool
    {
        return $this->is_internal;
    }

    public function isPublic(): bool
    {
        return !$this->is_internal;
    }

    public function isFromCustomer(): bool
    {
        return $this->user->user_type === 'customer';
    }

    public function isFromAgent(): bool
    {
        return $this->user->user_type === 'admin' || $this->user->user_type === 'support';
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByTicket($query, int $ticketId)
    {
        return $query->where('ticket_id', $ticketId);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeInternal($query)
    {
        return $query->where('is_internal', true);
    }

    public function scopePublic($query)
    {
        return $query->where('is_internal', false);
    }

    public function scopeFromCustomer($query)
    {
        return $query->whereHas('user', function ($userQuery) {
            $userQuery->where('user_type', 'customer');
        });
    }

    public function scopeFromAgent($query)
    {
        return $query->whereHas('user', function ($userQuery) {
            $userQuery->where(function ($q) {
                $q->where('user_type', 'admin')
                  ->orWhere('user_type', 'support');
            });
        });
    }

    public function scopeWithAttachments($query)
    {
        return $query->has('attachments');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('message', 'ILIKE', "%{$keyword}%")
              ->orWhereHas('user', function ($userQuery) use ($keyword) {
                  $userQuery->where('username', 'ILIKE', "%{$keyword}%")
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
            ->useLogName('ticket_message')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}