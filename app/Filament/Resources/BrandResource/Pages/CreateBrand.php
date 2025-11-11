<?php

namespace App\Filament\Resources\BrandResource\Pages;

use App\Filament\Resources\BrandResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBrand extends CreateRecord
{
    protected static string $resource = BrandResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'برند با موفقیت ایجاد شد';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Handle SEO Meta creation
        if (!empty($data['seoMeta'])) {
            $seoData = $data['seoMeta'];
            unset($data['seoMeta']);
            $data['seo_meta'] = $seoData;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $record = $this->record;

        // Create SEO Meta if provided
        if (isset($this->data['seo_meta'])) {
            $record->seoMeta()->create($this->data['seo_meta']);
        }
    }
}
