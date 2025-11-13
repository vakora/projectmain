<?php
// app/Filament/Widgets/OrderStatsWidget.php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderStatsWidget extends BaseWidget
{
    protected static ?int $sort = 3;
    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('order_status', 'pending')->count();
        $completedOrders = Order::where('order_status', 'completed')->count();

        $todayOrders = Order::whereDate('created_at', today())->count();

        $todayRevenue = Order::whereDate('created_at', today())
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        $monthRevenue = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        $lastMonthRevenue = Order::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        $revenueGrowth = $lastMonthRevenue > 0
            ? round((($monthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1)
            : 0;

        $avgOrderValue = Order::where('payment_status', 'paid')->avg('total_amount');

        return [
            Stat::make('کل سفارشات', number_format($totalOrders))
                ->description('تعداد کل سفارشات ثبت شده')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('primary')
                ->chart($this->getOrdersChartData()),

            Stat::make('سفارشات در انتظار', number_format($pendingOrders))
                ->description('نیاز به بررسی')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingOrders > 10 ? 'warning' : 'info'),

            Stat::make('سفارشات تکمیل شده', number_format($completedOrders))
                ->description(sprintf('%.1f%% از کل سفارشات', ($completedOrders / max($totalOrders, 1)) * 100))
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('سفارشات امروز', number_format($todayOrders))
                ->description(sprintf('فروش: %s تومان', number_format($todayRevenue, 0)))
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),

            Stat::make('درآمد ماه جاری', number_format($monthRevenue, 0) . ' تومان')
                ->description($revenueGrowth >= 0 ? "+{$revenueGrowth}% نسبت به ماه قبل" : "{$revenueGrowth}% نسبت به ماه قبل")
                ->descriptionIcon($revenueGrowth >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($revenueGrowth >= 0 ? 'success' : 'danger'),

            Stat::make('میانگین ارزش سفارش', number_format($avgOrderValue, 0) . ' تومان')
                ->description('بر اساس سفارشات پرداخت شده')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('purple'),
        ];
    }

    protected function getOrdersChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Order::whereDate('created_at', $date->toDateString())->count();
            $data[] = $count;
        }
        return $data;
    }
}
