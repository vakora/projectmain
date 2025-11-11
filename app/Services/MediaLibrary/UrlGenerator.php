<?php

namespace App\Services\MediaLibrary;

use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class UrlGenerator
{
    public function getUrl(Media $media, string $conversion = ''): string
    {
        if ($conversion && $media->hasGeneratedConversion($conversion)) {
            return Storage::disk($media->conversions_disk ?? $media->disk)
                ->url($media->getConversionPath($conversion));
        }

        return Storage::disk($media->disk)->url($media->getPath());
    }

    public function getTemporaryUrl(Media $media, \DateTimeInterface $expiration, string $conversion = ''): string
    {
        $path = $conversion ? $media->getConversionPath($conversion) : $media->getPath();
        $disk = $conversion && $media->conversions_disk ? $media->conversions_disk : $media->disk;

        return Storage::disk($disk)->temporaryUrl($path, $expiration);
    }
}
