<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductFeature;
use App\Models\ProductVariant;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Builder as BuilderField;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\RichEditor\TextColor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Fieldset;
use Filament\Support\RawJs;
use Illuminate\Database\Eloquent\Builder;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationLabel = 'محصولات';

    protected static ?string $modelLabel = 'محصول';

    protected static ?string $pluralModelLabel = 'محصولات';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-cube';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت محصولات';
    }

    /**
     * ========================================
     * FORM SCHEMA - FIXED FOR V4
     * ========================================
     */
    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Grid::make(12)
                    ->columnSpan('full')
                    ->schema([
                        // Left Column (8/12) - Main Content
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 8])
                            ->schema([
                                Section::make('اطلاعات پایه')
                                    ->description('نام، نامک، توضیحات و نوع محصول')
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('نام محصول')
                                            ->required()
                                            ->maxLength(500)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (string $state, Set $set) {
                                                if (!empty($state)) {
                                                    $set('slug', \makePersianSlug($state));
                                                }
                                            })
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                            ]),

                                        TextInput::make('slug')
                                            ->label('نامک (Slug)')
                                            ->prefix('تولید خودکار نامک')
                                            ->suffixAction(
                                                Action::make('generateSlug')
                                                    ->icon('heroicon-m-arrow-path')
                                                    ->tooltip('تولید نامک از عنوان')
                                                    ->action(function (Get $get, Set $set) {
                                                        $title = $get('name');
                                                        if (!empty($title)) {
                                                            $set('slug', \makePersianSlug($title));
                                                        }
                                                    })
                                            )
                                            ->unique(ignoreRecord: true)
                                            ->maxLength(500)
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                                'unique' => ':attribute قبلاً ثبت شده است.',
                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                                'regex' => 'فرمت :attribute صحیح نیست. فقط حروف انگلیسی کوچک، اعداد و خط تیره مجاز است.',
                                            ]),



                                        Textarea::make('short_description')
                                            ->label('توضیحات کوتاه')
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        RichEditor::make('description')
                                            ->label('محتوا')
                                            ->required()
                                            ->columnSpanFull()

                                            ->extraInputAttributes(['style' => 'min-height: 400px;'])
                                            ->toolbarButtons([
                                                ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link', 'textColor'],
                                                ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd', 'horizontalRule'],
                                                ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                                                ['table', 'attachFiles'], // The `customBlocks` and `mergeTags` tools are also added here if those features are used.
                                                ['undo', 'redo'],
                                            ])->floatingToolbars([
                                                'paragraph' => [
                                                    'bold',
                                                    'italic',
                                                    'underline',
                                                    'textColor',
                                                    'strike',
                                                    'subscript',
                                                    'superscript',
                                                ],
                                                'heading' => [
                                                    'h1',
                                                    'h2',
                                                    'h3',
                                                ],
                                                'table' => [
                                                    'tableAddColumnBefore',
                                                    'tableAddColumnAfter',
                                                    'tableDeleteColumn',
                                                    'tableAddRowBefore',
                                                    'tableAddRowAfter',
                                                    'tableDeleteRow',
                                                    'tableMergeCells',
                                                    'tableSplitCell',
                                                    'tableToggleHeaderRow',
                                                    'tableDelete',
                                                ],
                                            ])
                                            ->textColors([
                                                'brand-primary' => TextColor::make('اصلی برند', '#0ea5e9'),
                                                'danger' => TextColor::make('خطر', '#ef4444'),
                                                'success' => TextColor::make('موفقیت', '#10b981'),
                                                'warning' => TextColor::make('هشدار', '#f59e0b'),
                                                'info' => TextColor::make('اطلاعات', '#3b82f6'),
                                                ...TextColor::getDefaults(),
                                            ])
                                            ->customTextColors()
                                            // These are informational; actual storage is handled by Spatie provider
                                            ->fileAttachmentsDisk('public')
                                            ->fileAttachmentsDirectory('page_attachments')
                                            ->fileAttachmentsMaxSize(5120) // 5MB max
                                            ->validationMessages([
                                                'required' => 'محتوا الزامی است.',
                                            ]),

                                        Section::make('امکانات محصول')
                                            ->description('امکانات ثابت محصول')
                                            ->schema([
                                                BuilderField::make('product_features')
                                                    ->label('ویژگی‌ها')
                                                    ->blocks([
                                                        Block::make('feature')
                                                            ->label('ویژگی')
                                                            ->icon('heroicon-m-sparkles')
                                                            ->schema([
                                                                Select::make('feature_id')
                                                                    ->label('نوع ویژگی')
                                                                    ->options(function () {
                                                                        return ProductFeature::active()
                                                                            ->ordered()
                                                                            ->pluck('name', 'id')
                                                                            ->toArray();
                                                                    })
                                                                    ->required()
                                                                    ->reactive()
                                                                    ->searchable()
                                                                    ->preload()
                                                                    ->validationMessages([
                                                                        'required' => 'انتخاب ویژگی الزامی است.',
                                                                    ]),

                                                                Select::make('values')
                                                                    ->label('مقدار')
                                                                    ->multiple()
                                                                    ->searchable()
                                                                    ->preload()
                                                                    ->required()
                                                                    ->options(function (Get $get) {
                                                                        $featureId = $get('feature_id');

                                                                        if (!$featureId) {
                                                                            return [];
                                                                        }

                                                                        $feature = ProductFeature::find($featureId);

                                                                        if (!$feature) {
                                                                            return [];
                                                                        }

                                                                        return $feature->getOptionsForSelect();
                                                                    })
                                                                    ->visible(
                                                                        fn(Get $get) =>
                                                                        $get('feature_id') &&
                                                                            ProductFeature::find($get('feature_id'))?->type === 'multiselect'
                                                                    )
                                                                    ->validationMessages([
                                                                        'required' => 'انتخاب مقدار الزامی است.',
                                                                    ]),


                                                            ])
                                                            ->columns(2),
                                                    ])
                                                    ->addActionLabel('افزودن ویژگی')
                                                    ->blockNumbers(false)
                                                    ->collapsible()
                                                    ->columnSpanFull()
                                                    ->minItems(0)
                                                    ->maxItems(20),
                                            ])
                                            ->collapsible(),
                                    ])
                                    ->columns(1),

                                Section::make('قیمت‌گذاری و ابعاد')
                                    ->collapsible(true)
                                    ->schema([
                                        Fieldset::make('مدیریت قیمت')
                                            ->schema([
                                                Grid::make(3)
                                                    ->schema([
                                                        TextInput::make('price')
                                                            ->label('قیمت فروش عادی')
                                                            ->step(1000)
                                                            ->required()
                                                            ->suffix('تومان')
                                                            ->mask(RawJs::make('$money($input)'))
                                                            ->stripCharacters(',')
                                                            ->numeric()
                                                            ->minValue(0)
                                                            ->validationMessages([
                                                                'required' => 'قیمت فروش الزامی است.',
                                                                'numeric' => 'قیمت باید عدد باشد.',
                                                                'min' => 'قیمت نمی‌تواند منفی باشد.',
                                                            ]),

                                                        TextInput::make('sale_price')
                                                            ->label('قیمت تخفیف‌خورده')
                                                            ->numeric()
                                                            ->suffix('تومان')
                                                            ->mask(RawJs::make('$money($input)'))
                                                            ->stripCharacters(',')
                                                            ->minValue(0)
                                                            ->helperText('قیمت فروش ویژه باید کمتر از قیمت فروش اصلی باشد.')
                                                            ->live(),

                                                        DateTimePicker::make('date_on_sale_from')
                                                            ->label('شروع تخفیف')
                                                            ->jalali()
                                                            ->displayFormat('Y/m/d H:i'),

                                                        DateTimePicker::make('date_on_sale_to')
                                                            ->label('پایان تخفیف')
                                                            ->jalali()
                                                            ->displayFormat('Y/m/d H:i'),

                                                        TextInput::make('installment_price')->label('قیمت اقساطی')->numeric(),
                                                        TextInput::make('cost_price')
                                                            ->label('قیمت تمام شده')
                                                            ->suffix('تومان'),
                                                    ])->columnSpanFull(),

                                                TextEntry::make('discount_info')
                                                    ->label('نکته')
                                                    ->state('اگر تاریخ شروع و پایان را خالی بگذارید، تخفیف همیشه فعال خواهد بود.')
                                                    ->columnSpanFull(),
                                            ])
                                            ->columnSpanFull(),




                                        Fieldset::make('مدیریت انبار')
                                            ->columnSpanFull()
                                            ->schema([
                                                TextInput::make('sku')
                                                    ->label('شناسه (SKU)')
                                                    ->unique(ignoreRecord: true)
                                                    ->maxLength(100)
                                                    ->validationMessages([
                                                        'unique' => ':attribute قبلاً ثبت شده است.',
                                                        'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                                    ]),

                                                TextInput::make('stock_quantity')
                                                    ->label('موجودی انبار')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->required()
                                                    ->default(0)
                                                    ->validationMessages([
                                                        'required' => 'فیلد :attribute الزامی است.',
                                                        'numeric' => ':attribute باید عدد معتبر باشد.',
                                                        'min' => ':attribute نمی‌تواند منفی باشد.',
                                                    ]),

                                                TextInput::make('low_stock_threshold')
                                                    ->label('آستانه موجودی کم')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->default(5)
                                                    ->helperText('هشدار زمانی که موجودی به این تعداد برسد.'),

                                                TextInput::make('preparation_time')
                                                    ->label('زمان آماده‌سازی')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->suffix('روز')
                                                    ->default(0),

                                                TextInput::make('min_order_quantity')
                                                    ->label('حداقل تعداد سفارش')
                                                    ->numeric()
                                                    ->minValue(1)
                                                    ->required()
                                                    ->default(1),

                                                TextInput::make('max_order_quantity')
                                                    ->label('حداکثر تعداد سفارش')
                                                    ->numeric()
                                                    ->minValue(1),
                                            ]),


                                    ])
                                    ->columns(4),

                                Section::make('مشخصات فیزیکی')
                                    ->collapsible(true)
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('weight')
                                            ->label('وزن')
                                            ->numeric()
                                            ->minValue(0)
                                            ->suffix('کیلوگرم'),

                                        TextInput::make('length')
                                            ->label('طول')
                                            ->numeric()
                                            ->minValue(0)
                                            ->suffix('سانتی‌متر'),

                                        TextInput::make('width')
                                            ->label('عرض')
                                            ->numeric()
                                            ->minValue(0)
                                            ->suffix('سانتی‌متر'),

                                        TextInput::make('height')
                                            ->label('ارتفاع')
                                            ->numeric()
                                            ->minValue(0)
                                            ->suffix('سانتی‌متر'),
                                    ]),

                                Section::make('مدیریت تنوع‌ها')
                                    ->description('تنوع‌های محصول را بر اساس ویژگی‌های تعریف شده ایجاد کنید')
                                    ->schema([
                                        // ===== QUICK ACTIONS =====
                                        Actions::make([
                                            Action::make('manageAttributes')
                                                ->label('مدیریت ویژگی‌های محصول')
                                                ->icon('heroicon-o-cog-6-tooth')
                                                ->color('info')
                                                ->url(fn() => ProductAttributeResource::getUrl('index'))
                                                ->openUrlInNewTab()
                                                ->tooltip('برای ایجاد یا ویرایش ویژگی‌ها اینجا کلیک کنید'),

                                            Action::make('searchAttributes')
                                                ->label('جستجوی ویژگی‌ها')
                                                ->icon('heroicon-o-magnifying-glass')
                                                ->color('gray')
                                                ->modalHeading('لیست ویژگی‌های موجود')
                                                ->modalDescription('ویژگی‌های قابل استفاده برای ایجاد تنوع محصول')
                                                ->modalWidth('4xl')
                                                ->modalContent(function () {
                                                    $attributes = \App\Models\ProductAttribute::query()
                                                        ->where('is_active', true)
                                                        ->where('is_variation', true)
                                                        ->with(['values' => function ($query) {
                                                            $query->where('is_active', true)->orderBy('order');
                                                        }])
                                                        ->orderBy('order')
                                                        ->get();

                                                    return view('filament.resources.product.partials.attributes-search', [
                                                        'attributes' => $attributes,
                                                    ]);
                                                })
                                                ->modalSubmitAction(false)
                                                ->modalCancelActionLabel('بستن')
                                                ->tooltip('مشاهده تمام ویژگی‌های موجود'),
                                        ])
                                            ->fullWidth()
                                            ->alignCenter(),


                                        // ===== VARIANTS REPEATER =====
                                        Repeater::make('variants')
                                            ->relationship('variants')
                                            ->label('تنوع‌های محصول')
                                            ->schema([
                                                // Header with SKU and Name
                                                Grid::make(3)
                                                    ->schema([
                                                        TextInput::make('name')
                                                            ->label('نام تنوع')
                                                            ->maxLength(255)
                                                            ->placeholder('مثال: سایز L - رنگ قرمز')
                                                            ->helperText('نام تنوع به صورت خودکار از ویژگی‌ها ساخته می‌شود')
                                                            ->columnSpan(2)
                                                            ->disabled()
                                                            ->dehydrated(),

                                                        TextInput::make('sku')
                                                            ->label('کد SKU تنوع')
                                                            ->required()
                                                            ->unique(ignoreRecord: true, table: 'product_variants')
                                                            ->maxLength(100)
                                                            ->placeholder('مثال: PROD-001-L-RED')
                                                            ->suffixAction(
                                                                Action::make('generateSku')
                                                                    ->icon('heroicon-m-arrow-path')
                                                                    ->tooltip('تولید خودکار SKU')
                                                                    ->action(function (Set $set, Get $get) {
                                                                        // Generate SKU based on parent product and attributes
                                                                        $parentSku = $get('../../sku') ?? 'PROD';
                                                                        $timestamp = substr(time(), -4);
                                                                        $randomStr = strtoupper(substr(md5(uniqid()), 0, 4));
                                                                        $set('sku', "{$parentSku}-{$timestamp}-{$randomStr}");
                                                                    })
                                                            )
                                                            ->columnSpan(1)
                                                            ->validationMessages([
                                                                'required' => 'کد SKU الزامی است.',
                                                                'unique' => 'این کد SKU قبلاً استفاده شده است.',
                                                                'max' => 'کد SKU نباید بیشتر از :max کاراکتر باشد.',
                                                            ]),
                                                    ]),

                                                // ===== ATTRIBUTE VALUES SELECTION =====
                                                Section::make('ویژگی‌های تنوع')
                                                    ->description('انتخاب ویژگی‌های این تنوع از لیست ویژگی‌های تعریف شده')
                                                    ->schema([
                                                        Repeater::make('attributeValueIds')
                                                            ->label('')
                                                            ->schema([
                                                                Grid::make(2)
                                                                    ->schema([
                                                                        Select::make('attribute_id')
                                                                            ->label('ویژگی')
                                                                            ->options(function () {
                                                                                return \App\Models\ProductAttribute::query()
                                                                                    ->where('is_active', true)
                                                                                    ->where('is_variation', true)
                                                                                    ->orderBy('order')
                                                                                    ->pluck('name', 'id');
                                                                            })
                                                                            ->required()
                                                                            ->searchable()
                                                                            ->preload()
                                                                            ->live()
                                                                            ->native(false)
                                                                            ->placeholder('انتخاب ویژگی')
                                                                            ->columnSpan(1)
                                                                            ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                                                                // Reset value when attribute changes
                                                                                $set('value_id', null);

                                                                                // Update variant name
                                                                                $set('../../name', self::generateVariantName($get('../../attributeValueIds')));
                                                                            })
                                                                            ->helperText('ویژگی‌هایی که برای ایجاد تنوع فعال شده‌اند')
                                                                            ->suffixAction(
                                                                                Action::make('viewAttributeValues')
                                                                                    ->icon('heroicon-m-eye')
                                                                                    ->tooltip('مشاهده مقادیر این ویژگی')
                                                                                    ->modalHeading(fn(Get $get) => 'مقادیر موجود برای ' .
                                                                                        (\App\Models\ProductAttribute::find($get('attribute_id'))?->name ?? 'این ویژگی'))
                                                                                    ->modalContent(fn(Get $get) => view('filament.resources.product.partials.attribute-values', [
                                                                                        'values' => \App\Models\ProductAttributeValue::query()
                                                                                            ->where('product_attribute_id', $get('attribute_id'))
                                                                                            ->where('is_active', true)
                                                                                            ->orderBy('order')
                                                                                            ->get(),
                                                                                    ]))
                                                                                    ->modalWidth('md')
                                                                                    ->modalSubmitAction(false)
                                                                                    ->modalCancelActionLabel('بستن')
                                                                                    ->visible(fn(Get $get): bool => !empty($get('attribute_id')))
                                                                            )
                                                                            ->createOptionForm([
                                                                                TextInput::make('name')
                                                                                    ->label('نام ویژگی')
                                                                                    ->required()
                                                                                    ->maxLength(255)
                                                                                    ->live(onBlur: true)
                                                                                    ->afterStateUpdated(function (string $state, Set $set) {
                                                                                        if (!empty($state)) {
                                                                                            $set('slug', \makePersianSlug($state));
                                                                                        }
                                                                                    })
                                                                                    ->placeholder('مثال: رنگ، سایز، جنس'),

                                                                                TextInput::make('slug')
                                                                                    ->label('نامک')
                                                                                    ->required()
                                                                                    ->maxLength(255)
                                                                                    ->unique(ProductAttribute::class, 'slug')
                                                                                    ->placeholder('مثال: color, size, material'),

                                                                                Select::make('type')
                                                                                    ->label('نوع ویژگی')
                                                                                    ->options(ProductAttribute::getTypeOptions())
                                                                                    ->required()
                                                                                    ->default(ProductAttribute::TYPE_SELECT)
                                                                                    ->helperText('نوع داده این ویژگی'),

                                                                                Grid::make(2)
                                                                                    ->schema([
                                                                                        Toggle::make('is_variation')
                                                                                            ->label('برای ایجاد تنوع')
                                                                                            ->default(true),

                                                                                        Toggle::make('is_filterable')
                                                                                            ->label('قابل فیلتر')
                                                                                            ->default(true),

                                                                                        Toggle::make('is_required')
                                                                                            ->label('الزامی')
                                                                                            ->default(false),

                                                                                        Toggle::make('is_active')
                                                                                            ->label('فعال')
                                                                                            ->default(true),
                                                                                    ]),

                                                                                TextInput::make('order')
                                                                                    ->label('ترتیب نمایش')
                                                                                    ->numeric()
                                                                                    ->default(0)
                                                                                    ->minValue(0),
                                                                            ])
                                                                            ->createOptionUsing(function (array $data): int {
                                                                                $attribute = \App\Models\ProductAttribute::create($data);
                                                                                return $attribute->id;
                                                                            }),

                                                                        Select::make('value_id')
                                                                            ->label('مقدار')
                                                                            ->options(function (Get $get) {
                                                                                $attributeId = $get('attribute_id');

                                                                                if (!$attributeId) {
                                                                                    return [];
                                                                                }

                                                                                return \App\Models\ProductAttributeValue::query()
                                                                                    ->where('product_attribute_id', $attributeId)
                                                                                    ->where('is_active', true)
                                                                                    ->orderBy('order')
                                                                                    ->pluck('name', 'id');
                                                                            })
                                                                            ->required()
                                                                            ->searchable()
                                                                            ->native(false)
                                                                            ->placeholder('انتخاب مقدار')
                                                                            ->columnSpan(1)
                                                                            ->disabled(fn(Get $get): bool => !$get('attribute_id'))
                                                                            ->afterStateUpdated(function (Set $set, Get $get) {
                                                                                // Update variant name when value changes
                                                                                $set('../../name', self::generateVariantName($get('../../attributeValueIds')));
                                                                            })
                                                                            ->helperText('ابتدا ویژگی را انتخاب کنید')
                                                                            ->suffixIcon(
                                                                                fn(Get $get): ?string =>
                                                                                !$get('attribute_id') ? 'heroicon-m-lock-closed' : null
                                                                            )
                                                                            ->createOptionForm(function (Get $get) {
                                                                                $attributeId = $get('attribute_id');

                                                                                if (!$attributeId) {
                                                                                    return [];
                                                                                }

                                                                                $attribute = \App\Models\ProductAttribute::find($attributeId);

                                                                                // Different form based on attribute type
                                                                                if ($attribute && $attribute->type === ProductAttribute::TYPE_COLOR) {
                                                                                    return [
                                                                                        TextInput::make('name')
                                                                                            ->label('نام رنگ')
                                                                                            ->required()
                                                                                            ->maxLength(255)
                                                                                            ->placeholder('مثال: قرمز، آبی')
                                                                                            ->live(onBlur: true)
                                                                                            ->afterStateUpdated(function (string $state, Set $set, Get $get) {
                                                                                                if (!empty($state) && empty($get('slug'))) {
                                                                                                    $set('slug', \makePersianSlug($state));
                                                                                                }
                                                                                            }),

                                                                                        TextInput::make('slug')
                                                                                            ->label('نامک')
                                                                                            ->required()
                                                                                            ->maxLength(255)
                                                                                            ->placeholder('مثال: red, blue'),

                                                                                        ColorPicker::make('value')
                                                                                            ->label('انتخاب رنگ')
                                                                                            ->required()
                                                                                            ->helperText('کد رنگ به صورت هگز'),

                                                                                        Textarea::make('description')
                                                                                            ->label('توضیحات')
                                                                                            ->rows(2)
                                                                                            ->maxLength(500),

                                                                                        Grid::make(2)
                                                                                            ->schema([
                                                                                                TextInput::make('order')
                                                                                                    ->label('ترتیب نمایش')
                                                                                                    ->numeric()
                                                                                                    ->default(0)
                                                                                                    ->minValue(0),

                                                                                                Toggle::make('is_active')
                                                                                                    ->label('فعال')
                                                                                                    ->default(true),
                                                                                            ]),
                                                                                    ];
                                                                                }

                                                                                return [
                                                                                    TextInput::make('name')
                                                                                        ->label('نام مقدار')
                                                                                        ->required()
                                                                                        ->maxLength(255)
                                                                                        ->placeholder('مثال: بزرگ، متوسط')
                                                                                        ->live(onBlur: true)
                                                                                        ->afterStateUpdated(function (string $state, Set $set, Get $get) {
                                                                                            if (!empty($state)) {
                                                                                                if (empty($get('slug'))) {
                                                                                                    $set('slug', \makePersianSlug($state));
                                                                                                }
                                                                                                if (empty($get('value'))) {
                                                                                                    $set('value', $state);
                                                                                                }
                                                                                            }
                                                                                        }),

                                                                                    TextInput::make('slug')
                                                                                        ->label('نامک')
                                                                                        ->required()
                                                                                        ->maxLength(255)
                                                                                        ->placeholder('مثال: large, medium'),

                                                                                    TextInput::make('value')
                                                                                        ->label('مقدار')
                                                                                        ->required()
                                                                                        ->maxLength(255)
                                                                                        ->helperText('مقدار ذخیره شده'),

                                                                                    Textarea::make('description')
                                                                                        ->label('توضیحات')
                                                                                        ->rows(2)
                                                                                        ->maxLength(500),

                                                                                    Grid::make(2)
                                                                                        ->schema([
                                                                                            TextInput::make('order')
                                                                                                ->label('ترتیب نمایش')
                                                                                                ->numeric()
                                                                                                ->default(0)
                                                                                                ->minValue(0),

                                                                                            Toggle::make('is_active')
                                                                                                ->label('فعال')
                                                                                                ->default(true),
                                                                                        ]),
                                                                                ];
                                                                            })
                                                                            ->createOptionUsing(function (array $data, Get $get): int {
                                                                                $attributeId = $get('attribute_id');
                                                                                $data['product_attribute_id'] = $attributeId;
                                                                                $data['order'] = \App\Models\ProductAttributeValue::where('product_attribute_id', $attributeId)->max('order') + 1;

                                                                                $value = \App\Models\ProductAttributeValue::create($data);
                                                                                return $value->id;
                                                                            }),
                                                                    ]),
                                                            ])
                                                            ->addActionLabel('افزودن ویژگی')
                                                            ->reorderable(false)
                                                            ->collapsible()
                                                            ->defaultItems(0)
                                                            ->itemLabel(function (array $state): ?string {
                                                                if (!isset($state['attribute_id']) || !isset($state['value_id'])) {
                                                                    return 'ویژگی جدید';
                                                                }

                                                                $attribute = \App\Models\ProductAttribute::find($state['attribute_id']);
                                                                $value = \App\Models\ProductAttributeValue::find($state['value_id']);

                                                                if (!$attribute || !$value) {
                                                                    return 'ویژگی جدید';
                                                                }

                                                                return "{$attribute->name}: {$value->name}";
                                                            })
                                                            ->columns(1)
                                                            ->afterStateHydrated(function (Repeater $component, $state, $record) {
                                                                if (!$record || !$record->exists) {
                                                                    return;
                                                                }

                                                                // Load existing attribute values
                                                                $attributeValues = $record->attributeValues()
                                                                    ->with('productAttribute')
                                                                    ->get()
                                                                    ->map(fn($value) => [
                                                                        'attribute_id' => $value->product_attribute_id,
                                                                        'value_id' => $value->id,
                                                                    ])
                                                                    ->toArray();

                                                                $component->state($attributeValues);
                                                            })
                                                            ->dehydrated(false)
                                                            ->saveRelationshipsUsing(function (Repeater $component, ProductVariant $record, array $state) {
                                                                // Extract value IDs
                                                                $valueIds = collect($state)->pluck('value_id')->filter()->toArray();

                                                                // Sync the relationship
                                                                $record->attributeValues()->sync($valueIds);
                                                            }),
                                                    ])
                                                    ->collapsible()
                                                    ->collapsed(false),

                                                // ===== PRICING =====
                                                Section::make('قیمت‌گذاری')
                                                    ->schema([
                                                        Grid::make(2)
                                                            ->schema([
                                                                TextInput::make('price')
                                                                    ->label('قیمت فروش عادی')
                                                                    ->step(1000)
                                                                    ->required()
                                                                    ->suffix('تومان')
                                                                    ->mask(RawJs::make('$money($input)'))
                                                                    ->stripCharacters(',')
                                                                    ->numeric()
                                                                    ->minValue(0)
                                                                    ->validationMessages([
                                                                        'required' => 'قیمت فروش الزامی است.',
                                                                        'numeric' => 'قیمت باید عدد باشد.',
                                                                        'min' => 'قیمت نمی‌تواند منفی باشد.',
                                                                    ]),

                                                                TextInput::make('sale_price')
                                                                    ->label('قیمت تخفیف‌خورده')
                                                                    ->numeric()
                                                                    ->suffix('تومان')
                                                                    ->mask(RawJs::make('$money($input)'))
                                                                    ->stripCharacters(',')
                                                                    ->minValue(0)
                                                                    ->helperText('قیمت فروش ویژه باید کمتر از قیمت فروش اصلی باشد.')
                                                                    ->live(),

                                                                DateTimePicker::make('date_on_sale_from')
                                                                    ->label('شروع تخفیف')
                                                                    ->jalali()
                                                                    ->displayFormat('Y/m/d H:i'),

                                                                DateTimePicker::make('date_on_sale_to')
                                                                    ->label('پایان تخفیف')
                                                                    ->jalali()
                                                                    ->displayFormat('Y/m/d H:i'),

                                                                TextInput::make('installment_price')->label('قیمت اقساطی')->numeric(),
                                                                TextInput::make('cost_price')
                                                                    ->label('قیمت تمام شده')
                                                                    ->suffix('تومان'),
                                                            ]),
                                                    ])
                                                    ->collapsible(),

                                                // ===== INVENTORY =====
                                                Section::make('موجودی انبار')
                                                    ->schema([
                                                        Grid::make(2)
                                                            ->schema([
                                                                TextInput::make('stock_quantity')
                                                                    ->label('موجودی تنوع')
                                                                    ->numeric()
                                                                    ->minValue(0)
                                                                    ->required()
                                                                    ->default(0)
                                                                    ->suffix('عدد')
                                                                    ->columnSpan(1)
                                                                    ->validationMessages([
                                                                        'required' => 'موجودی الزامی است.',
                                                                        'numeric' => 'موجودی باید عدد باشد.',
                                                                        'min' => 'موجودی نمی‌تواند منفی باشد.',
                                                                    ]),

                                                                TextInput::make('low_stock_threshold')
                                                                    ->label('آستانه موجودی کم')
                                                                    ->numeric()
                                                                    ->minValue(0)
                                                                    ->default(5)
                                                                    ->suffix('عدد')
                                                                    ->helperText('هشدار زمانی که موجودی کمتر از این مقدار شود')
                                                                    ->columnSpan(1)
                                                                    ->validationMessages([
                                                                        'numeric' => 'آستانه باید عدد باشد.',
                                                                        'min' => 'آستانه نمی‌تواند منفی باشد.',
                                                                    ]),
                                                            ]),
                                                    ])
                                                    ->collapsible(),

                                                // ===== IMAGE & STATUS =====
                                                Grid::make(1)
                                                    ->schema([
                                                        FileUpload::make('image')
                                                            ->label('تصویر تنوع')
                                                            ->columnSpanFull()
                                                            ->directory('product_attachments/variants')
                                                            ->image()
                                                            ->imageEditor()
                                                            ->maxSize(2048)
                                                            ->helperText('تصویر مخصوص این تنوع (اختیاری)')
                                                            ->columnSpan(1)
                                                            ->validationMessages([
                                                                'image' => 'فایل باید تصویر باشد.',
                                                                'max' => 'حجم تصویر نباید بیشتر از 2 مگابایت باشد.',
                                                            ]),

                                                        Group::make()
                                                            ->schema([
                                                                Toggle::make('is_default')
                                                                    ->label('تنوع پیش‌فرض')
                                                                    ->helperText('فقط یک تنوع می‌تواند پیش‌فرض باشد')
                                                                    ->inline(false),

                                                                Select::make('status')
                                                                    ->label('وضعیت تنوع')
                                                                    ->options([
                                                                        'active' => 'فعال',
                                                                        'inactive' => 'غیرفعال',
                                                                        'out_of_stock' => 'ناموجود',
                                                                    ])
                                                                    ->required()
                                                                    ->default('active')
                                                                    ->native(false)
                                                                    ->validationMessages([
                                                                        'required' => 'انتخاب وضعیت الزامی است.',
                                                                    ]),
                                                            ])
                                                            ->columnSpan(1),
                                                    ]),
                                            ])
                                            ->columns(1)
                                            ->collapsible()
                                            ->cloneable()
                                            ->reorderable()
                                            ->defaultItems(0)
                                            ->itemLabel(fn(array $state): ?string => $state['name'] ?? $state['sku'] ?? 'تنوع جدید')
                                            ->columnSpanFull()
                                            ->addActionLabel('افزودن تنوع جدید'),
                                    ])
                                    ->visible(fn(Get $get): bool => $get('product_type') === 'variable')
                                    ->collapsible()
                                    ->collapsed(false),



                                Section::make('SEO و متاداده')
                                    ->collapsible(true)
                                    ->collapsed(true)
                                    ->description('تنظیمات سئو و بهینه‌سازی موتورهای جستجو')
                                    ->schema([
                                        // SEO Meta Fields
                                        Group::make()
                                            ->relationship('seoMeta')
                                            ->schema([
                                                Section::make('اطلاعات سئو پایه')
                                                    ->description('اطلاعات بهینه‌سازی موتور جستجو')
                                                    ->schema([
                                                        TextInput::make('title')
                                                            ->label('عنوان متا')
                                                            ->maxLength(255)
                                                            ->helperText('حداکثر 60 کاراکتر برای نمایش بهتر در گوگل. در صورت خالی بودن، از نام دسته‌بندی استفاده می‌شود.')
                                                            ->columnSpanFull()
                                                            ->validationMessages([
                                                                'max' => 'عنوان متا نباید بیشتر از :max کاراکتر باشد.',
                                                            ]),

                                                        Textarea::make('description')
                                                            ->label('توضیحات متا')
                                                            ->maxLength(65535)
                                                            ->rows(3)
                                                            ->helperText('حداکثر 160 کاراکتر برای نمایش بهتر در نتایج جستجو')
                                                            ->columnSpanFull(),

                                                        TagsInput::make('keywords')
                                                            ->label('کلمات کلیدی')
                                                            ->helperText('کلمات کلیدی مرتبط با این دسته‌بندی را با کاما جدا کنید')
                                                            ->columnSpanFull(),
                                                    ])
                                                    ->columns(1)
                                                    ->collapsible(),

                                                Section::make('تنظیمات Open Graph')
                                                    ->description('تنظیمات اشتراک‌گذاری در شبکه‌های اجتماعی')
                                                    ->schema([
                                                        TextInput::make('og_title')
                                                            ->label('عنوان Open Graph')
                                                            ->maxLength(255)
                                                            ->helperText('عنوان برای اشتراک‌گذاری در فیسبوک، لینکدین و...')
                                                            ->columnSpanFull(),

                                                        Textarea::make('og_description')
                                                            ->label('توضیحات Open Graph')
                                                            ->maxLength(65535)
                                                            ->rows(3)
                                                            ->helperText('توضیحات برای اشتراک‌گذاری در شبکه‌های اجتماعی')
                                                            ->columnSpanFull(),

                                                        FileUpload::make('og_image')
                                                            ->label('تصویر Open Graph')
                                                            ->directory('product_category_attachments/og')
                                                            ->image()
                                                            ->imageEditor()
                                                            ->maxSize(1024)
                                                            ->helperText('تصویر برای اشتراک‌گذاری (توصیه: 1200×630 پیکسل)')
                                                            ->columnSpanFull(),
                                                    ])
                                                    ->columns(1)
                                                    ->collapsible()
                                                    ->collapsed(),

                                                Section::make('تنظیمات Twitter Card')
                                                    ->description('تنظیمات اشتراک‌گذاری در توییتر/ایکس')
                                                    ->schema([
                                                        TextInput::make('twitter_title')
                                                            ->label('عنوان Twitter Card')
                                                            ->maxLength(255)
                                                            ->helperText('عنوان برای Twitter Card')
                                                            ->columnSpanFull(),

                                                        Textarea::make('twitter_description')
                                                            ->label('توضیحات Twitter Card')
                                                            ->maxLength(65535)
                                                            ->rows(3)
                                                            ->helperText('توضیحات برای Twitter Card')
                                                            ->columnSpanFull(),

                                                        FileUpload::make('twitter_image')
                                                            ->label('تصویر Twitter Card')
                                                            ->directory('product_category_attachments/twitter')
                                                            ->image()
                                                            ->imageEditor()
                                                            ->maxSize(1024)
                                                            ->helperText('تصویر برای Twitter Card (توصیه: 800×418 پیکسل)')
                                                            ->columnSpanFull(),
                                                    ])
                                                    ->columns(1)
                                                    ->collapsible()
                                                    ->collapsed(),

                                                Section::make('تنظیمات پیشرفته سئو')
                                                    ->schema([
                                                        TextInput::make('canonical_url')
                                                            ->label('آدرس کانونیکال')
                                                            ->maxLength(500)
                                                            ->url()
                                                            ->helperText('آدرس URL اصلی این دسته‌بندی (در صورت داشتن چند URL)')
                                                            ->columnSpanFull(),

                                                        Toggle::make('robots_index')
                                                            ->label('ایندکس توسط ربات‌ها')
                                                            ->default(true)
                                                            ->inline(false)
                                                            ->helperText('آیا موتورهای جستجو این صفحه را ایندکس کنند؟'),

                                                        Toggle::make('robots_follow')
                                                            ->label('دنبال کردن لینک‌ها توسط ربات‌ها')
                                                            ->default(true)
                                                            ->inline(false)
                                                            ->helperText('آیا موتورهای جستجو لینک‌های این صفحه را دنبال کنند؟'),
                                                    ])
                                                    ->columns(2)
                                                    ->collapsible()
                                                    ->collapsed(),
                                            ]),

                                    ]),

                            ]),

                        // Right Column (4/12) - Sidebar
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('وضعیت و دسته‌بندی')
                                    ->collapsible(true)
                                    ->schema([
                                        Select::make('product_type')
                                            ->label('نوع محصول')
                                            ->options([
                                                'simple' => 'ساده',
                                                'variable' => 'متغیر',
                                            ])
                                            ->required()
                                            ->live()
                                            ->default('simple')
                                            ->native(false)
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                            ]),
                                        Select::make('vendor_id')
                                            ->label('فروشنده')
                                            ->relationship('vendor', 'shop_name')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                            ]),

                                        Select::make('brand_id')
                                            ->label('برند')
                                            ->relationship('brand', 'name')
                                            ->searchable()
                                            ->preload(),

                                        Select::make('categories')
                                            ->label('دسته‌بندی‌ها')
                                            ->relationship('categories', 'name')
                                            ->multiple()
                                            ->searchable()
                                            ->preload()
                                            ->helperText('حداقل یک دسته‌بندی الزامی است.')
                                            ->required()
                                            ->validationMessages([
                                                'required' => 'انتخاب حداقل یک :attribute الزامی است.',
                                            ]),

                                        Select::make('labels')
                                            ->label('لیبل محصول')
                                            ->relationship('labels', 'name')
                                            ->multiple()
                                            ->searchable()
                                            ->preload(),


                                        Select::make('tags')
                                            ->label('تگ‌های محصول')
                                            ->relationship('labels', 'name')
                                            ->multiple()
                                            ->searchable()
                                            ->preload(),

                                        Select::make('status')
                                            ->label('وضعیت محصول')
                                            ->options([
                                                'draft' => 'پیش‌نویس',
                                                'published' => 'منتشر شده',
                                                'out_of_stock' => 'ناموجود',
                                                'discontinued' => 'توقف تولید',
                                            ])
                                            ->required()
                                            ->default('draft')
                                            ->native(false)
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                            ]),

                                        Toggle::make('is_featured')
                                            ->label('محصول ویژه')
                                            ->helperText('نمایش در بخش محصولات ویژه'),

                                        Toggle::make('is_new')
                                            ->label('محصول جدید')
                                            ->helperText('نمایش برچسب جدید'),

                                    ]),


                                Section::make('تصاویر و رسانه')
                                    ->description('تصویر اصلی، گالری و تصاویر اضافی محصول')
                                    ->schema([

                                        SpatieMediaLibraryFileUpload::make('featured_image')
                                            ->label('تصویر شاخص')
                                            ->collection('attachments')
                                            ->collection('attachments')
                                            ->responsiveImages(),
                                        // Gallery using Spatie Media Library
                                        SpatieMediaLibraryFileUpload::make('gallery')
                                            ->label('گالری تصاویر')
                                            ->collection('attachments')
                                            ->multiple()
                                            ->collection('attachments')
                                            ->helperText('تصاویر گالری محصول (حداکثر 10 تصویر، هر کدام حداکثر 2MB)')
                                            ->responsiveImages(),

                                    ])
                                    ->collapsible(),


                                Section::make('خلاصه نظرات (AI)')
                                    ->description('تصویر شاخص و گالری تصاویر')
                                    ->schema([
                                        Textarea::make('ai_comment_summary')
                                            ->rows(3)
                                            ->label('خلاصه')
                                            ->columnSpanFull()
                                            ->disabled()
                                            ->helperText('خلاصه تولید شده توسط هوش مصنوعی از نظرات کاربران.'),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    /**
     * ========================================
     * TABLE SCHEMA
     * ========================================
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('شناسه')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                ImageColumn::make('featured_image')
                    ->label('تصویر')
                    ->circular()
                    ->defaultImageUrl(url('/images/placeholder.png'))
                    ->toggleable(),

                TextColumn::make('name')
                    ->label('نام محصول')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->weight('bold'),

                TextColumn::make('vendor.shop_name')
                    ->label('فروشنده')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('brand.name')
                    ->label('برند')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('price')
                    ->label('قیمت')
                    ->sortable()
                    ->money('IRR')
                    ->color('success'),

                TextColumn::make('stock_quantity')
                    ->label('موجودی')
                    ->sortable()
                    ->badge()
                    ->color(fn(int $state): string => match (true) {
                        $state > 10 => 'success',
                        $state > 0 => 'warning',
                        default => 'danger',
                    }),

                TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'draft' => 'پیش‌نویس',
                        'published' => 'منتشر شده',
                        'out_of_stock' => 'ناموجود',
                        'discontinued' => 'توقف تولید',
                        default => $state,
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'draft' => 'gray',
                        'published' => 'success',
                        'out_of_stock' => 'danger',
                        'discontinued' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                IconColumn::make('is_featured')
                    ->label('ویژه')
                    ->boolean()
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('warning')
                    ->falseColor('gray')
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
             ->filters([
                SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'draft' => 'پیش‌نویس',
                        'published' => 'منتشر شده',
                        'out_of_stock' => 'ناموجود',
                        'discontinued' => 'توقف تولید',
                    ])
                    ->native(false),

                TernaryFilter::make('is_featured')
                    ->label('ویژه')
                    ->placeholder('همه')
                    ->trueLabel('فقط ویژه')
                    ->falseLabel('غیر ویژه'),

                SelectFilter::make('vendor_id')
                    ->label('فروشنده')
                    ->relationship('vendor', 'shop_name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('brand_id')
                    ->label('برند')
                    ->relationship('brand', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('categories')
                    ->label('دسته‌بندی')
                    ->relationship('categories', 'name')
                    ->searchable()
                    ->preload()
                    ->multiple(),

                Filter::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->form([
                        DatePicker::make('created_from')
                            ->label('از تاریخ')
                            ->native(false),
                        DatePicker::make('created_until')
                            ->label('تا تاریخ')
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder =>
                                $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder =>
                                $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('مشاهده')
                    ->color('info'),

                EditAction::make()
                    ->label('ویرایش')
                    ->color('warning')
                    ->visible(fn ($record) => !$record->trashed()),

                DeleteAction::make()
                    ->label('حذف')
                    ->color('danger')
                    ->visible(fn ($record) => !$record->trashed()),

                RestoreAction::make()
                    ->label('بازیابی')
                    ->color('success')
                    ->visible(fn ($record) => $record->trashed()),

                ForceDeleteAction::make()
                    ->label('حذف دائمی')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('حذف دائمی محصول')
                    ->modalDescription('آیا مطمئن هستید؟ این عملیات قابل بازگشت نیست!')
                    ->modalSubmitActionLabel('بله، حذف شود')
                    ->visible(fn ($record) => $record->trashed()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('حذف انتخاب شده‌ها')
                        ->visible(fn ($livewire) => $livewire->activeTab !== 'deleted'),

                    RestoreBulkAction::make()
                        ->label('بازیابی انتخاب شده‌ها')
                        ->visible(fn ($livewire) => $livewire->activeTab === 'deleted'),

                    ForceDeleteBulkAction::make()
                        ->label('حذف دائمی انتخاب شده‌ها')
                        ->requiresConfirmation()
                        ->modalHeading('حذف دائمی محصولات')
                        ->modalDescription('آیا مطمئن هستید؟ این عملیات قابل بازگشت نیست!')
                        ->modalSubmitActionLabel('بله، حذف شوند')
                        ->visible(fn ($livewire) => $livewire->activeTab === 'deleted'),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped();
    }

/**
     * ========================================
     * NAVIGATION BADGE (Published Products Count)
     * ========================================
     */
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'published')->count();
    }

    /**
     * ========================================
     * NAVIGATION BADGE COLOR (Green for Published)
     * ========================================
     */
    public static function getNavigationBadgeColor(): ?string
    {
        return 'success'; // Green color for published products
   }
    /**
     * ========================================
     * RELATIONS
     * ========================================
     */
    public static function getRelations(): array
    {
        return [
            RelationManagers\ReviewsRelationManager::class,
            RelationManagers\QuestionsRelationManager::class,
        ];
    }
    /**
     * Generate variant name from selected attributes
     */
    protected static function generateVariantName(?array $attributeValues): string
    {
        if (empty($attributeValues)) {
            return '';
        }

        $names = [];

        foreach ($attributeValues as $item) {
            if (!isset($item['attribute_id']) || !isset($item['value_id'])) {
                continue;
            }

            $attribute = \App\Models\ProductAttribute::find($item['attribute_id']);
            $value = \App\Models\ProductAttributeValue::find($item['value_id']);

            if ($attribute && $value) {
                $names[] = "{$attribute->name}: {$value->name}";
            }
        }

        return implode(' - ', $names);
    }
    /**
     * ========================================
     * PAGES
     * ========================================
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'view' => Pages\ViewProduct::route('/{record}'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    /**
     * ========================================
     * GLOBAL SEARCH
     * ========================================
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'slug', 'sku', 'vendor.shop_name', 'brand.name'];
    }
}
