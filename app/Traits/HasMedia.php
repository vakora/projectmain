<?php

namespace App\Traits;

use App\Jobs\GenerateMediaConversions;
use App\Models\Media;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

trait HasMedia
{
    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'model')->orderBy('order_column');
    }

    /*
    |--------------------------------------------------------------------------
    | Add Media Methods
    |--------------------------------------------------------------------------
    */
    public function addMedia(UploadedFile|string $file, string $collectionName = 'default'): Media
    {
        if (is_string($file)) {
            return $this->addMediaFromUrl($file, $collectionName);
        }

        return $this->addMediaFromUploadedFile($file, $collectionName);
    }

    protected function addMediaFromUploadedFile(UploadedFile $file, string $collectionName): Media
    {
        // Validate file
        $this->validateMedia($file);

        // Generate filename
        $fileName = $this->generateFileName($file);
        $disk = config('media-library.disk');

        // Store file
        $pathGenerator = app(config('media-library.path_generator'));
        $tempMedia = $this->createTempMediaInstance($file, $fileName, $collectionName);
        $path = $pathGenerator->getPath($tempMedia);

        Storage::disk($disk)->putFileAs(
            dirname($path),
            $file,
            basename($path)
        );

        // Get image dimensions if image
        $dimensions = $this->getImageDimensions($file);

        // Create media record
        $media = $this->media()->create([
            'uuid' => (string) Str::uuid(),
            'collection_name' => $collectionName,
            'name' => $this->getMediaName($file),
            'file_name' => $fileName,
            'mime_type' => $file->getMimeType(),
            'disk' => $disk,
            'conversions_disk' => config('media-library.conversions_disk'),
            'size' => $file->getSize(),
            'width' => $dimensions['width'] ?? null,
            'height' => $dimensions['height'] ?? null,
            'order_column' => $this->getNextMediaOrderColumn($collectionName),
        ]);

        // Generate conversions
        if ($media->isImage()) {
            if (config('media-library.queue_conversions')) {
                GenerateMediaConversions::dispatch($media);
            } else {
                $this->generateConversions($media, $file);
            }
        }

        return $media;
    }

    protected function addMediaFromUrl(string $url, string $collectionName): Media
    {
        $contents = file_get_contents($url);
        $fileName = basename(parse_url($url, PHP_URL_PATH));
        $disk = config('media-library.disk');

        // Create temp file
        $tempPath = tempnam(sys_get_temp_dir(), 'media');
        file_put_contents($tempPath, $contents);

        $uploadedFile = new UploadedFile(
            $tempPath,
            $fileName,
            mime_content_type($tempPath),
            null,
            true
        );

        $media = $this->addMediaFromUploadedFile($uploadedFile, $collectionName);

        @unlink($tempPath);

        return $media;
    }

    /*
    |--------------------------------------------------------------------------
    | Get Media Methods
    |--------------------------------------------------------------------------
    */
    public function getMedia(string $collectionName = '', array $filters = []): Collection
    {
        $query = $this->media();

        if ($collectionName) {
            $query->where('collection_name', $collectionName);
        }

        foreach ($filters as $key => $value) {
            $query->where($key, $value);
        }

        return $query->get();
    }

    public function getFirstMedia(string $collectionName = 'default'): ?Media
    {
        return $this->media()
            ->where('collection_name', $collectionName)
            ->orderBy('order_column')
            ->first();
    }

    public function getFirstMediaUrl(string $collectionName = 'default', string $conversion = ''): string
    {
        $media = $this->getFirstMedia($collectionName);

        if (!$media) {
            return $this->getMediaFallbackUrl($collectionName);
        }

        return $media->getUrl($conversion);
    }

    public function getMediaUrl(int $mediaId, string $conversion = ''): ?string
    {
        $media = $this->media()->find($mediaId);

        return $media?->getUrl($conversion);
    }

    /*
    |--------------------------------------------------------------------------
    | Media Management Methods
    |--------------------------------------------------------------------------
    */
    public function clearMediaCollection(string $collectionName = 'default'): static
    {
        $this->media()
            ->where('collection_name', $collectionName)
            ->get()
            ->each->delete();

        return $this;
    }

    public function clearMediaCollectionExcept(string $collectionName, array $excludedIds): static
    {
        $this->media()
            ->where('collection_name', $collectionName)
            ->whereNotIn('id', $excludedIds)
            ->get()
            ->each->delete();

        return $this;
    }

    public function hasMedia(string $collectionName = ''): bool
    {
        if ($collectionName) {
            return $this->media()->where('collection_name', $collectionName)->exists();
        }

        return $this->media()->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Conversion Methods
    |--------------------------------------------------------------------------
    */
    protected function generateConversions(Media $media, UploadedFile $file): void
    {
        $conversions = config('media-library.image_conversions', []);
        $generatedConversions = [];

        foreach ($conversions as $conversionName => $config) {
            try {
                $image = Image::make($file->getRealPath());

                // Apply dimensions
                if ($config['crop'] ?? false) {
                    $image->fit($config['width'] ?? null, $config['height'] ?? null);
                } else {
                    $image->resize(
                        $config['width'] ?? null,
                        $config['height'] ?? null,
                        function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        }
                    );
                }

                // Save conversion
                $conversionPath = $media->getConversionPath($conversionName);
                $format = $config['format'] ?? pathinfo($media->file_name, PATHINFO_EXTENSION);
                $quality = $config['quality'] ?? 90;

                $image->encode($format, $quality);

                Storage::disk($media->conversions_disk ?? $media->disk)
                    ->put($conversionPath, $image->stream());

                $generatedConversions[$conversionName] = true;
            } catch (\Exception $e) {
                \Log::error("Failed to generate conversion {$conversionName} for media {$media->id}: " . $e->getMessage());
                $generatedConversions[$conversionName] = false;
            }
        }

        $media->update(['generated_conversions' => $generatedConversions]);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */
    protected function validateMedia(UploadedFile $file): void
    {
        $maxSize = config('media-library.max_file_size') * 1024; // Convert KB to bytes
        $allowedMimes = config('media-library.allowed_mime_types');

        if ($file->getSize() > $maxSize) {
            throw new \InvalidArgumentException(
                "File size exceeds maximum allowed size of " . config('media-library.max_file_size') . "KB"
            );
        }

        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \InvalidArgumentException(
                "File type {$file->getMimeType()} is not allowed"
            );
        }
    }

    protected function generateFileName(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));

        return $baseName . '-' . time() . '-' . Str::random(8) . '.' . $extension;
    }

    protected function getMediaName(UploadedFile $file): string
    {
        return pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
    }

    protected function getNextMediaOrderColumn(string $collectionName): int
    {
        $max = $this->media()
            ->where('collection_name', $collectionName)
            ->max('order_column');

        return $max ? $max + 1 : 1;
    }

    protected function getImageDimensions(UploadedFile $file): array
    {
        if (!str_starts_with($file->getMimeType(), 'image/')) {
            return [];
        }

        try {
            $image = Image::make($file->getRealPath());
            return [
                'width' => $image->width(),
                'height' => $image->height(),
            ];
        } catch (\Exception $e) {
            return [];
        }
    }

    protected function createTempMediaInstance(UploadedFile $file, string $fileName, string $collectionName): Media
    {
        return new Media([
            'model_type' => get_class($this),
            'model_id' => $this->getKey(),
            'collection_name' => $collectionName,
            'file_name' => $fileName,
        ]);
    }

    protected function getMediaFallbackUrl(string $collectionName = 'default'): string
    {
        return asset('images/placeholder.png');
    }
}
