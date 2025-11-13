<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ExportBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationLabel = 'کاربران';

    protected static ?string $modelLabel = 'کاربر';

    protected static ?string $pluralModelLabel = 'کاربران';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-users';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت کاربران';
    }

    /**
     * ========================================
     * FORM SCHEMA
     * ========================================
     */
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Grid::make(12)
                    ->columnSpan('full')
                    ->schema([
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 8])
                            ->schema([
                                Section::make('اطلاعات هویتی')
                                    ->description('نام کاربری، ایمیل، شماره تماس و رمز عبور')
                                    ->schema([

                                        FileUpload::make('avatar')
                                            ->label('تصویر پروفایل')
                                            ->directory('user_attachments/avatars')
                                            ->image()
                                            ->columnSpanFull()
                                            ->maxSize(1024)
                                            ->avatar()
                                            ->helperText('حداکثر حجم: 1 مگابایت')
                                            ->validationMessages([
                                                'max' => 'حجم فایل نباید بیشتر از 1 مگابایت باشد.',
                                                'image' => 'فایل باید تصویر باشد.',
                                            ]),

                                        TextInput::make('first_name')
                                            ->label('نام')
                                            ->maxLength(100)
                                            ->validationMessages([
                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                            ]),

                                        TextInput::make('last_name')
                                            ->label('نام خانوادگی')
                                            ->maxLength(100)
                                            ->validationMessages([
                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                            ]),

                                        TextInput::make('username')
                                            ->label('نام کاربری')
                                            ->maxLength(100)
                                            ->unique(ignoreRecord: true)
                                            ->validationMessages([
                                                'unique' => ':attribute قبلاً ثبت شده است.',
                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                            ]),

                                        TextInput::make('email')
                                            ->label('ایمیل')
                                            ->email()
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                                'email' => 'فرمت :attribute صحیح نیست.',
                                                'unique' => ':attribute قبلاً ثبت شده است.',
                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                            ]),

                                        TextInput::make('phone')
                                            ->label('شماره تلفن')
                                            ->tel()
                                            ->required()
                                            ->maxLength(20)
                                            ->unique(ignoreRecord: true)
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                                'unique' => ':attribute قبلاً ثبت شده است.',
                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                            ]),

                                        TextInput::make('national_code')
                                            ->label('کد ملی')
                                            ->maxLength(10)
                                            ->unique(ignoreRecord: true)
                                            ->helperText('برای تایید شاهکار و اعتبارسنجی')
                                            ->validationMessages([
                                                'unique' => ':attribute قبلاً ثبت شده است.',
                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                            ]),

                                        TextInput::make('password')
                                            ->label('رمز عبور')
                                            ->password()
                                            ->dehydrateStateUsing(fn(string $state): string => Hash::make($state))
                                            ->dehydrated(fn(?string $state): bool => filled($state))
                                            ->required(fn(string $operation): bool => $operation === 'create')
                                            ->rule(Password::default())
                                            ->maxLength(255)
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                            ]),

                                    ])
                                    ->columns(2),

                                Section::make('وضعیت و دسترسی')
                                    ->description('نوع کاربر، وضعیت و محدودیت‌های خرید')
                                    ->schema([
                                        Select::make('user_type')
                                            ->label('نوع کاربر')
                                            ->options([
                                                'customer' => 'مشتری عادی',
                                                'vendor' => 'فروشنده',
                                                'legal_customer' => 'مشتری حقوقی',
                                                'admin' => 'مدیر سیستم',
                                                'support' => 'پشتیبان',
                                            ])
                                            ->required()
                                            ->default('customer')
                                            ->native(false)
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                            ]),

                                        Select::make('status')
                                            ->label('وضعیت')
                                            ->options([
                                                'active' => 'فعال',
                                                'banned' => 'مسدود شده',
                                                'pending' => 'در انتظار تایید',
                                                'suspended' => 'معلق',
                                            ])
                                            ->required()
                                            ->default('active')
                                            ->native(false)
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                            ]),

                                        TextInput::make('purchase_limit')
                                            ->label('محدودیت خرید')
                                            ->numeric()
                                            ->minValue(0)
                                            ->suffix('ریال')
                                            ->helperText('حداکثر مبلغی که کاربر می‌تواند خرید کند.'),

                                        Toggle::make('is_legal_user')
                                            ->label('کاربر حقوقی')
                                            ->helperText('آیا این کاربر به عنوان شخص حقوقی ثبت شده است؟')
                                            ->inline(false),
                                    ])
                                    ->columns(2),
                            ]),

                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('تایید هویت و زمان‌ها')
                                    ->schema([
                                        DatePicker::make('email_verified_at')
                                            ->label('تاریخ تایید ایمیل')
                                            ->jalali()
                                            ->native(false)
                                            ->helperText('اگر خالی باشد، ایمیل تایید نشده است.'),

                                        DatePicker::make('phone_verified_at')
                                            ->label('تاریخ تایید شماره تلفن')
                                            ->jalali()
                                            ->native(false)
                                            ->helperText('اگر خالی باشد، شماره تلفن تایید نشده است.'),

                                        Toggle::make('shahkar_verified')
                                            ->label('تایید شاهکار')
                                            ->helperText('وضعیت تایید هویت از طریق سامانه شاهکار')
                                            ->inline(false),

                                        DatePicker::make('shahkar_verification_date')
                                            ->label('تاریخ تایید شاهکار')
                                            ->jalali()
                                            ->native(false)
                                            ->helperText('تاریخی که تایید شاهکار انجام شده است.'),

                                        Select::make('legal_verification_status')
                                            ->label('وضعیت تایید حقوقی')
                                            ->options([
                                                'pending' => 'در انتظار',
                                                'approved' => 'تایید شده',
                                                'rejected' => 'رد شده',
                                            ])
                                            ->required()
                                            ->default('pending')
                                            ->native(false)
                                            ->helperText('وضعیت درخواست تبدیل به کاربر حقوقی.'),
                                    ])
                                    ->columns(1),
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

                ImageColumn::make('avatar')
                    ->label('تصویر')
                    ->circular()
                    ->defaultImageUrl(url('/images/default_avatar.png'))
                    ->toggleable(),

                TextColumn::make('full_name')
                    ->label('نام و نام خانوادگی')
                    ->searchable(['first_name', 'last_name'])
                    ->sortable()
                    ->weight('bold')
                    ->description(fn($record) => $record->username)
                    ->toggleable(),

                TextColumn::make('email')
                    ->label('ایمیل')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->toggleable(),

                TextColumn::make('phone')
                    ->label('شماره تلفن')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->toggleable(),

                TextColumn::make('groups.name')
                    ->label('گروه‌ها')
                    ->badge()
                    ->color('info')
                    ->separator(',')
                    ->limitList(2)
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('user_type')
                    ->label('نوع کاربر')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'customer' => 'مشتری عادی',
                        'vendor' => 'فروشنده',
                        'legal_customer' => 'حقوقی',
                        'admin' => 'مدیر',
                        'support' => 'پشتیبان',
                        default => $state,
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'admin' => 'danger',
                        'vendor' => 'warning',
                        'legal_customer' => 'info',
                        default => 'success',
                    })
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'active' => 'فعال',
                        'banned' => 'مسدود',
                        'pending' => 'در انتظار',
                        'suspended' => 'معلق',
                        default => $state,
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'success',
                        'banned' => 'danger',
                        'pending' => 'gray',
                        'suspended' => 'warning',
                        default => 'gray',
                    })
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('email_verified_at')
                    ->label('ایمیل')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('phone_verified_at')
                    ->label('تلفن')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('last_login_at')
                    ->label('آخرین ورود')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable()
                    ->placeholder('تاکنون وارد نشده')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'active' => 'فعال',
                        'banned' => 'مسدود شده',
                        'pending' => 'در انتظار تایید',
                        'suspended' => 'معلق',
                    ])
                    ->native(false),

                SelectFilter::make('user_type')
                    ->label('نوع کاربر')
                    ->options([
                        'customer' => 'مشتری عادی',
                        'vendor' => 'فروشنده',
                        'legal_customer' => 'مشتری حقوقی',
                        'admin' => 'مدیر سیستم',
                        'support' => 'پشتیبان',
                    ])
                    ->native(false),

                // ✅ فیلتر جدید: جستجو بر اساس گروه کاربری
                SelectFilter::make('groups')
                    ->label('گروه کاربری')
                    ->relationship('groups', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->native(false),

                TernaryFilter::make('email_verified_at')
                    ->label('تایید ایمیل')
                    ->placeholder('همه')
                    ->trueLabel('تایید شده')
                    ->falseLabel('تایید نشده')
                    ->queries(
                        true: fn(Builder $query) => $query->whereNotNull('email_verified_at'),
                        false: fn(Builder $query) => $query->whereNull('email_verified_at'),
                    ),

                TernaryFilter::make('phone_verified_at')
                    ->label('تایید تلفن')
                    ->placeholder('همه')
                    ->trueLabel('تایید شده')
                    ->falseLabel('تایید نشده')
                    ->queries(
                        true: fn(Builder $query) => $query->whereNotNull('phone_verified_at'),
                        false: fn(Builder $query) => $query->whereNull('phone_verified_at'),
                    ),

                TernaryFilter::make('shahkar_verified')
                    ->label('تایید شاهکار')
                    ->placeholder('همه')
                    ->trueLabel('تایید شده')
                    ->falseLabel('تایید نشده'),

                Filter::make('created_at')
                    ->label('تاریخ ثبت')
                    ->schema([
                        DatePicker::make('created_from')
                            ->label('از تاریخ')
                            ->jalali()
                            ->native(false),
                        DatePicker::make('created_until')
                            ->label('تا تاریخ')
                            ->jalali()
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder =>
                                $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder =>
                                $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->recordActions([
                ViewAction::make()->label('مشاهده')->color('info'),
                EditAction::make()->label('ویرایش')->color('warning'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('حذف انتخاب شده‌ها'),

                    // ✅ دکمه Export به CSV برای رکوردهای انتخاب شده
                    ExportBulkAction::make()
                        ->label('خروجی CSV انتخاب شده‌ها')
                        ->color('success')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->exporter(\App\Filament\Exports\UserExporter::class),
                ]),
            ])
            ->headerActions([
                // ✅ دکمه Export تمام رکوردها
                ExportAction::make()
                    ->label('خروجی Excel همه کاربران')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->exporter(\App\Filament\Exports\UserExporter::class),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped();
    }

    /**
     * ========================================
     * INFOLIST (VIEW PAGE)
     * ========================================
     */
    public static function infolist(Schema $infolist): Schema
    {
        return $infolist
            ->schema([
                Section::make([
                    Section::make('اطلاعات هویتی و تماس')
                        ->schema([
                            ImageEntry::make('avatar')
                                ->label('تصویر پروفایل')
                                ->circular()
                                ->height(100)
                                ->defaultImageUrl(url('/images/default_avatar.png')),

                            TextEntry::make('username')
                                ->label('نام کاربری')
                                ->placeholder('تعریف نشده'),

                            TextEntry::make('email')
                                ->label('ایمیل')
                                ->copyable()
                                ->badge()
                                ->color('info'),

                            TextEntry::make('phone')
                                ->label('شماره تلفن')
                                ->copyable()
                                ->badge()
                                ->color('info'),

                            TextEntry::make('national_code')
                                ->label('کد ملی')
                                ->placeholder('تعریف نشده'),

                            TextEntry::make('last_login_at')
                                ->label('آخرین ورود')
                                ->jalaliDateTime('Y/m/d H:i')
                                ->placeholder('تاکنون وارد نشده'),
                        ])
                        ->columns(3)
                        ->grow(),

                    Section::make([
                        Section::make('وضعیت و دسترسی')
                            ->schema([
                                TextEntry::make('user_type')
                                    ->label('نوع کاربر')
                                    ->badge()
                                    ->formatStateUsing(fn(string $state): string => match ($state) {
                                        'customer' => 'مشتری',
                                        'vendor' => 'فروشنده',
                                        'legal_customer' => 'حقوقی',
                                        'admin' => 'مدیر',
                                        'support' => 'پشتیبان',
                                        default => $state,
                                    }),

                                TextEntry::make('status')
                                    ->label('وضعیت')
                                    ->badge()
                                    ->color(fn(string $state): string => match ($state) {
                                        'active' => 'success',
                                        'banned' => 'danger',
                                        'pending' => 'gray',
                                        'suspended' => 'warning',
                                        default => 'gray',
                                    }),

                                IconEntry::make('is_legal_user')
                                    ->label('کاربر حقوقی')
                                    ->boolean(),

                                TextEntry::make('purchase_limit')
                                    ->label('محدودیت خرید')
                                    ->money('IRR')
                                    ->placeholder('نامحدود'),
                            ]),

                        Section::make('تایید هویت')
                            ->schema([
                                IconEntry::make('email_verified_at')
                                    ->label('تایید ایمیل')
                                    ->boolean()
                                    ->placeholder('تایید نشده'),

                                IconEntry::make('phone_verified_at')
                                    ->label('تایید تلفن')
                                    ->boolean()
                                    ->placeholder('تایید نشده'),

                                IconEntry::make('shahkar_verified')
                                    ->label('تایید شاهکار')
                                    ->boolean(),

                                TextEntry::make('shahkar_verification_date')
                                    ->label('تاریخ تایید شاهکار')
                                    ->jalaliDateTime('Y/m/d')
                                    ->placeholder('تایید نشده'),

                                TextEntry::make('legal_verification_status')
                                    ->label('وضعیت تایید حقوقی')
                                    ->badge()
                                    ->color(fn(string $state): string => match ($state) {
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        default => 'gray',
                                    }),
                            ]),
                    ])
                        ->columnSpan(1),
                ])
                    ->columnSpanFull(),

                Section::make('اطلاعات تکمیلی (پروفایل)')
                    ->schema([
                        TextEntry::make('first_name')
                            ->label('نام'),
                        TextEntry::make('last_name')
                            ->label('نام خانوادگی'),
                        TextEntry::make('profile.date_of_birth')
                            ->label('تاریخ تولد')
                            ->jalaliDate('Y/m/d'),
                        TextEntry::make('profile.gender')
                            ->label('جنسیت')
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'male' => 'مرد',
                                'female' => 'زن',
                                default => 'سایر',
                            }),
                        TextEntry::make('profile.company_name')
                            ->label('نام شرکت')
                            ->visible(fn($record) => $record->is_legal_user),
                        TextEntry::make('profile.company_registration_number')
                            ->label('شماره ثبت')
                            ->visible(fn($record) => $record->is_legal_user),
                        TextEntry::make('profile.economic_code')
                            ->label('کد اقتصادی')
                            ->visible(fn($record) => $record->is_legal_user),
                        TextEntry::make('profile.bio')
                            ->label('بیوگرافی')
                            ->columnSpanFull(),
                    ])
                    ->columns(4)
                    ->collapsible(),
            ]);
    }

    /**
     * ========================================
     * RELATIONS
     * ========================================
     */
    public static function getRelations(): array
    {
        return [
            RelationManagers\AddressesRelationManager::class,
            RelationManagers\GroupsRelationManager::class,
        ];
    }

    /**
     * ========================================
     * PAGES
     * ========================================
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'view' => Pages\ViewUser::route('/{record}'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    /**
     * ========================================
     * GLOBAL SEARCH
     * ========================================
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['email', 'phone', 'username', 'national_code', 'first_name', 'last_name'];
    }
}
