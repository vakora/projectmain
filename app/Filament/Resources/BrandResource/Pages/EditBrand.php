<?php

namespace App\Filament\Resources\BrandResource\Pages;

use App\Filament\Resources\BrandResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBrand extends EditRecord
{
    protected static string $resource = BrandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('حذف'),
            Actions\RestoreAction::make()
                ->label('بازیابی'),
            Actions\ForceDeleteAction::make()
                ->label('حذف دائمی'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'برند با موفقیت بروزرسانی شد';
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load SEO Meta
        if ($this->record->seoMeta) {
            $data['seoMeta'] = $this->record->seoMeta->toArray();
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Handle SEO Meta update
        if (isset($data['seoMeta'])) {
            $seoData = $data['seoMeta'];
            unset($data['seoMeta']);

            if ($this->record->seoMeta) {
                $this->record->seoMeta->update($seoData);
            } else {
                $this->record->seoMeta()->create($seoData);
            }
        }

        return $data;
    }
}
