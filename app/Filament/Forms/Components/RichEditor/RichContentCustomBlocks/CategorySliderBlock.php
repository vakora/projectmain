<?php

namespace App\Filament\Forms\Components\RichEditor\RichContentCustomBlocks;

use App\Models\ProductCategory;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor\RichContentCustomBlock;

class CategorySliderBlock extends RichContentCustomBlock
{
    public static function getId(): string
    {
        return 'category_slider';
    }

    public static function getLabel(): string
    {
        return 'اسلایدر دسته‌بندی‌ها';
    }

    public static function configureEditorAction(Action $action): Action
    {
        return $action
            ->modalHeading('تنظیمات اسلایدر دسته‌بندی‌ها')
            ->modalDescription('دسته‌بندی‌های مورد نظر را برای نمایش در اسلایدر انتخاب کنید')
            ->schema([
                TextInput::make('title')
                    ->label('عنوان بخش')
                    ->maxLength(255)
                    ->placeholder('دسته‌بندی‌های محبوب')
                    ->validationMessages([
                        'max' => 'عنوان نباید بیشتر از :max کاراکتر باشد.',
                    ]),

                Textarea::make('subtitle')
                    ->label('زیرعنوان')
                    ->maxLength(500)
                    ->rows(2)
                    ->placeholder('محصولات مورد نیاز خود را پیدا کنید')
                    ->validationMessages([
                        'max' => 'زیرعنوان نباید بیشتر از :max کاراکتر باشد.',
                    ]),

                Select::make('categories')
                    ->label('دسته‌بندی‌ها')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->options(function () {
                        return ProductCategory::query()
                            ->where('is_active', true)
                            ->orderBy('name')
                            ->pluck('name', 'id');
                    })
                    ->required()
                    ->minItems(2)
                    ->maxItems(15)
                    ->helperText('حداقل 2 و حداکثر 15 دسته‌بندی انتخاب کنید')
                    ->validationMessages([
                        'required' => 'حداقل یک دسته‌بندی انتخاب کنید.',
                        'min' => 'حداقل :min دسته‌بندی انتخاب کنید.',
                        'max' => 'حداکثر :max دسته‌بندی می‌توانید انتخاب کنید.',
                    ]),

                Select::make('slides_per_view')
                    ->label('تعداد نمایش در هر صفحه')
                    ->options([
                        '2' => '2 دسته‌بندی',
                        '3' => '3 دسته‌بندی',
                        '4' => '4 دسته‌بندی',
                        '5' => '5 دسته‌بندی',
                        '6' => '6 دسته‌بندی',
                    ])
                    ->default('5')
                    ->required(),
            ]);
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function getPreviewLabel(array $config): string
    {
        $count = is_array($config['categories'] ?? null) ? count($config['categories']) : 0;
        return "اسلایدر دسته‌بندی: {$count} دسته";
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function toPreviewHtml(array $config): string
    {
        $categoryIds = $config['categories'] ?? [];
        $categories = ProductCategory::whereIn('id', $categoryIds)->get();

        return view('filament.forms.components.rich-editor.blocks.category-slider.preview', [
            'title' => $config['title'] ?? null,
            'subtitle' => $config['subtitle'] ?? null,
            'categories' => $categories,
            'slidesPerView' => $config['slides_per_view'] ?? '5',
        ])->render();
    }

    /**
     * @param  array<string, mixed>  $config
     * @param  array<string, mixed>  $data
     */
    public static function toHtml(array $config, array $data): string
    {
        $categoryIds = $config['categories'] ?? [];
        $categories = ProductCategory::whereIn('id', $categoryIds)
            ->with(['media', 'products'])
            ->withCount('products')
            ->get();

        return view('filament.forms.components.rich-editor.blocks.category-slider.index', [
            'title' => $config['title'] ?? null,
            'subtitle' => $config['subtitle'] ?? null,
            'categories' => $categories,
            'slidesPerView' => $config['slides_per_view'] ?? '5',
        ])->render();
    }
}
