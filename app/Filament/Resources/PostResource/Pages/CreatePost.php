<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;

    /**
     * Set default SEO values
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set default robots settings if not provided
        if (!isset($data['seoMeta']['robots_index'])) {
            $data['seoMeta']['robots_index'] = true;
        }

        if (!isset($data['seoMeta']['robots_follow'])) {
            $data['seoMeta']['robots_follow'] = true;
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
