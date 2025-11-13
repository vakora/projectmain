<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaController extends Controller
{
    /**
     * Get multiple media items by their IDs
     */
    public function batch(Request $request): JsonResponse
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:media,id',
        ]);

        $mediaItems = Media::whereIn('id', $request->ids)->get();

        $result = $mediaItems->map(function ($media) {
            return [
                'id' => $media->id,
                'url' => $media->getUrl(),
                'name' => $media->name,
                'alt' => $media->getCustomProperty('alt', $media->name),
                'mime_type' => $media->mime_type,
            ];
        });

        return response()->json($result);
    }

    /**
     * Get single media item
     */
    public function show(int $id): JsonResponse
    {
        $media = Media::findOrFail($id);

        return response()->json([
            'id' => $media->id,
            'url' => $media->getUrl(),
            'name' => $media->name,
            'alt' => $media->getCustomProperty('alt', $media->name),
            'mime_type' => $media->mime_type,
        ]);
    }
}
