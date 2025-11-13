<?php
// app/Filament/Widgets/PostStatsWidget.php

namespace App\Filament\Widgets;

use App\Models\Post;
use App\Models\PostCategory;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PostStatsWidget extends BaseWidget
{
    protected static ?int $sort = 4;
    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $totalPosts = Post::count();
        $publishedPosts = Post::where('status', 'published')->count();
        $draftPosts = Post::where('status', 'draft')->count();

        $totalViews = Post::sum('views_count');
        $avgViews = $publishedPosts > 0 ? round($totalViews / $publishedPosts) : 0;
        $totalCategories = PostCategory::count();

        return [
            Stat::make('کل مطالب', number_format($totalPosts))
                ->description("📚 {$totalCategories} دسته‌بندی")
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary')
                ->chart($this->getPostsChartData()),

            Stat::make('مطالب منتشر شده', number_format($publishedPosts))
                ->description(sprintf('%.1f%% از کل مطالب', ($publishedPosts / max($totalPosts, 1)) * 100))
                ->descriptionIcon('heroicon-m-eye')
                ->color('success'),

            Stat::make('پیش‌نویس‌ها', number_format($draftPosts))
                ->description('نیاز به بررسی')
                ->descriptionIcon('heroicon-m-pencil-square')
                ->color('warning'),

            Stat::make('کل بازدیدها', number_format($totalViews))
                ->description(sprintf('میانگین: %s بازدید', number_format($avgViews)))
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('purple'),
        ];
    }

    protected function getPostsChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Post::where('status', 'published')
                ->whereDate('published_at', $date->toDateString())
                ->count();
            $data[] = $count;
        }
        return $data;
    }
}
