<?php

namespace App\Filament\Forms\Components\RichEditor\RichContentCustomBlocks;

use App\Models\Product;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor\RichContentCustomBlock;

class ProductSliderBlock extends RichContentCustomBlock
{
    public static function getId(): string
    {
        return 'product_slider';
    }

    public static function getLabel(): string
    {
        return 'اسلایدر محصولات';
    }

    public static function configureEditorAction(Action $action): Action
    {
        return $action
            ->modalHeading('تنظیمات اسلایدر محصولات')
            ->modalDescription('محصولات مورد نظر را برای نمایش در اسلایدر انتخاب کنید')
            ->schema([
                TextInput::make('title')
                    ->label('عنوان بخش')
                    ->maxLength(255)
                    ->placeholder('محصولات پیشنهادی')
                    ->validationMessages([
                        'max' => 'عنوان نباید بیشتر از :max کاراکتر باشد.',
                    ]),

                Textarea::make('subtitle')
                    ->label('زیرعنوان')
                    ->maxLength(500)
                    ->rows(2)
                    ->placeholder('بهترین محصولات را کشف کنید')
                    ->validationMessages([
                        'max' => 'زیرعنوان نباید بیشتر از :max کاراکتر باشد.',
                    ]),

                Select::make('products')
                    ->label('محصولات')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->options(function () {
                        return Product::query()
                            ->where('is_active', true)
                            ->where('stock_quantity', '>', 0)
                            ->orderBy('name')
                            ->pluck('name', 'id');
                    })
                    ->required()
                    ->minItems(2)
                    ->maxItems(20)
                    ->helperText('حداقل 2 و حداکثر 20 محصول انتخاب کنید')
                    ->validationMessages([
                        'required' => 'حداقل یک محصول انتخاب کنید.',
                        'min' => 'حداقل :min محصول انتخاب کنید.',
                        'max' => 'حداکثر :max محصول می‌توانید انتخاب کنید.',
                    ]),

                Select::make('slides_per_view')
                    ->label('تعداد نمایش در هر صفحه')
                    ->options([
                        '1' => '1 محصول',
                        '2' => '2 محصول',
                        '3' => '3 محصول',
                        '4' => '4 محصول',
                        '5' => '5 محصول',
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
        $count = is_array($config['products'] ?? null) ? count($config['products']) : 0;
        return "اسلایدر محصولات: {$count} محصول";
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function toPreviewHtml(array $config): string
    {
        $productIds = $config['products'] ?? [];
        $products = Product::whereIn('id', $productIds)->get();

        return view('filament.forms.components.rich-editor.blocks.product-slider.preview', [
            'title' => $config['title'] ?? null,
            'subtitle' => $config['subtitle'] ?? null,
            'products' => $products,
            'slidesPerView' => $config['slides_per_view'] ?? '4',
        ])->render();
    }

    /**
     * @param  array<string, mixed>  $config
     * @param  array<string, mixed>  $data
     */
    public static function toHtml(array $config, array $data): string
    {
        $productIds = $config['products'] ?? [];
        $products = Product::whereIn('id', $productIds)
            ->with(['media', 'brand', 'primaryCategory'])
            ->get();

        return view('filament.forms.components.rich-editor.blocks.product-slider.index', [
            'title' => $config['title'] ?? null,
            'subtitle' => $config['subtitle'] ?? null,
            'products' => $products,
            'slidesPerView' => $config['slides_per_view'] ?? '4',
        ])->render();
    }
}
