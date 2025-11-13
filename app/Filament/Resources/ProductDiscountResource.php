<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductDiscountResource\Pages;
use App\Models\ProductDiscount;
use App\Models\ProductCategory;
use App\Models\ProductTag;
use App\Models\Product;
use App\Models\User;
use App\Models\UserGroup;
use App\Models\PaymentGateway;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;

class ProductDiscountResource extends Resource
{
    protected static ?string $model = ProductDiscount::class;

    protected static ?string $navigationLabel = 'تخفیف‌های محصول';
    protected static ?string $modelLabel = 'تخفیف';
    protected static ?string $pluralModelLabel = 'تخفیف‌ها';
    protected static ?int $navigationSort = 2;


    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-receipt-percent';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت فروشگاه';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Tabs::make('Tabs')
                    ->tabs([
                        Tabs\Tab::make('اطلاعات اصلی')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('نام تخفیف')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull()
                                    ->validationMessages([
                                        'required' => 'نام تخفیف الزامی است.',
                                    ]),

                                Forms\Components\TextInput::make('code')
                                    ->label('کد تخفیف')
                                    ->unique(ProductDiscount::class, ignoreRecord: true)
                                    ->maxLength(50)
                                    ->required()
                                    ->suffixAction(
                                        Action::make('generate_code')
                                            ->icon('heroicon-o-sparkles')
                                            ->tooltip('تولید خودکار کد')
                                            ->action(function (Set $set) {
                                                $set('code', \generateDiscountCode());
                                            })
                                    )
                                    ->helperText('اختیاری - برای کد تخفیف عمومی')
                                    ->validationMessages([
                                        'unique' => 'این کد قبلاً استفاده شده است.',
                                    ]),

                                Forms\Components\Textarea::make('description')
                                    ->label('توضیحات')
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\Select::make('type')
                                    ->label('نوع تخفیف')
                                    ->options([
                                        'percentage' => 'درصدی',
                                        'fixed' => 'مبلغ ثابت',
                                    ])
                                    ->required()
                                    ->default('percentage')
                                    ->live()
                                    ->validationMessages([
                                        'required' => 'نوع تخفیف الزامی است.',
                                    ]),

                                Forms\Components\TextInput::make('value')
                                    ->label(
                                        fn(Get $get) =>
                                        $get('type') === 'percentage' ? 'درصد تخفیف' : 'مبلغ تخفیف (تومان)'
                                    )
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->suffix(
                                        fn(Get $get) =>
                                        $get('type') === 'percentage' ? '%' : 'تومان'
                                    )
                                    ->validationMessages([
                                        'required' => 'مقدار تخفیف الزامی است.',
                                        'numeric' => 'مقدار باید عدد باشد.',
                                        'min' => 'مقدار نمی‌تواند منفی باشد.',
                                    ]),

                                Forms\Components\TextInput::make('max_discount_amount')
                                    ->label('حداکثر مبلغ تخفیف')
                                    ->numeric()
                                    ->minValue(0)
                                    ->suffix('تومان')
                                    ->helperText('فقط برای تخفیف درصدی')
                                    ->visible(fn(Get $get) => $get('type') === 'percentage'),
                            ]),

                        Tabs\Tab::make('شرایط اعمال')
                            ->icon('heroicon-o-funnel')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('min_cart_amount')
                                            ->label('حداقل مبلغ سبد خرید')
                                            ->numeric()
                                            ->minValue(0)
                                            ->suffix('تومان')
                                            ->helperText('خالی = بدون محدودیت'),

                                        Forms\Components\TextInput::make('min_quantity')
                                            ->label('حداقل تعداد محصول')
                                            ->numeric()
                                            ->minValue(1)
                                            ->helperText('خالی = بدون محدودیت'),
                                    ]),

                                Forms\Components\Select::make('user_group_id')
                                    ->label('گروه کاربری خاص')
                                    ->relationship('userGroup', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->helperText('خالی = برای همه گروه‌ها'),

                                Forms\Components\Select::make('users')
                                    ->label('کاربران خاص')
                                    ->relationship('users', 'email')
                                    ->multiple()
                                    ->searchable()
                                    ->preload()
                                    ->helperText('خالی = برای همه کاربران'),

                                Forms\Components\Select::make('categories')
                                    ->label('دسته‌بندی‌های خاص')
                                    ->relationship('categories', 'name')
                                    ->multiple()
                                    ->searchable()
                                    ->preload()
                                    ->helperText('خالی = برای همه دسته‌بندی‌ها'),

                                Forms\Components\Select::make('tags')
                                    ->label('برچسب‌های خاص')
                                    ->relationship('tags', 'name')
                                    ->multiple()
                                    ->searchable()
                                    ->preload()
                                    ->helperText('خالی = برای همه برچسب‌ها'),

                                Forms\Components\Select::make('products')
                                    ->label('محصولات خاص')
                                    ->relationship('products', 'name')
                                    ->multiple()
                                    ->searchable()
                                    ->preload()
                                    ->helperText('خالی = برای همه محصولات'),

                                Forms\Components\Select::make('paymentGateways')
                                    ->label('درگاه‌های پرداخت خاص')
                                    ->relationship('paymentGateways', 'name')
                                    ->multiple()
                                    ->searchable()
                                    ->preload()
                                    ->helperText('خالی = برای همه درگاه‌ها'),
                            ]),

                        Tabs\Tab::make('محدودیت‌ها')
                            ->icon('heroicon-o-clock')
                            ->schema([
                                Forms\Components\DateTimePicker::make('start_date')
                                    ->label('تاریخ شروع')
                                    ->jalali()
                                    ->timezone('Asia/Tehran')
                                    ->helperText('خالی = از همین الان'),

                                Forms\Components\DateTimePicker::make('end_date')
                                    ->label('تاریخ پایان')
                                    ->jalali()
                                    ->timezone('Asia/Tehran')
                                    ->after('start_date')
                                    ->helperText('خالی = بدون محدودیت')
                                    ->validationMessages([
                                        'after' => 'تاریخ پایان باید بعد از تاریخ شروع باشد.',
                                    ]),

                                Forms\Components\TextInput::make('max_usage_per_user')
                                    ->label('حداکثر استفاده هر کاربر')
                                    ->numeric()
                                    ->minValue(1)
                                    ->helperText('خالی = بدون محدودیت'),

                                Forms\Components\TextInput::make('max_usage_total')
                                    ->label('حداکثر استفاده کل')
                                    ->numeric()
                                    ->minValue(1)
                                    ->helperText('خالی = بدون محدودیت'),

                                Forms\Components\TextInput::make('current_usage')
                                    ->label('تعداد استفاده شده')
                                    ->numeric()
                                    ->default(0)
                                    ->disabled()
                                    ->dehydrated(false),
                            ]),

                        Tabs\Tab::make('تنظیمات')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                Forms\Components\Toggle::make('is_active')
                                    ->label('فعال')
                                    ->default(true)
                                    ->helperText('تخفیف فعال قابل استفاده است'),

                                Forms\Components\Toggle::make('stackable')
                                    ->label('قابل ترکیب')
                                    ->default(false)
                                    ->helperText('آیا می‌توان با سایر تخفیف‌ها ترکیب شود؟'),

                                Forms\Components\TextInput::make('priority')
                                    ->label('اولویت')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('عدد بزرگتر = اولویت بالاتر')
                                    ->validationMessages([
                                        'numeric' => 'اولویت باید عدد باشد.',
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
                Tables\Columns\TextColumn::make('id')
                    ->label('شناسه')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('نام')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->code),

                Tables\Columns\TextColumn::make('type')
                    ->label('نوع')
                    ->badge()
                    ->formatStateUsing(
                        fn($state) =>
                        $state === 'percentage' ? 'درصدی' : 'مبلغ ثابت'
                    )
                    ->color(
                        fn($state) =>
                        $state === 'percentage' ? 'success' : 'info'
                    ),

                Tables\Columns\TextColumn::make('value')
                    ->label('مقدار')
                    ->formatStateUsing(
                        fn($record) =>
                        $record->type === 'percentage'
                            ? $record->value . '%'
                            : number_format($record->value) . ' تومان'
                    )
                    ->sortable(),

                Tables\Columns\TextColumn::make('usage')
                    ->label('میزان استفاده')
                    ->state(
                        fn($record) =>
                        $record->current_usage .
                            ($record->max_usage_total ? " / {$record->max_usage_total}" : '')
                    )
                    ->badge()
                    ->color('warning'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('فعال')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->label('شروع')
                    ->dateTime('Y/m/d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('end_date')
                    ->label('پایان')
                    ->dateTime('Y/m/d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('priority')
                    ->label('اولویت')
                    ->sortable()
                    ->badge()
                    ->color('gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('نوع')
                    ->options([
                        'percentage' => 'درصدی',
                        'fixed' => 'مبلغ ثابت',
                    ]),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('وضعیت')
                    ->placeholder('همه')
                    ->trueLabel('فعال')
                    ->falseLabel('غیرفعال'),

                Tables\Filters\Filter::make('active_now')
                    ->label('فعال در حال حاضر')
                    ->query(
                        fn($query) =>
                        $query->where('is_active', true)
                            ->where(function ($q) {
                                $q->whereNull('start_date')
                                    ->orWhere('start_date', '<=', now());
                            })
                            ->where(function ($q) {
                                $q->whereNull('end_date')
                                    ->orWhere('end_date', '>=', now());
                            })
                    )
                    ->toggle(),

                Tables\Filters\SelectFilter::make('user_group')
                    ->label('گروه کاربری')
                    ->relationship('userGroup', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),

                Actions\Action::make('toggle_active')
                    ->label(fn($record) => $record->is_active ? 'غیرفعال' : 'فعال')
                    ->icon('heroicon-o-arrow-path')
                    ->action(fn($record) => $record->update(['is_active' => !$record->is_active]))
                    ->requiresConfirmation()
                    ->color(fn($record) => $record->is_active ? 'warning' : 'success'),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('priority', 'desc');
    }

    public static function infolist(Schema $infolist): Schema
    {
        return $infolist
            ->schema([
                Section::make('اطلاعات اصلی')
                    ->schema([
                        Infolists\Components\TextEntry::make('name')
                            ->label('نام'),

                        Infolists\Components\TextEntry::make('code')
                            ->label('کد')
                            ->badge()
                            ->color('info')
                            ->default('-'),

                        Infolists\Components\TextEntry::make('type')
                            ->label('نوع')
                            ->formatStateUsing(
                                fn($state) =>
                                $state === 'percentage' ? 'درصدی' : 'مبلغ ثابت'
                            )
                            ->badge()
                            ->color(
                                fn($state) =>
                                $state === 'percentage' ? 'success' : 'info'
                            ),

                        Infolists\Components\TextEntry::make('value')
                            ->label('مقدار')
                            ->state(
                                fn($record) =>
                                $record->type === 'percentage'
                                    ? $record->value . '%'
                                    : number_format($record->value) . ' تومان'
                            ),

                        Infolists\Components\TextEntry::make('max_discount_amount')
                            ->label('حداکثر تخفیف')
                            ->state(
                                fn($record) =>
                                $record->max_discount_amount
                                    ? number_format($record->max_discount_amount) . ' تومان'
                                    : '-'
                            ),

                        Infolists\Components\TextEntry::make('description')
                            ->label('توضیحات')
                            ->default('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('شرایط')
                    ->schema([
                        Infolists\Components\TextEntry::make('min_cart_amount')
                            ->label('حداقل مبلغ سبد')
                            ->state(
                                fn($record) =>
                                $record->min_cart_amount
                                    ? number_format($record->min_cart_amount) . ' تومان'
                                    : 'بدون محدودیت'
                            ),

                        Infolists\Components\TextEntry::make('min_quantity')
                            ->label('حداقل تعداد')
                            ->state(
                                fn($record) =>
                                $record->min_quantity ?? 'بدون محدودیت'
                            ),

                        Infolists\Components\TextEntry::make('userGroup.name')
                            ->label('گروه کاربری')
                            ->default('همه گروه‌ها')
                            ->badge()
                            ->color('info'),

                        Infolists\Components\TextEntry::make('users_count')
                            ->label('کاربران خاص')
                            ->state(
                                fn($record) =>
                                $record->users()->count() > 0
                                    ? $record->users()->count() . ' کاربر'
                                    : 'همه کاربران'
                            )
                            ->badge(),

                        Infolists\Components\TextEntry::make('categories_count')
                            ->label('دسته‌بندی‌ها')
                            ->state(
                                fn($record) =>
                                $record->categories()->count() > 0
                                    ? $record->categories()->count() . ' دسته'
                                    : 'همه دسته‌ها'
                            )
                            ->badge(),

                        Infolists\Components\TextEntry::make('products_count')
                            ->label('محصولات')
                            ->state(
                                fn($record) =>
                                $record->products()->count() > 0
                                    ? $record->products()->count() . ' محصول'
                                    : 'همه محصولات'
                            )
                            ->badge(),

                        Infolists\Components\TextEntry::make('tags_count')
                            ->label('برچسب‌ها')
                            ->state(
                                fn($record) =>
                                $record->tags()->count() > 0
                                    ? $record->tags()->count() . ' برچسب'
                                    : 'همه برچسب‌ها'
                            )
                            ->badge(),

                        Infolists\Components\TextEntry::make('paymentGateways_count')
                            ->label('درگاه‌های پرداخت')
                            ->state(
                                fn($record) =>
                                $record->paymentGateways()->count() > 0
                                    ? $record->paymentGateways()->count() . ' درگاه'
                                    : 'همه درگاه‌ها'
                            )
                            ->badge(),
                    ])
                    ->columns(2),

                Section::make('محدودیت‌ها')
                    ->schema([
                        Infolists\Components\TextEntry::make('start_date')
                            ->label('شروع')
                            ->dateTime('Y/m/d H:i')
                            ->default('از همین الان'),

                        Infolists\Components\TextEntry::make('end_date')
                            ->label('پایان')
                            ->dateTime('Y/m/d H:i')
                            ->default('بدون محدودیت'),

                        Infolists\Components\TextEntry::make('usage_stats')
                            ->label('آمار استفاده')
                            ->state(
                                fn($record) =>
                                $record->current_usage .
                                    ($record->max_usage_total ? " / {$record->max_usage_total}" : ' / نامحدود') .
                                    ' (کل)'
                            )
                            ->badge()
                            ->color('warning'),

                        Infolists\Components\TextEntry::make('max_usage_per_user')
                            ->label('محدودیت هر کاربر')
                            ->state(
                                fn($record) =>
                                $record->max_usage_per_user ?? 'نامحدود'
                            ),
                    ])
                    ->columns(2),

                Section::make('تنظیمات')
                    ->schema([
                        Infolists\Components\TextEntry::make('is_active')
                            ->label('وضعیت')
                            ->state(fn($record) => $record->is_active ? 'فعال' : 'غیرفعال')
                            ->badge()
                            ->color(fn($record) => $record->is_active ? 'success' : 'danger'),

                        Infolists\Components\TextEntry::make('stackable')
                            ->label('قابل ترکیب')
                            ->state(fn($record) => $record->stackable ? 'بله' : 'خیر')
                            ->badge()
                            ->color(fn($record) => $record->stackable ? 'success' : 'gray'),

                        Infolists\Components\TextEntry::make('priority')
                            ->label('اولویت')
                            ->badge()
                            ->color('gray'),
                    ])
                    ->columns(3),

                Section::make('تاریخچه')
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('ایجاد')
                            ->dateTime('Y/m/d H:i:s'),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('بروزرسانی')
                            ->dateTime('Y/m/d H:i:s'),
                    ])
                    ->columns(2)
                    ->collapsed(),
            ]);
    }


     /**
     * Get the navigation badge (e.g., count of records).
     *
     * @return string|null
     */
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count(); // ✅ Cast to string
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductDiscounts::route('/'),
            'create' => Pages\CreateProductDiscount::route('/create'),
            'edit' => Pages\EditProductDiscount::route('/{record}/edit'),
        ];
    }
}
