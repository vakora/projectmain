<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProductCategoryResource\Pages;

use App\Filament\Resources\ProductCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Filament\Schemas\Components\Tabs\Tab;

class ListProductCategories extends ListRecords
{
    protected static string $resource = ProductCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('دسته‌بندی جدید')
                ->icon('heroicon-o-plus'),
        ];
    }

    /**
     * Define tabs for filtering records
     */
    public function getTabs(): array
    {
        return [
            'all' => Tab::make('همه دسته‌بندی‌ها')
                ->badge($this->getModel()::withTrashed()->count())
                ->badgeColor('primary'),

            'active' => Tab::make('فعال')
                ->badge($this->getModel()::query()->where('is_active', true)->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_active', true)),

            'inactive' => Tab::make('غیرفعال')
                ->badge($this->getModel()::query()->where('is_active', false)->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_active', false)),

            'parent' => Tab::make('دسته‌بندی‌های اصلی')
                ->badge($this->getModel()::query()->whereNull('parent_id')->count())
                ->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNull('parent_id')),

            'trashed' => Tab::make('حذف شده‌ها')
                ->badge($this->getModel()::onlyTrashed()->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->onlyTrashed()),
        ];
    }

    /**
     * Get the default active tab
     */
    public function getDefaultActiveTab(): string | int | null
    {
        return 'all';
    }
}
