<?php

namespace App\Filament\Resources\ShippingMethodResource\Pages;

use App\Filament\Resources\ShippingMethodResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListShippingMethods extends ListRecords
{
    protected static string $resource = ShippingMethodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('روش حمل و نقل جدید'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('همه')
                ->icon('heroicon-o-list-bullet')
                ->badge(fn () => static::getResource()::getEloquentQuery()->count()),

            'active' => Tab::make('فعال')
                ->icon('heroicon-o-check-circle')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNull('deleted_at'))
                ->badge(fn () => static::getResource()::getEloquentQuery()->whereNull('deleted_at')->count()),

            'deleted' => Tab::make('حذف شده')
                ->icon('heroicon-o-trash')
                ->modifyQueryUsing(fn (Builder $query) => $query->onlyTrashed())
                ->badge(fn () => static::getResource()::getEloquentQuery()->onlyTrashed()->count())
                ->badgeColor('danger'),
        ];
    }
}
