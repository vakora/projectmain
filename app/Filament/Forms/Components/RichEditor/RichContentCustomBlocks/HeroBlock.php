<?php

namespace App\Filament\Forms\Components\RichEditor\RichContentCustomBlocks;

use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor\RichContentCustomBlock;

class HeroBlock extends RichContentCustomBlock
{
    public static function getId(): string
    {
        return 'hero';
    }

    public static function getLabel(): string
    {
        return 'بخش هیرو';
    }

    public static function configureEditorAction(Action $action): Action
    {
        return $action
            ->modalHeading('تنظیمات بخش هیرو')
            ->modalDescription('یک بخش هیرو با تصویر پس‌زمینه و دکمه اقدام ایجاد کنید')
            ->schema([
                FileUpload::make('image')
                    ->label('تصویر پس‌زمینه')
                    ->image()
                    ->directory('hero-blocks')
                    ->required()
                    ->imageEditor()
                    ->imageEditorAspectRatios([
                        '16:9',
                        '4:3',
                        '1:1',
                    ])
                    ->maxSize(5120)
                    ->validationMessages([
                        'required' => 'تصویر الزامی است.',
                        'max' => 'حجم تصویر نباید بیشتر از 5MB باشد.',
                    ]),

                TextInput::make('heading')
                    ->label('عنوان اصلی')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('عنوان جذاب خود را وارد کنید')
                    ->validationMessages([
                        'required' => 'عنوان الزامی است.',
                        'max' => 'عنوان نباید بیشتر از :max کاراکتر باشد.',
                    ]),

                Textarea::make('subheading')
                    ->label('زیرعنوان')
                    ->maxLength(500)
                    ->rows(3)
                    ->placeholder('توضیح مختصری درباره محتوا...')
                    ->validationMessages([
                        'max' => 'زیرعنوان نباید بیشتر از :max کاراکتر باشد.',
                    ]),

                TextInput::make('button_text')
                    ->label('متن دکمه')
                    ->maxLength(50)
                    ->placeholder('مثال: همین حالا شروع کنید')
                    ->validationMessages([
                        'max' => 'متن دکمه نباید بیشتر از :max کاراکتر باشد.',
                    ]),

                TextInput::make('button_url')
                    ->label('لینک دکمه')
                    ->url()
                    ->placeholder('https://example.com')
                    ->validationMessages([
                        'url' => 'لینک معتبر وارد کنید.',
                    ]),
            ]);
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function getPreviewLabel(array $config): string
    {
        return "هیرو: " . ($config['heading'] ?? 'بدون عنوان');
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function toPreviewHtml(array $config): string
    {
        return view('filament.forms.components.rich-editor.blocks.hero.preview', [
            'image' => $config['image'] ?? null,
            'heading' => $config['heading'] ?? 'عنوان هیرو',
            'subheading' => $config['subheading'] ?? null,
            'buttonText' => $config['button_text'] ?? null,
            'buttonUrl' => $config['button_url'] ?? null,
        ])->render();
    }

    /**
     * @param  array<string, mixed>  $config
     * @param  array<string, mixed>  $data
     */
    public static function toHtml(array $config, array $data): string
    {
        return view('filament.forms.components.rich-editor.blocks.hero.index', [
            'image' => $config['image'] ?? null,
            'heading' => $config['heading'] ?? 'عنوان هیرو',
            'subheading' => $config['subheading'] ?? null,
            'buttonText' => $config['button_text'] ?? null,
            'buttonUrl' => $config['button_url'] ?? null,
        ])->render();
    }
}
