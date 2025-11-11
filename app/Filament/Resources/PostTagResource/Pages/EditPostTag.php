<?php

namespace App\Filament\Resources\PostTagResource\Pages;

use App\Filament\Resources\PostTagResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPostTag extends EditRecord
{
    protected static string $resource = PostTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'برچسب با موفقیت ویرایش شد';
    }

    /**
     * Hydrate SEO data before filling the form
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load SEO metadata if exists
        if ($this->record->seoMeta) {
            $data['seoMeta'] = [
                'meta_title' => $this->record->seoMeta->meta_title,
                'meta_description' => $this->record->seoMeta->meta_description,
                'meta_keywords' => $this->record->seoMeta->meta_keywords,
                'canonical_url' => $this->record->seoMeta->canonical_url,
                'og_image' => $this->record->seoMeta->og_image,
                'noindex' => $this->record->seoMeta->noindex ?? false,
                'nofollow' => $this->record->seoMeta->nofollow ?? false,
            ];
        }

        return $data;
    }
}
