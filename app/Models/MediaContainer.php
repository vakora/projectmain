<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class MediaContainer extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['name'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('gallery');
        $this->addMediaCollection('default');
    }

    /**
     * Get or create a global media container for the gallery
     */
    public static function getOrCreateContainer(): self
    {
        return self::firstOrCreate(
            ['name' => 'global_media_container'],
            ['name' => 'global_media_container']
        );
    }
}
