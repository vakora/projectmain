<?php

namespace App\Filament\Forms\Components\RichEditor\RichContentCustomBlocks;

use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor\RichContentCustomBlock;

class ImageGalleryBlock extends RichContentCustomBlock
{
    public static function getId(): string
    {
        return 'image_gallery';
    }

    public static function getLabel(): string
    {
        return 'گالری تصاویر';
    }

    public static function configureEditorAction(Action $action): Action
    {
        return $action
            ->modalHeading('تنظیمات گالری تصاویر')
            ->modalDescription('تصاویر مورد نظر را برای نمایش در گالری بارگذاری کنید')
            ->modalWidth('5xl')
            ->schema([
                TextInput::make('title')
                    ->label('عنوان گالری')
                    ->maxLength(255)
                    ->placeholder('گالری تصاویر')
                    ->validationMessages([
                        'max' => 'عنوان نباید بیشتر از :max کاراکتر باشد.',
                    ]),

                FileUpload::make('images')
                    ->label('تصاویر')
                    ->image()
                    ->multiple()
                    ->directory('gallery-blocks')
                    ->required()
                    ->minFiles(2)
                    ->maxFiles(30)
                    ->reorderable()
                    ->imageEditor()
                    ->imageEditorAspectRatios([
                        '16:9',
                        '4:3',
                        '1:1',
                    ])
                    ->maxSize(5120)
                    ->helperText('حداقل 2 و حداکثر 30 تصویر بارگذاری کنید')
                    ->validationMessages([
                        'required' => 'حداقل یک تصویر بارگذاری کنید.',
                        'min' => 'حداقل :min تصویر بارگذاری کنید.',
                        'max' => 'حداکثر :max تصویر می‌توانید بارگذاری کنید.',
                    ]),

                Select::make('layout')
                    ->label('چیدمان')
                    ->options([
                        'grid' => 'شبکه‌ای (Grid)',
                        'carousel' => 'اسلایدر (Carousel)',
                        'masonry' => 'آجری (Masonry)',
                    ])
                    ->default('grid')
                    ->required()
                    ->live(),

                Select::make('columns')
                    ->label('تعداد ستون')
                    ->options([
                        '2' => '2 ستون',
                        '3' => '3 ستون',
                        '4' => '4 ستون',
                        '5' => '5 ستون',
                        '6' => '6 ستون',
                    ])
                    ->default('4')
                    ->required()
                    ->visible(fn ($get) => in_array($get('layout'), ['grid', 'masonry'])),

                Select::make('gap')
                    ->label('فاصله بین تصاویر')
                    ->options([
                        '2' => 'کم',
                        '4' => 'متوسط',
                        '6' => 'زیاد',
                        '8' => 'خیلی زیاد',
                    ])
                    ->default('4')
                    ->required(),
            ]);
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function getPreviewLabel(array $config): string
    {
        $count = is_array($config['images'] ?? null) ? count($config['images']) : 0;
        return "گالری تصاویر: {$count} تصویر";
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function toPreviewHtml(array $config): string
    {
        return view('filament.forms.components.rich-editor.blocks.image-gallery.preview', [
            'title' => $config['title'] ?? null,
            'images' => $config['images'] ?? [],
            'layout' => $config['layout'] ?? 'grid',
            'columns' => $config['columns'] ?? '4',
            'gap' => $config['gap'] ?? '4',
        ])->render();
    }

    /**
     * @param  array<string, mixed>  $config
     * @param  array<string, mixed>  $data
     */
    public static function toHtml(array $config, array $data): string
    {
        return view('filament.forms.components.rich-editor.blocks.image-gallery.index', [
            'title' => $config['title'] ?? null,
            'images' => $config['images'] ?? [],
            'layout' => $config['layout'] ?? 'grid',
            'columns' => $config['columns'] ?? '4',
            'gap' => $config['gap'] ?? '4',
        ])->render();
    }
}
