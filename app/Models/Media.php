<?php

namespace App\Models;

use Spatie\MediaLibrary\MediaCollections\Models\Media as BaseMedia;

class Media extends BaseMedia
{
    // Add custom methods or attributes here

    public function getDescriptionAttribute(): ?string
    {
        return $this->getCustomProperty('description');
    }

    public function getAltTextAttribute(): ?string
    {
        return $this->getCustomProperty('alt_text');
    }
}
