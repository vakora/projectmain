<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CallLog extends Model
{
    protected $fillable = [
        'uid',
        'customer_number',
        'extension',
        'kind',
        'line',
        'user_id',
        'caller_name',
        'status',
        'duration',
        'answered_at',
        'ended_at',
        'recording_file',
        'notes',
    ];

    protected $casts = [
        'answered_at' => 'datetime',
        'ended_at' => 'datetime',
        'duration' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * پیدا کردن کاربر بر اساس شماره تلفن
     */
    public function findUserByPhone(): ?User
    {
        if (!$this->customer_number) {
            return null;
        }

        // حذف صفرهای ابتدایی و فرمت‌دهی
        $phone = ltrim($this->customer_number, '0');

        return User::where('phone', 'LIKE', '%' . $phone)
            ->orWhere('phone', 'LIKE', '%' . $this->customer_number)
            ->first();
    }

    /**
     * دریافت نام فارسی وضعیت
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'ringing' => '🔔 در حال زنگ خوردن',
            'answered' => '✅ پاسخ داده شده',
            'missed' => '❌ از دست رفته',
            'busy' => '⏸️ مشغول',
            'failed' => '⚠️ ناموفق',
            default => '❓ نامشخص',
        };
    }

    /**
     * دریافت نام فارسی نوع تماس
     */
    public function getKindLabelAttribute(): string
    {
        return $this->kind === 'in' ? '📥 ورودی' : '📤 خروجی';
    }
}
