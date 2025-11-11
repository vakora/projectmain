# Media Library Usage Guide

## Overview

This media library system provides a comprehensive solution for managing images, videos, and documents in your Filament panel. It includes:

- **Media Gallery Page**: A dedicated page for uploading and managing all media files
- **Media Picker Component**: A reusable form field for selecting media in other resources
- **Rich Editor Integration**: Ability to use media library files in Filament's rich editor

## Features

✅ Upload images, videos, and documents (up to 50MB per file)
✅ Organize media into collections
✅ Filter by file type, collection, and search
✅ View detailed information about each file
✅ Edit metadata (title, alt text, description, etc.)
✅ Download files
✅ Copy URLs to clipboard
✅ Track views and downloads
✅ Mark files as featured
✅ Public/Private/Unlisted visibility options

## Supported File Types

### Images
- JPEG (.jpg, .jpeg)
- PNG (.png)
- WebP (.webp)
- GIF (.gif)
- SVG (.svg)

### Videos
- MP4 (.mp4)
- MPEG (.mpeg)
- QuickTime (.mov)
- AVI (.avi)
- WebM (.webm)

### Documents
- PDF (.pdf)
- Word (.doc, .docx)
- Excel (.xls, .xlsx)
- PowerPoint (.ppt, .pptx)
- Text (.txt)
- CSV (.csv)

## Using the Media Gallery Page

### Accessing the Media Gallery

Navigate to **Media Management > Media Library** in your Filament panel.

### Uploading Files

1. Click the **"Upload New File"** button in the top right
2. Select up to 10 files (max 50MB each)
3. Choose a collection name (e.g., "products", "posts", "documents")
4. Optionally mark files as featured
5. Choose whether to add to public gallery
6. Click **"Upload"**

### Filtering Media

Use the filter bar to:
- **Search**: Find files by name, title, or alt text
- **File Type**: Filter by images, videos, or documents
- **Collection**: Filter by collection name
- **Sort**: Order by latest, oldest, name, or size

### Viewing File Details

Click on any file to view:
- Full preview (for images and videos)
- File information (name, type, size, collection)
- URL for embedding
- Edit and delete options

### Editing File Metadata

1. Click on a file to open details
2. Click the **"Edit Information"** button
3. Update:
   - Title
   - Alt text (important for SEO)
   - Description
   - Caption
   - Featured status
   - Gallery category
   - Tags
   - Visibility (public/private/unlisted)
4. Click **"Save"**

## Using the Media Picker in Forms

### Basic Usage

```php
use App\Filament\Forms\Components\MediaPicker;

MediaPicker::make('featured_image')
    ->label('Featured Image')
```

### Single Image Selection

```php
MediaPicker::make('featured_image')
    ->label('Featured Image')
    ->fileType('image') // Only show images
```

### Multiple Images Selection

```php
MediaPicker::make('gallery_images')
    ->label('Gallery Images')
    ->multiple() // Allow multiple selection
    ->fileType('image')
```

### Filter by Collection

```php
MediaPicker::make('product_image')
    ->label('Product Image')
    ->fileType('image')
    ->collection('products') // Only show files from 'products' collection
```

### Video Selection

```php
MediaPicker::make('video')
    ->label('Video')
    ->fileType('video')
```

### Document Selection

```php
MediaPicker::make('attachment')
    ->label('Attachment')
    ->fileType('document')
```

### All File Types

```php
MediaPicker::make('media')
    ->label('Media File')
    // No fileType() means all types are shown
```

## Example: Product Resource with Media

```php
<?php

namespace App\Filament\Resources;

use App\Filament\Forms\Components\MediaPicker;
use Filament\Forms;
use Filament\Resources\Resource;

class ProductResource extends Resource
{
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Product Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required(),
                        
                        Forms\Components\RichEditor::make('description')
                            ->required(),
                    ]),
                
                Forms\Components\Section::make('Media')
                    ->schema([
                        // Single featured image
                        MediaPicker::make('featured_image_id')
                            ->label('Featured Image')
                            ->fileType('image')
                            ->collection('products'),
                        
                        // Multiple gallery images
                        MediaPicker::make('gallery_image_ids')
                            ->label('Gallery Images')
                            ->multiple()
                            ->fileType('image')
                            ->collection('products'),
                        
                        // Product video
                        MediaPicker::make('video_id')
                            ->label('Product Video')
                            ->fileType('video')
                            ->collection('products'),
                        
                        // Product manual/documentation
                        MediaPicker::make('manual_id')
                            ->label('Product Manual')
                            ->fileType('document')
                            ->collection('products'),
                    ]),
            ]);
    }
}
```

## Example: Post Resource with Media

```php
<?php

namespace App\Filament\Resources;

use App\Filament\Forms\Components\MediaPicker;
use Filament\Forms;
use Filament\Resources\Resource;

class PostResource extends Resource
{
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required(),
                
                MediaPicker::make('featured_image_id')
                    ->label('Featured Image')
                    ->fileType('image')
                    ->collection('posts'),
                
                Forms\Components\RichEditor::make('content')
                    ->required()
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'link',
                        'bulletList',
                        'orderedList',
                        'h2',
                        'h3',
                    ]),
                
                MediaPicker::make('attachment_ids')
                    ->label('Attachments')
                    ->multiple()
                    ->collection('posts'),
            ]);
    }
}
```

## Retrieving Media in Your Models

### Add Relationship to Your Model

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'featured_image_id',
        'video_id',
        'manual_id',
    ];
    
    public function featuredImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'featured_image_id');
    }
    
    public function video(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'video_id');
    }
    
    public function manual(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'manual_id');
    }
}
```

### For Multiple Media (Many-to-Many)

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    public function galleryImages(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'product_media', 'product_id', 'media_id')
            ->withTimestamps();
    }
}
```

### Displaying Media in Blade Templates

```blade
{{-- Single Image --}}
@if($product->featuredImage)
    <img src="{{ $product->featuredImage->url }}" 
         alt="{{ $product->featuredImage->alt_text }}"
         class="w-full h-auto">
@endif

{{-- Video --}}
@if($product->video)
    <video controls class="w-full">
        <source src="{{ $product->video->url }}" 
                type="{{ $product->video->mime_type }}">
    </video>
@endif

{{-- Document Download Link --}}
@if($product->manual)
    <a href="{{ $product->manual->url }}" 
       download="{{ $product->manual->file_name }}"
       class="btn btn-primary">
        Download Manual
    </a>
@endif

{{-- Gallery Images --}}
@if($product->galleryImages->count() > 0)
    <div class="grid grid-cols-4 gap-4">
        @foreach($product->galleryImages as $image)
            <img src="{{ $image->preview_url }}" 
                 alt="{{ $image->alt_text }}"
                 class="w-full h-auto rounded">
        @endforeach
    </div>
@endif
```

## Using Media with Filament Rich Editor

To insert media from your library into the rich editor, you can use the media URL:

```php
Forms\Components\RichEditor::make('content')
    ->toolbarButtons([
        'bold',
        'italic',
        'link',
        'bulletList',
        'orderedList',
        'h2',
        'h3',
    ])
    ->fileAttachmentsDisk('public')
    ->fileAttachmentsDirectory('uploads')
```

Users can:
1. Upload files directly in the editor
2. Or copy URLs from the Media Library and insert them manually

## Best Practices

### 1. Use Collections Wisely
Organize your media into logical collections:
- `products` - Product images and videos
- `posts` - Blog post images
- `pages` - Page content images
- `documents` - PDF files and documents
- `general` - Miscellaneous files

### 2. Always Add Alt Text
For SEO and accessibility, always add descriptive alt text to images.

### 3. Optimize Before Upload
- Compress images before uploading
- Use appropriate formats (WebP for web, PNG for transparency)
- Keep file sizes reasonable

### 4. Use Descriptive Names
Give your files meaningful names before uploading.

### 5. Regular Cleanup
Periodically review and delete unused media files to save storage space.

## API Reference

### MediaPicker Methods

| Method | Description | Example |
|--------|-------------|---------|
| `multiple(bool)` | Allow multiple file selection | `->multiple()` |
| `fileType(string)` | Filter by file type | `->fileType('image')` |
| `collection(string)` | Filter by collection | `->collection('products')` |

### File Types

- `'image'` - Images only
- `'video'` - Videos only
- `'document'` - Documents only
- `null` - All file types

## Troubleshooting

### Files Not Uploading

1. Check PHP upload limits in `php.ini`:
   ```ini
   upload_max_filesize = 50M
   post_max_size = 50M
   ```

2. Check Laravel storage is linked:
   ```bash
   php artisan storage:link
   ```

3. Check directory permissions:
   ```bash
   chmod -R 775 storage/app/public
   ```

### Images Not Displaying

1. Ensure storage is linked
2. Check file permissions
3. Verify the `APP_URL` in `.env` is correct

### Media Picker Not Showing Files

1. Ensure files are uploaded through the Media Gallery
2. Check collection names match
3. Verify file types are correct

## Support

For issues or questions, please check:
- Laravel documentation: https://laravel.com/docs
- Filament documentation: https://filamentphp.com/docs
- Project repository issues

---

**Last Updated**: October 2025
**Version**: 1.0.0
