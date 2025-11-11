<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }

    /**
     * Hydrate SEO fields from the polymorphic relationship
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load SEO meta data if exists
        if ($this->record->seoMeta) {
            $seoData = $this->record->seoMeta->toArray();

            // Remove unwanted fields
            unset($seoData['id'], $seoData['metable_type'], $seoData['metable_id'], $seoData['created_at'], $seoData['updated_at']);

            // Merge into form data under 'seoMeta' key
            $data['seoMeta'] = $seoData;
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
