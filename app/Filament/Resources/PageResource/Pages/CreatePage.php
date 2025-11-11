<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use Filament\Resources\Pages\CreateRecord;

/**
 * Create Page Resource Page
 *
 * Handles creation of new Page records with automatic SEO meta data saving.
 */
class CreatePage extends CreateRecord
{
    protected static string $resource = PageResource::class;

    /**
     * Mutate form data before creating the record.
     * You can add any pre-creation transformations here.
     *
     * @param array $data
     * @return array
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set default author if not provided
        if (empty($data['author_id'])) {
            $data['author_id'] = auth()->id();
        }

        // The model's boot() method will handle SEO meta creation automatically
        return $data;
    }

    /**
     * Hook after the record is created.
     * You can add custom logic here if needed.
     *
     * @return void
     */
    protected function afterCreate(): void
    {
        // Optional: Add success notification or custom logic
        // The SEO meta is already created via model events
    }

    /**
     * Get the success notification message.
     *
     * @return string|null
     */
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'صفحه با موفقیت ایجاد شد';
    }

    /**
     * Redirect after creating the record.
     *
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        // Redirect to edit page after creation
        return $this->getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }
}
