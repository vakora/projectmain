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
 * TicketAttachment Model
 *
 * Database Table: ticket_attachments
 * Persian Name: پیوست تیکت
 *
 * @property int $id
 * @property int $ticket_message_id
 * @property string $file_path
 * @property string $file_name
 * @property string|null $file_type
 * @property int|null $file_size
 * @property \Illuminate\Support\Carbon $created_at
 *
 * // Relationships
 * @property-read \App\Models\TicketMessage $ticketMessage
 *
 * // Computed Attributes
 * @property-read string $fileExtension
 * @property-read string $fileSizeFormatted
 * @property-read bool $isImage
 * @property-read bool $isDocument
 *
 * // Query Scopes
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TicketAttachment> byMessage(int $messageId)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TicketAttachment> byFileType(string $fileType)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TicketAttachment> images()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TicketAttachment> documents()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\TicketAttachment> search(string $keyword)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TicketAttachment extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ticket_message_id',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'ticket_message_id' => 'integer',
        'file_size' => 'integer',
        'created_at' => 'datetime',
    ];

    // ========================================
    // RELATIONSHIPS
    // ========================================

    public function ticketMessage(): BelongsTo
    {
        return $this->belongsTo(TicketMessage::class);
    }

    // ========================================
    // BUSINESS LOGIC METHODS
    // ========================================

    public function getFileExtensionAttribute(): string
    {
        return pathinfo($this->file_name, PATHINFO_EXTENSION);
    }

    public function getFileSizeFormattedAttribute(): string
    {
        if ($this->file_size === null) {
            return 'N/A';
        }
        
        $units = ['B', 'KB', 'MB', 'GB'];
        $factor = floor((strlen((string)$this->file_size) - 1) / 3);
        return sprintf("%.2f", $this->file_size / pow(1024, $factor)) . $units[$factor];
    }

    public function isImage(): bool
    {
        return $this->file_type && strpos($this->file_type, 'image/') === 0;
    }

    public function isDocument(): bool
    {
        return $this->file_type && (
            strpos($this->file_type, 'application/pdf') === 0 ||
            strpos($this->file_type, 'application/msword') === 0 ||
            strpos($this->file_type, 'application/vnd') === 0 ||
            strpos($this->file_type, 'text/') === 0
        );
    }

    // ========================================
    // QUERY SCOPES
    // ========================================

    public function scopeByMessage($query, int $messageId)
    {
        return $query->where('ticket_message_id', $messageId);
    }

    public function scopeByFileType($query, string $fileType)
    {
        return $query->where('file_type', 'LIKE', "%{$fileType}%");
    }

    public function scopeImages($query)
    {
        return $query->where('file_type', 'LIKE', 'image/%');
    }

    public function scopeDocuments($query)
    {
        return $query->where(function ($q) {
            $q->where('file_type', 'LIKE', 'application/pdf%')
              ->orWhere('file_type', 'LIKE', 'application/msword%')
              ->orWhere('file_type', 'LIKE', 'application/vnd%')
              ->orWhere('file_type', 'LIKE', 'text/%');
        });
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('file_name', 'ILIKE', "%{$keyword}%")
              ->orWhere('file_path', 'ILIKE', "%{$keyword}%")
              ->orWhere('file_type', 'ILIKE', "%{$keyword}%");
        });
    }

    // ========================================
    // ACTIVITY LOG CONFIGURATION
    // ========================================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('ticket_attachment')
            ->logOnlyDirty()
            ->logFillable()
            ->dontSubmitEmptyLogs();
    }
}