<?php

namespace App\Filament\Resources\VendorResource\Pages;

use App\Filament\Resources\VendorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Filament\Schemas\Components\Tabs;
use Illuminate\Database\Eloquent\Builder;

class ListVendors extends ListRecords
{
    protected static string $resource = VendorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('ایجاد فروشنده جدید')
                ->icon('heroicon-o-plus'),
        ];
    }

    /**
     * ✅ Define tabs for vendor listing
     */
    public function getTabs(): array
    {
        return [
            'all' => Tabs\Tab::make('همه فروشندگان')
                ->icon('heroicon-o-shopping-bag')
                ->badge(fn() => \App\Models\Vendor::withTrashed()->count())
                ->badgeColor('primary'),

            'active' =>  Tabs\Tab::make('فعال')
                ->icon('heroicon-o-check-circle')
                ->modifyQueryUsing(fn(Builder $query) => $query->whereNull('deleted_at'))
                ->badge(fn() => \App\Models\Vendor::whereNull('deleted_at')->count())
                ->badgeColor('success'),

            'approved' =>  Tabs\Tab::make('تایید شده')
                ->icon('heroicon-o-shield-check')
                ->modifyQueryUsing(fn(Builder $query) => $query
                    ->whereNull('deleted_at')
                    ->where('status', 'approved')
                )
                ->badge(fn() => \App\Models\Vendor::where('status', 'approved')->count())
                ->badgeColor('success'),

            'pending' =>  Tabs\Tab::make('در انتظار تایید')
                ->icon('heroicon-o-clock')
                ->modifyQueryUsing(fn(Builder $query) => $query
                    ->whereNull('deleted_at')
                    ->where('status', 'pending')
                )
                ->badge(fn() => \App\Models\Vendor::where('status', 'pending')->count())
                ->badgeColor('warning'),

            'featured' =>  Tabs\Tab::make('ویژه')
                ->icon('heroicon-o-star')
                ->modifyQueryUsing(fn(Builder $query) => $query
                    ->whereNull('deleted_at')
                    ->where('is_featured', true)
                )
                ->badge(fn() => \App\Models\Vendor::where('is_featured', true)->count())
                ->badgeColor('warning'),

            'trashed' =>  Tabs\Tab::make('حذف شده‌ها')
                ->icon('heroicon-o-trash')
                ->modifyQueryUsing(fn(Builder $query) => $query->onlyTrashed())
                ->badge(fn() => \App\Models\Vendor::onlyTrashed()->count())
                ->badgeColor('danger'),
        ];
    }
}
