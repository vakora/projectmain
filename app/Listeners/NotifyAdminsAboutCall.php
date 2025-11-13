<?php

namespace App\Listeners;

use App\Events\IncomingCallReceived;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class NotifyAdminsAboutCall
{
    public function handle(IncomingCallReceived $event): void
    {
        // پیدا کردن ادمین‌های پشتیبانی که شماره داخلی دارند
        $supportAdmins = User::whereHas('roles', function ($query) {
                $query->whereIn('slug', ['admin', 'support', 'operator']);
            })
            ->where('status', 'active')
            ->get();

        foreach ($supportAdmins as $admin) {
            // ارسال نوتیفیکیشن Filament
            Notification::make()
                ->title('📞 تماس ورودی جدید!')
                ->body(
                    $event->caller
                        ? "تماس از: {$event->caller->name} ({$event->callLog->customer_number})"
                        : "تماس از شماره: {$event->callLog->customer_number}"
                )
                ->icon('heroicon-o-phone')
                ->iconColor('success')
                ->actions([
                    Action::make('view')
                        ->label('مشاهده اطلاعات')
                        ->url(route('filament.admin.pages.call-popup'), shouldOpenInNewTab: false)
                        ->color('primary'),

                    Action::make('profile')
                        ->label('پروفایل مشتری')
                        ->url(
                            $event->caller
                                ? route('filament.admin.resources.users.view', $event->caller->id)
                                : '#',
                            shouldOpenInNewTab: true
                        )
                        ->color('info')
                        ->visible(fn () => $event->caller !== null),
                ])
                ->persistent() // نوتیفیکیشن تا زمانی که کاربر ببندد، باقی می‌ماند
                ->duration(15000) // 15 ثانیه
                ->sendToDatabase($admin); // ذخیره در دیتابیس
        }

        Log::info('🔔 Notifications sent to support admins', [
            'call_log_id' => $event->callLog->id,
            'admins_count' => $supportAdmins->count(),
        ]);
    }
}
