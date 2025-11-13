<?php
// app/Filament/Widgets/RevenueChartWidget.php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class RevenueChartWidget extends ChartWidget
{
    protected static ?int $sort = 5;

    // ✅ All non-static in Filament v4
    protected ?string $heading = 'نمودار درآمد (30 روز اخیر)';
    protected ?string $pollingInterval = '60s';
    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $data = [];
        $labels = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);

            $revenue = Order::whereDate('created_at', $date->toDateString())
                ->where('payment_status', 'paid')
                ->sum('total_amount');

            $data[] = round($revenue / 1000000, 2);
            $labels[] = $date->format('j M');
        }

        return [
            'datasets' => [
                [
                    'label' => 'درآمد (میلیون تومان)',
                    'data' => $data,
                    'fill' => 'start',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
