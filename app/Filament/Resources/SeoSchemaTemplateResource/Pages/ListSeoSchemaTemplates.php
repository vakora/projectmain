<?php

namespace App\Filament\Resources\SeoSchemaTemplateResource\Pages;

use App\Filament\Resources\SeoSchemaTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSeoSchemaTemplates extends ListRecords
{
    protected static string $resource = SeoSchemaTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
