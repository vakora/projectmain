<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\CreateAction;
use Filament\Schemas\Components\Tabs;
use Illuminate\Database\Eloquent\Builder;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('ایجاد محصول جدید')
                ->icon('heroicon-o-plus'),
        ];
    }

    /**
     * Define tabs for product listing with all statuses + deleted
     */
    public function getTabs(): array
    {
        return [
            'all' => Tabs\Tab::make('همه محصولات')
                ->badge(fn () => $this->getModel()::count())
                ->badgeColor('primary'),

            'published' => Tabs\Tab::make('منتشر شده')
                ->icon('heroicon-o-check-circle')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'published'))
                ->badge(fn () => $this->getModel()::where('status', 'published')->count())
                ->badgeColor('success'),

            'draft' => Tabs\Tab::make('پیش‌نویس')
                ->icon('heroicon-o-pencil-square')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'draft'))
                ->badge(fn () => $this->getModel()::where('status', 'draft')->count())
                ->badgeColor('warning'),

            'out_of_stock' => Tabs\Tab::make('ناموجود')
                ->icon('heroicon-o-x-circle')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'out_of_stock'))
                ->badge(fn () => $this->getModel()::where('status', 'out_of_stock')->count())
                ->badgeColor('danger'),

            'discontinued' => Tabs\Tab::make('توقف تولید')
                ->icon('heroicon-o-archive-box')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'discontinued'))
                ->badge(fn () => $this->getModel()::where('status', 'discontinued')->count())
                ->badgeColor('gray'),

            'deleted' => Tabs\Tab::make('حذف شده')
                ->icon('heroicon-o-trash')
                ->modifyQueryUsing(fn (Builder $query) => $query->onlyTrashed())
                ->badge(fn () => $this->getModel()::onlyTrashed()->count())
                ->badgeColor('danger'),
        ];
    }
}
