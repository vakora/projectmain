<?php

namespace App\Livewire;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

class RichEditorMediaPickerModal extends MediaPickerModal
{
    /**
     * Get media details for selected media IDs
     * This is called from Alpine.js to get full media information
     */
    public function getMediaDetails(array $mediaIds): array
    {
        $mediaItems = Media::whereIn('id', $mediaIds)->get();

        return $mediaItems->map(function ($media) {
            return [
                'id' => $media->id,
                'url' => $media->getUrl(),
                'name' => $media->name,
                'alt' => $media->getCustomProperty('alt', $media->name),
                'mime_type' => $media->mime_type,
            ];
        })->toArray();
    }
}
