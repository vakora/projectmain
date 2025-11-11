<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProductTagResource\Pages;

use App\Filament\Resources\ProductTagResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\CreateAction;

class ListProductTags extends ListRecords
{
    protected static string $resource = ProductTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('ایجاد محصول جدید')
                ->icon('heroicon-o-plus'),
        ];
    }
}
