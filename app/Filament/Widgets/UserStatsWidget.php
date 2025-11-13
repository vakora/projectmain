<?php
// app/Filament/Widgets/UserStatsWidget.php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UserStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;
    protected ?string $pollingInterval = '30s'; // ✅ Non-static in v4

    protected function getStats(): array
    {
        $totalUsers = User::count();
        $activeUsers = User::where('status', 'active')->count();

        $newUsersThisMonth = User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $lastMonthUsers = User::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();

        $growthPercentage = $lastMonthUsers > 0
            ? round((($newUsersThisMonth - $lastMonthUsers) / $lastMonthUsers) * 100, 1)
            : 0;

        $verifiedUsers = User::whereNotNull('email_verified_at')
            ->whereNotNull('phone_verified_at')
            ->count();

        $legalUsers = User::where('is_legal_user', true)->count();
        $vendorUsers = User::where('user_type', 'vendor')->count();

        return [
            Stat::make('کل کاربران', number_format($totalUsers))
                ->description('تعداد کل کاربران ثبت‌شده')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->chart($this->getUsersChartData()),

            Stat::make('کاربران فعال', number_format($activeUsers))
                ->description(sprintf('%.1f%% از کل کاربران', ($activeUsers / max($totalUsers, 1)) * 100))
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('کاربران جدید (ماه جاری)', number_format($newUsersThisMonth))
                ->description($growthPercentage >= 0 ? "+{$growthPercentage}% نسبت به ماه قبل" : "{$growthPercentage}% نسبت به ماه قبل")
                ->descriptionIcon($growthPercentage >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($growthPercentage >= 0 ? 'success' : 'danger'),

            Stat::make('کاربران تایید شده', number_format($verifiedUsers))
                ->description(sprintf('%.1f%% از کل کاربران', ($verifiedUsers / max($totalUsers, 1)) * 100))
                ->descriptionIcon('heroicon-m-shield-check')
                ->color('info'),

            Stat::make('کاربران حقوقی', number_format($legalUsers))
                ->description('کاربران با پروفایل حقوقی')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('warning'),

            Stat::make('فروشندگان', number_format($vendorUsers))
                ->description('کاربران با نقش فروشنده')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('purple'),
        ];
    }

    protected function getUsersChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = User::whereDate('created_at', $date->toDateString())->count();
            $data[] = $count;
        }
        return $data;
    }
}
