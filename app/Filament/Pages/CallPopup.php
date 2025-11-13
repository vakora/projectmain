<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Widgets\ActiveCallsWidget;
use App\Models\CallLog;
use App\Models\User;
use Filament\Pages\Page;
use Filament\Support\Enums\MaxWidth;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\On;

class CallPopup extends Page
{

    protected static ?string $navigationLabel = 'تماس‌های فعال';

    protected static ?string $title = 'مانیتور تماس‌ها';

    protected string $view = 'filament.pages.call-popup';

    /**
     * @return array<class-string<Widget> | WidgetConfiguration>
     */
    protected function getHeaderWidgets(): array
    {
        return [
            ActiveCallsWidget::class,
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return 'پشتیبانی کاربران';
    }
    public ?array $activeCall = null;
    public ?User $caller = null;
    public ?CallLog $callLog = null;

    // شماره داخلی کاربر فعلی (باید از دیتابیس یا تنظیمات بیاید)
    public string $userExtension = '222'; // مثال

    public function mount(): void
    {
        $this->checkForActiveCalls();
    }

    #[On('check-active-calls')]
    public function checkForActiveCalls(): void
    {
        $this->activeCall = Cache::get("active_call_{$this->userExtension}");

        if ($this->activeCall) {
            if (isset($this->activeCall['user_id'])) {
                $this->caller = User::with(['orders', 'tickets', 'addresses'])
                    ->find($this->activeCall['user_id']);
            }

            $this->callLog = CallLog::find($this->activeCall['call_log_id']);
        } else {
            $this->caller = null;
            $this->callLog = null;
        }
    }


    /**
     * Refresh هر 3 ثانیه برای چک کردن تماس‌های جدید
     */
    public function getPollingInterval(): ?string
    {
        return '3s';
    }
}
