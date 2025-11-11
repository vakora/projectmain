<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

/**
 * Edit Page Resource Page
 *
 * Handles editing of Page records with automatic SEO meta data hydration.
 */
class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    /**
     * Get the actions available on the page.
     *
     * @return array<\Filament\Actions\Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Mutate form data before filling the form (loading existing record).
     * This hydrates SEO meta fields from the related SeoMeta model.
     *
     * @param array $data
     * @return array
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load SEO meta data if it exists
        if ($this->record->seoMeta()->exists()) {
            $seoMeta = $this->record->seoMeta->first();

            $data['seo_title'] = $seoMeta->title;
            $data['seo_description'] = $seoMeta->description;
            $data['seo_keywords'] = $seoMeta->keywords;
            $data['seo_image'] = $seoMeta->og_image;
        }

        return $data;
    }

    /**
     * Mutate form data before saving (optional - for data transformation).
     * The actual SEO meta save is handled by the Page model's boot() method.
     *
     * @param array $data
     * @return array
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // You can add any pre-save transformations here if needed
        // The model's boot() method will handle SEO meta sync automatically

        return $data;
    }

    /**
     * Hook after the record is saved.
     * You can add custom logic here if needed.
     *
     * @return void
     */
    protected function afterSave(): void
    {
        // Optional: Add success notification or custom logic
        // The SEO meta is already saved via model events
    }

    /**
     * Get the success notification message.
     *
     * @return string|null
     */
    protected function getSavedNotificationTitle(): ?string
    {
        return 'صفحه با موفقیت ویرایش شد';
    }
}
