<?php

namespace App\Filament\Pages\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Cache;

class ActiveCallsWidget extends Widget
{
    protected string $view = 'filament.widgets.active-calls-widget';

    protected static ?int $sort = -1; // نمایش در بالای صفحه

    protected int | string | array $columnSpan = 'full';

    public function getActiveCalls(): array
    {
        $activeCalls = [];

        // جستجو در تمام Cache Keys مربوط به تماس‌های فعال
        $cacheKeys = Cache::get('active_call_keys', []);

        foreach ($cacheKeys as $key) {
            $callData = Cache::get($key);
            if ($callData) {
                $activeCalls[] = $callData;
            }
        }

        return $activeCalls;
    }

    // Polling هر 2 ثانیه
    protected function getPollingInterval(): ?string
    {
        return '2s';
    }
}
