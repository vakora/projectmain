<?php

namespace App\Services\MediaLibrary;

use App\Models\Media;

class PathGenerator
{
    public function getPath(Media $media): string
    {
        return $this->getBasePath($media) . '/' . $media->file_name;
    }

    public function getPathForConversions(Media $media): string
    {
        return $this->getBasePath($media) . '/conversions';
    }

    protected function getBasePath(Media $media): string
    {
        $modelType = str_replace('\\', '_', $media->model_type);

        return implode('/', array_filter([
            $modelType,
            $media->model_id,
            $media->collection_name,
        ]));
    }
}
