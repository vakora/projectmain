<?php
// app/Filament/Widgets/ProductStatsWidget.php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductStatsWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $totalProducts = Product::count();
        $activeProducts = Product::where('status', 'published')->count();
        $featuredProducts = Product::where('is_featured', true)->count();

        $outOfStock = Product::where('stock_quantity', '<=', 0)->count();
        $lowStock = Product::where('stock_quantity', '>', 0)
            ->where('stock_quantity', '<', 10)
            ->count();

        $avgPrice = Product::where('status', 'published')
            ->whereNotNull('price')
            ->avg('price');

        $inventoryValue = Product::where('status', 'published')
            ->whereNotNull('price')
            ->selectRaw('SUM(price * stock_quantity) as total')
            ->value('total') ?? 0;

        return [
            Stat::make('کل محصولات', number_format($totalProducts))
                ->description('تعداد کل محصولات')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary')
                ->chart($this->getProductsChartData()),

            Stat::make('محصولات فعال', number_format($activeProducts))
                ->description(sprintf('%.1f%% از کل محصولات', ($activeProducts / max($totalProducts, 1)) * 100))
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),

            Stat::make('محصولات ویژه', number_format($featuredProducts))
                ->description('محصولات برجسته شده')
                ->descriptionIcon('heroicon-m-star')
                ->color('warning'),

            Stat::make('ناموجود', number_format($outOfStock))
                ->description($lowStock > 0 ? "⚠️ {$lowStock} محصول موجودی کم" : 'محصولات اتمام موجودی')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($outOfStock > 50 ? 'danger' : 'warning'),

            Stat::make('میانگین قیمت', number_format($avgPrice, 0) . ' تومان')
                ->description(sprintf('ارزش کل: %s تومان', number_format($inventoryValue, 0)))
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('purple'),
        ];
    }

    protected function getProductsChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Product::whereDate('created_at', $date->toDateString())->count();
            $data[] = $count;
        }
        return $data;
    }
}
