<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\ShippingMethodResource\Pages;
use App\Filament\Resources\ShippingMethodResource\RelationManagers;
use App\Models\ShippingMethod;
use App\Models\Province;
use App\Models\City;
use App\Models\UserGroup;
use App\Models\ProductCategory;
use App\Models\Setting;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Filters\TrashedFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ShippingMethodResource extends Resource
{
    protected static ?string $model = ShippingMethod::class;


    protected static ?string $navigationLabel = 'روش‌های ارسال';

    protected static ?string $modelLabel = 'روش ارسال';

    protected static ?string $pluralModelLabel = 'روش‌های ارسال';


    protected static ?int $navigationSort = 1;


    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت فروشگاه';
    }
    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-truck';
    }


    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Tabs::make('shipping_method_tabs')
                ->tabs([
                    // Tab 1: اطلاعات اصلی
                    Tab::make('اطلاعات اصلی')
                        ->icon('heroicon-o-information-circle')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    // نام روش ارسال
                                    TextInput::make('name')
                                        ->label('نام روش ارسال')
                                        ->placeholder('مثال: پست پیشتاز')
                                        ->required()
                                        ->maxLength(255)
                                        ->columnSpan(1)
                                        ->validationMessages([
                                            'required' => 'نام روش ارسال الزامی است.',
                                            'max' => 'نام نباید بیشتر از :max کاراکتر باشد.',
                                        ]),

                                    // نوع روش ارسال
                                    Select::make('type')
                                        ->label('نوع روش ارسال')
                                        ->options([
                                            'post_private' => 'پست خصوصی',
                                            'post_company' => 'شرکت پست',
                                            'courier_intracity' => 'پیک درون شهری',
                                            'express' => 'پست پیشتاز',
                                            'vendor' => 'ارسال توسط فروشنده',
                                            'pickup' => 'تحویل حضوری',
                                        ])
                                        ->required()
                                        ->searchable()
                                        ->columnSpan(1)
                                        ->validationMessages([
                                            'required' => 'نوع روش ارسال الزامی است.',
                                        ]),

                                    // نوع منطقه
                                    Select::make('zone_type')
                                        ->label('نوع منطقه')
                                        ->options([
                                            'intracity' => 'درون شهری',
                                            'intercity' => 'بین شهری',
                                            'both' => 'هر دو',
                                        ])
                                        ->default('both')
                                        ->required()
                                        ->columnSpan(1)
                                        ->validationMessages([
                                            'required' => 'نوع منطقه الزامی است.',
                                        ]),

                                    // ترتیب نمایش
                                    TextInput::make('order')
                                        ->label('ترتیب نمایش')
                                        ->numeric()
                                        ->default(0)
                                        ->minValue(0)
                                        ->columnSpan(1)
                                        ->helperText('عدد کوچکتر در اولویت بالاتر نمایش داده می‌شود')
                                        ->validationMessages([
                                            'numeric' => 'ترتیب باید عدد باشد.',
                                            'min' => 'ترتیب نمی‌تواند منفی باشد.',
                                        ]),

                                    // توضیحات
                                    Textarea::make('description')
                                        ->label('توضیحات')
                                        ->placeholder('توضیحات کامل درباره روش ارسال...')
                                        ->rows(4)
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    // Tab 2: قیمت‌گذاری
                    Tab::make('قیمت‌گذاری')
                        ->icon('heroicon-o-currency-dollar')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    // قیمت پایه
                                    TextInput::make('base_price')
                                        ->label('قیمت پایه (تومان)')
                                        ->numeric()
                                        ->default(0)
                                        ->minValue(0)
                                        ->required()
                                        ->suffix('تومان')
                                        ->columnSpan(1)
                                        ->validationMessages([
                                            'required' => 'قیمت پایه الزامی است.',
                                            'numeric' => 'قیمت باید عدد باشد.',
                                            'min' => 'قیمت نمی‌تواند منفی باشد.',
                                        ]),

                                    // قیمت به ازای وزن
                                    TextInput::make('price_per_kg')
                                        ->label('قیمت به ازای هر کیلوگرم (تومان)')
                                        ->numeric()
                                        ->default(0)
                                        ->minValue(0)
                                        ->suffix('تومان')
                                        ->columnSpan(1)
                                        ->helperText('هزینه اضافی برای هر کیلوگرم وزن'),

                                    // قیمت به ازای مسافت
                                    TextInput::make('price_per_km')
                                        ->label('قیمت به ازای هر کیلومتر (تومان)')
                                        ->numeric()
                                        ->default(0)
                                        ->minValue(0)
                                        ->suffix('تومان')
                                        ->columnSpan(1)
                                        ->helperText('برای ارسال درون شهری - محاسبه براساس مسافت')
                                        ->visible(
                                            fn(Get $get): bool =>
                                            in_array($get('zone_type'), ['intracity', 'both'])
                                        ),

                                    // آستانه ارسال رایگان
                                    TextInput::make('free_shipping_threshold')
                                        ->label('آستانه ارسال رایگان (تومان)')
                                        ->numeric()
                                        ->minValue(0)
                                        ->suffix('تومان')
                                        ->columnSpan(1)
                                        ->helperText('خالی = بدون ارسال رایگان'),
                                ]),

                            Section::make('مالیات')
                                ->schema([
                                    Grid::make(2)
                                        ->schema([
                                            // مشمول مالیات
                                            Toggle::make('has_tax')
                                                ->label('مشمول مالیات')
                                                ->default(false)
                                                ->reactive()
                                                ->columnSpan(1),

                                            // کلید تنظیمات مالیات
                                            Select::make('tax_setting_key')
                                                ->label('نرخ مالیات')
                                                ->options(function () {
                                                    return Setting::where('name', 'like', '%tax%')
                                                        ->pluck('value', 'name')
                                                        ->map(fn($value, $key) => "{$key} ({$value}%)");
                                                })
                                                ->searchable()
                                                ->columnSpan(1)
                                                ->visible(fn(Get $get): bool => $get('has_tax') === true)
                                                ->helperText('از جدول تنظیمات دریافت می‌شود'),
                                        ]),
                                ]),
                        ]),

                    // Tab 3: محدودیت‌های فیزیکی
                    Tab::make('محدودیت‌ها')
                        ->icon('heroicon-o-scale')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    // حداکثر وزن
                                    TextInput::make('max_weight')
                                        ->label('حداکثر وزن (گرم)')
                                        ->numeric()
                                        ->minValue(0)
                                        ->suffix('گرم')
                                        ->columnSpan(1)
                                        ->helperText('خالی = بدون محدودیت'),

                                    // حداکثر طول
                                    TextInput::make('max_length')
                                        ->label('حداکثر طول (سانتی‌متر)')
                                        ->numeric()
                                        ->minValue(0)
                                        ->suffix('سانتی‌متر')
                                        ->columnSpan(1),

                                    // حداکثر عرض
                                    TextInput::make('max_width')
                                        ->label('حداکثر عرض (سانتی‌متر)')
                                        ->numeric()
                                        ->minValue(0)
                                        ->suffix('سانتی‌متر')
                                        ->columnSpan(1),

                                    // حداکثر ارتفاع
                                    TextInput::make('max_height')
                                        ->label('حداکثر ارتفاع (سانتی‌متر)')
                                        ->numeric()
                                        ->minValue(0)
                                        ->suffix('سانتی‌متر')
                                        ->columnSpan(1),
                                ]),
                        ]),

                    // Tab 4: زمان تحویل
                    Tab::make('زمان تحویل')
                        ->icon('heroicon-o-clock')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    // حداقل روز تحویل
                                    TextInput::make('estimated_delivery_days_min')
                                        ->label('حداقل روز تحویل')
                                        ->numeric()
                                        ->minValue(0)
                                        ->suffix('روز')
                                        ->columnSpan(1)
                                        ->helperText('مثال: 2 روز'),

                                    // حداکثر روز تحویل
                                    TextInput::make('estimated_delivery_days_max')
                                        ->label('حداکثر روز تحویل')
                                        ->numeric()
                                        ->minValue(0)
                                        ->suffix('روز')
                                        ->columnSpan(1)
                                        ->helperText('مثال: 5 روز'),
                                ]),

                            Section::make('تاریخ‌های قابل انتخاب ارسال')
                                ->description('تاریخ‌هایی که مشتری می‌تواند برای ارسال انتخاب کند')
                                ->schema([
                                    Repeater::make('available_delivery_dates')
                                        ->label('روزهای قابل تحویل')
                                        ->schema([
                                            Hidden::make('day_key'),

                                            TextInput::make('day_name')
                                                ->label('روز')
                                                ->disabled()
                                                ->dehydrated(true),

                                            Toggle::make('value')
                                                ->label('فعال')
                                                ->inline(false)
                                                ->default(false),
                                        ])
                                        ->columns(2)
                                        ->compact()
                                        ->reorderable(false)
                                        ->addable(false)
                                        ->deletable(false)
                                        ->collapsible(false)
                                        ->mutateDehydratedStateUsing(function ($state) {
                                            // Ensure day_name is always present when saving
                                            $dayNames = [
                                                'saturday' => 'شنبه',
                                                'sunday' => 'یکشنبه',
                                                'monday' => 'دوشنبه',
                                                'tuesday' => 'سه‌شنبه',
                                                'wednesday' => 'چهارشنبه',
                                                'thursday' => 'پنجشنبه',
                                                'friday' => 'جمعه',
                                            ];

                                            return collect($state)->map(function ($item) use ($dayNames) {
                                                if (empty($item['day_name']) && isset($item['day_key'])) {
                                                    $item['day_name'] = $dayNames[$item['day_key']] ?? $item['day_key'];
                                                }
                                                return $item;
                                            })->toArray();
                                        })
                                        ->default(fn() => [
                                            ['day_key' => 'saturday', 'day_name' => 'شنبه', 'value' => false],
                                            ['day_key' => 'sunday', 'day_name' => 'یکشنبه', 'value' => false],
                                            ['day_key' => 'monday', 'day_name' => 'دوشنبه', 'value' => false],
                                            ['day_key' => 'tuesday', 'day_name' => 'سه‌شنبه', 'value' => false],
                                            ['day_key' => 'wednesday', 'day_name' => 'چهارشنبه', 'value' => false],
                                            ['day_key' => 'thursday', 'day_name' => 'پنجشنبه', 'value' => false],
                                            ['day_key' => 'friday', 'day_name' => 'جمعه', 'value' => false],
                                        ])
                                        ->helperText('انتخاب روزهایی که این روش حمل و نقل در آن‌ها قابل تحویل است')
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    // Tab 5: حامل و پیگیری
                    Tab::make('حامل')
                        ->icon('heroicon-o-building-office')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    // نام حامل
                                    Select::make('carrier')
                                        ->label('حامل')
                                        ->options([
                                            'post' => 'پست جمهوری اسلامی',
                                            'tipax' => 'تیپاکس',
                                            'chapar' => 'چاپار',
                                            'mahex' => 'ماهکس',
                                            'alopeyk' => 'الوپیک',
                                            'miare' => 'میاره',
                                            'custom' => 'سفارشی',
                                        ])
                                        ->searchable()
                                        ->columnSpan(1),

                                    // آدرس پیگیری
                                    TextInput::make('tracking_url')
                                        ->label('آدرس پیگیری')
                                        ->url()
                                        ->placeholder('https://tracking.example.com/{tracking_code}')
                                        ->maxLength(500)
                                        ->columnSpan(1)
                                        ->helperText('از {tracking_code} به عنوان متغیر استفاده کنید'),
                                ]),
                        ]),

                    // Tab 6: مناطق تحت پوشش
                    Tab::make('مناطق')
                        ->icon('heroicon-o-map')
                        ->schema([
                            Repeater::make('location_coverage')
                                ->label('استان‌ها و شهرهای تحت پوشش')
                                ->schema([
                                    Grid::make(4)
                                        ->schema([
                                            Select::make('province_id')
                                                ->label('استان')
                                                ->options(Province::pluck('name', 'id'))
                                                ->searchable()
                                                ->reactive()
                                                ->required()
                                                ->columnSpan(1)
                                                ->validationMessages([
                                                    'required' => 'انتخاب استان الزامی است.',
                                                ]),

                                            Select::make('city_id')
                                                ->label('شهر (اختیاری)')
                                                ->options(function (Get $get) {
                                                    $provinceId = $get('province_id');
                                                    if (!$provinceId) {
                                                        return [];
                                                    }
                                                    return City::where('province_id', $provinceId)
                                                        ->pluck('name', 'id');
                                                })
                                                ->searchable()
                                                ->columnSpan(1)
                                                ->helperText('خالی = تمام شهرهای استان'),

                                            TextInput::make('price_adjustment')
                                                ->label('تعدیل قیمت')
                                                ->numeric()
                                                ->default(0)
                                                ->suffix('تومان/%')
                                                ->columnSpan(1)
                                                ->helperText('مثبت = افزایش، منفی = کاهش'),

                                            Select::make('adjustment_type')
                                                ->label('نوع تعدیل')
                                                ->options([
                                                    'fixed' => 'مبلغ ثابت',
                                                    'percentage' => 'درصد',
                                                ])
                                                ->default('fixed')
                                                ->required()
                                                ->columnSpan(1),

                                            TextInput::make('delivery_days_adjustment')
                                                ->label('تعدیل روزهای تحویل')
                                                ->numeric()
                                                ->default(0)
                                                ->suffix('روز')
                                                ->columnSpan(1)
                                                ->helperText('مثبت = افزایش، منفی = کاهش'),

                                            Toggle::make('is_available')
                                                ->label('فعال در این منطقه')
                                                ->default(true)
                                                ->columnSpan(1),
                                        ]),
                                ])
                                ->addActionLabel('افزودن منطقه')
                                ->collapsible()
                                ->itemLabel(function (array $state): ?string {
                                    if (!isset($state['province_id'])) {
                                        return 'منطقه جدید';
                                    }

                                    $provinceName = Province::find($state['province_id'])?->name;
                                    $cityName = isset($state['city_id'])
                                        ? City::find($state['city_id'])?->name
                                        : null;

                                    return $provinceName . ($cityName ? " - {$cityName}" : ' (کل استان)');
                                })
                                ->columnSpanFull(),
                        ]),

                    // Tab 7: گروه‌های کاربری
                    Tab::make('گروه‌ها')
                        ->icon('heroicon-o-user-group')
                        ->schema([
                            Repeater::make('user_groups_config')
                                ->label('تخفیف برای گروه‌های کاربری')
                                ->schema([
                                    Grid::make(3)
                                        ->schema([
                                            Select::make('user_group_id')
                                                ->label('گروه کاربری')
                                                ->options(UserGroup::pluck('name', 'id'))
                                                ->searchable()
                                                ->columnSpan(1),

                                            TextInput::make('discount_amount')
                                                ->label('مبلغ تخفیف')
                                                ->numeric()
                                                ->default(0)
                                                ->minValue(0)
                                                ->suffix('تومان/%')
                                                ->columnSpan(1),

                                            Select::make('discount_type')
                                                ->label('نوع تخفیف')
                                                ->options([
                                                    'fixed' => 'مبلغ ثابت',
                                                    'percentage' => 'درصد',
                                                ])
                                                ->default('fixed')
                                                ->required()
                                                ->columnSpan(1),
                                        ]),
                                ])
                                ->addActionLabel('افزودن گروه')
                                ->collapsible()
                                ->itemLabel(function (array $state): ?string {
                                    if (!isset($state['user_group_id'])) {
                                        return 'گروه جدید';
                                    }
                                    return UserGroup::find($state['user_group_id'])?->name ?? 'گروه جدید';
                                })
                                ->columnSpanFull(),
                        ]),

                    // Tab 8: دسته‌بندی محصولات
                    Tab::make('دسته‌بندی‌ها')
                        ->icon('heroicon-o-tag')
                        ->schema([
                            Repeater::make('category_config')
                                ->label('تعدیل قیمت برای دسته‌بندی‌ها')
                                ->schema([
                                    Grid::make(3)
                                        ->schema([
                                            Select::make('product_category_id')
                                                ->label('دسته‌بندی محصول')
                                                ->options(ProductCategory::pluck('name', 'id'))
                                                ->searchable()
                                                ->columnSpan(1),

                                            TextInput::make('price_adjustment')
                                                ->label('تعدیل قیمت')
                                                ->numeric()
                                                ->default(0)
                                                ->suffix('تومان/%')
                                                ->columnSpan(1)
                                                ->helperText('مثبت = افزایش، منفی = کاهش'),

                                            Select::make('adjustment_type')
                                                ->label('نوع تعدیل')
                                                ->options([
                                                    'fixed' => 'مبلغ ثابت',
                                                    'percentage' => 'درصد',
                                                ])
                                                ->default('fixed')
                                                ->required()
                                                ->columnSpan(1),
                                        ]),
                                ])
                                ->addActionLabel('افزودن دسته‌بندی')
                                ->collapsible()
                                ->itemLabel(function (array $state): ?string {
                                    if (!isset($state['product_category_id'])) {
                                        return 'دسته‌بندی جدید';
                                    }
                                    return ProductCategory::find($state['product_category_id'])?->name ?? 'دسته‌بندی جدید';
                                })
                                ->columnSpanFull(),
                        ]),
                    // Tab 9: تنظیمات
                    Tab::make('تنظیمات')
                        ->icon('heroicon-o-cog-6-tooth')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    // فعال/غیرفعال
                                    Toggle::make('is_active')
                                        ->label('فعال')
                                        ->default(true)
                                        ->columnSpan(1),

                                    // نیاز به آدرس
                                    Toggle::make('requires_address')
                                        ->label('نیاز به آدرس')
                                        ->default(true)
                                        ->columnSpan(1)
                                        ->helperText('آیا برای این روش ارسال، آدرس الزامی است؟'),

                                    // نیاز به شماره تماس
                                    Toggle::make('requires_phone')
                                        ->label('نیاز به شماره تماس')
                                        ->default(true)
                                        ->columnSpan(1)
                                        ->helperText('آیا برای این روش ارسال، شماره تماس الزامی است؟'),
                                ]),

                            Section::make('تنظیمات اضافی (JSON)')
                                ->schema([
                                    KeyValue::make('settings')
                                        ->label('تنظیمات JSON')
                                        ->keyLabel('کلید')
                                        ->valueLabel('مقدار')
                                        ->addActionLabel('افزودن تنظیم')
                                        ->helperText('تنظیمات اضافی به صورت JSON'),
                                ]),
                        ]),
                ])
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // شناسه
                TextColumn::make('id')
                    ->label('شناسه')
                    ->sortable()
                    ->searchable(),

                // نام
                TextColumn::make('name')
                    ->label('نام روش ارسال')
                    ->sortable()
                    ->searchable()
                    ->description(fn(ShippingMethod $record): string => $record->description ?? ''),

                // نوع
                TextColumn::make('type')
                    ->label('نوع')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'post_private' => 'پست خصوصی',
                        'post_company' => 'شرکت پست',
                        'courier_intracity' => 'پیک درون شهری',
                        'express' => 'پست پیشتاز',
                        'vendor' => 'ارسال فروشنده',
                        'pickup' => 'تحویل حضوری',
                        default => $state,
                    })
                    ->colors([
                        'primary' => 'post_private',
                        'success' => 'express',
                        'warning' => 'courier_intracity',
                        'danger' => 'vendor',
                        'secondary' => 'pickup',
                    ]),

                // نوع منطقه
                TextColumn::make('zone_type')
                    ->label('نوع منطقه')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'intracity' => 'درون شهری',
                        'intercity' => 'بین شهری',
                        'both' => 'هر دو',
                        default => $state,
                    })
                    ->colors([
                        'success' => 'both',
                        'warning' => 'intracity',
                        'primary' => 'intercity',
                    ]),

                // قیمت پایه
                TextColumn::make('base_price')
                    ->label('قیمت پایه')
                    ->numeric(
                        decimalPlaces: 0,
                        decimalSeparator: '.',
                        thousandsSeparator: ',',
                    )
                    ->suffix(' تومان')
                    ->sortable(),

                // حامل
                TextColumn::make('carrier')
                    ->label('حامل')
                    ->formatStateUsing(fn(?string $state): string => match ($state) {
                        'post' => 'پست',
                        'tipax' => 'تیپاکس',
                        'chapar' => 'چاپار',
                        'mahex' => 'ماهکس',
                        'alopeyk' => 'الوپیک',
                        'miare' => 'میاره',
                        'custom' => 'سفارشی',
                        default => $state ?? '-',
                    })
                    ->sortable(),

                // زمان تحویل
                TextColumn::make('estimated_delivery_days')
                    ->label('زمان تحویل')
                    ->state(function (ShippingMethod $record): string {
                        if ($record->estimated_delivery_days_min && $record->estimated_delivery_days_max) {
                            return "{$record->estimated_delivery_days_min} - {$record->estimated_delivery_days_max} روز";
                        }
                        return '-';
                    }),

                // ترتیب
                TextColumn::make('order')
                    ->label('ترتیب')
                    ->sortable(),

                // وضعیت
                IconColumn::make('is_active')
                    ->label('وضعیت')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),

                // تاریخ ایجاد
                TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // تاریخ بروزرسانی
                TextColumn::make('updated_at')
                    ->label('تاریخ بروزرسانی')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // فیلتر نوع
                SelectFilter::make('type')
                    ->label('نوع')
                    ->options([
                        'post_private' => 'پست خصوصی',
                        'post_company' => 'شرکت پست',
                        'courier_intracity' => 'پیک درون شهری',
                        'express' => 'پست پیشتاز',
                        'vendor' => 'ارسال فروشنده',
                        'pickup' => 'تحویل حضوری',
                    ])
                    ->multiple(),

                // فیلتر نوع منطقه
                SelectFilter::make('zone_type')
                    ->label('نوع منطقه')
                    ->options([
                        'intracity' => 'درون شهری',
                        'intercity' => 'بین شهری',
                        'both' => 'هر دو',
                    ]),

                // فیلتر حامل
                SelectFilter::make('carrier')
                    ->label('حامل')
                    ->options([
                        'post' => 'پست',
                        'tipax' => 'تیپاکس',
                        'chapar' => 'چاپار',
                        'mahex' => 'ماهکس',
                        'alopeyk' => 'الوپیک',
                        'miare' => 'میاره',
                        'custom' => 'سفارشی',
                    ]),

                // فیلتر وضعیت
                TernaryFilter::make('is_active')
                    ->label('وضعیت')
                    ->placeholder('همه')
                    ->trueLabel('فعال')
                    ->falseLabel('غیرفعال'),

                // فیلتر مالیات
                TernaryFilter::make('has_tax')
                    ->label('مشمول مالیات')
                    ->placeholder('همه')
                    ->trueLabel('بله')
                    ->falseLabel('خیر'),

                TrashedFilter::make()
                    ->label('وضعیت حذف')
                    ->placeholder('فعال')
                    ->trueLabel('حذف شده')
                    ->falseLabel('فعال')
                    ->native(false),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('مشاهده')
                    ->icon('heroicon-o-eye'),
                EditAction::make()
                    ->label('ویرایش')
                    ->icon('heroicon-o-pencil'),
                DeleteAction::make()
                    ->label('حذف')
                    ->icon('heroicon-o-trash'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('حذف گروهی'),
                    RestoreBulkAction::make()
                        ->label('بازیابی'),
                ]),
            ])
            ->defaultSort('order', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\OrdersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShippingMethods::route('/'),
            'create' => Pages\CreateShippingMethod::route('/create'),
            'edit' => Pages\EditShippingMethod::route('/{record}/edit'),
            'view' => Pages\ViewShippingMethod::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
