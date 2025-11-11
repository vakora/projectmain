<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\ProductCategoryResource\Pages;
use App\Filament\Resources\ProductCategoryResource\RelationManagers;
use App\Models\ProductCategory;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TagsInput;
use Filament\Schemas\Components\Group;

class ProductCategoryResource extends Resource
{
    protected static ?string $model = ProductCategory::class;

    protected static ?string $navigationLabel = 'دسته‌بندی محصولات';

    protected static ?string $modelLabel = 'دسته‌بندی';

    protected static ?string $pluralModelLabel = 'دسته‌بندی‌های محصولات';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $defaultTableRecordsPerPage = 25;

    /**
     * Get the icon that should be displayed in the navigation menu.
     *
     * @return string|null The navigation icon identifier
     */
    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-rectangle-stack';
    }

    /**
     * Get the navigation group that the resource belongs to.
     *
     * @return string|null The navigation group name
     */
    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت محصولات';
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

    /**
     * Get the color of the navigation badge.
     *
     * @return string|array|null The badge color
     */
    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }

    /**
     * ========================================
     * FORM SCHEMA
     * ========================================
     */
    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Grid::make(12)
                    ->columnSpanFull()
                    ->schema([
                        // ========== LEFT COLUMN (8/12) ==========
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 8])
                            ->schema([
                                Tabs::make('CategoryTabs')
                                    ->tabs([
                                        // ===== TAB 1: اطلاعات اصلی =====
                                        Tabs\Tab::make('اطلاعات اصلی')
                                            ->icon('heroicon-o-information-circle')
                                            ->schema([
                                                Section::make('اطلاعات دسته‌بندی')
                                                    ->description('نام، نامک و توضیحات دسته‌بندی')
                                                    ->schema([
                                                        TextInput::make('name')
                                                            ->label('نام دسته‌بندی')
                                                            ->required()
                                                            ->maxLength(255)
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
                                                            ->required()
                                                            ->unique(ignoreRecord: true)
                                                            ->maxLength(255)
                                                            ->helperText('فقط حروف انگلیسی، اعداد و خط تیره')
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
                                                            ->validationMessages([
                                                                'required' => 'فیلد :attribute الزامی است.',
                                                                'unique' => ':attribute قبلاً ثبت شده است.',
                                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                                            ]),

                                                        Textarea::make('description')
                                                            ->label('توضیحات')
                                                            ->rows(3)
                                                            ->columnSpanFull(),
                                                    ])
                                                    ->columns(2),

                                                Section::make('ویژگی‌های دسته‌بندی')
                                                    ->schema([
                                                        Select::make('parent_id')
                                                            ->label('دسته‌بندی والد')
                                                            ->relationship('parent', 'name')
                                                            ->searchable()
                                                            ->preload()
                                                            ->native(false)
                                                            ->placeholder('دسته‌بندی والد را انتخاب کنید')
                                                            ->helperText('برای دسته‌بندی اصلی این فیلد را خالی بگذارید'),

                                                        TextInput::make('order')
                                                            ->label('ترتیب نمایش')
                                                            ->numeric()
                                                            ->minValue(0)
                                                            ->default(0)
                                                            ->helperText('عدد کوچک‌تر در بالا نمایش داده می‌شود'),

                                                        Toggle::make('is_active')
                                                            ->label('فعال')
                                                            ->default(true)
                                                            ->helperText('آیا این دسته‌بندی قابل مشاهده در سایت باشد?'),
                                                    ])
                                                    ->columns(2),
                                            ]),

                                        // ===== TAB 2: سئو =====
                                        Tabs\Tab::make('سئو')
                                            ->icon('heroicon-o-globe-alt')
                                            ->schema([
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
                                    ])
                                    ->columnSpanFull(),
                            ]),

                        // ========== RIGHT COLUMN (4/12) ==========
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('تصویر و آیکون')
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('image')
                                            ->label('تصویر شاخص')
                                            ->collection('attachments')
                                            ->helperText('حداکثر حجم: 2 مگابایت')
                                            ->validationMessages([
                                                'max' => 'حجم فایل نباید بیشتر از 2 مگابایت باشد.',
                                                'image' => 'فایل باید تصویر باشد.',
                                            ]),

                                        TextInput::make('icon')
                                            ->label('آیکون')
                                            ->maxLength(255)
                                            ->helperText('نام کلاس آیکون، مثلاً: heroicon-o-cube'),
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

                TextColumn::make('name')
                    ->label('نام دسته‌بندی')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->description(fn(ProductCategory $record): string => $record->slug ?? ''),

                TextColumn::make('parent.name')
                    ->label('دسته‌بندی والد')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->placeholder('دسته‌بندی اصلی')
                    ->wrap(),

                TextColumn::make('order')
                    ->label('ترتیب')
                    ->sortable()
                    ->numeric()
                    ->alignCenter(),

                IconColumn::make('is_active')
                    ->label('وضعیت')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->trueIcon('heroicon-c-check-circle')
                    ->falseIcon('heroicon-c-x-circle')
                    ->alignCenter(),

                TextColumn::make('products_count')
                    ->label('تعداد محصولات')
                    ->counts('products')
                    ->badge()
                    ->color('success')
                    ->alignCenter()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('تاریخ ویرایش')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('deleted_at')
                    ->label('تاریخ حذف')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),
            ])
            ->filters([
                TrashedFilter::make()
                    ->label('دسته‌بندی‌های حذف شده')
                    ->native(false)
                    ->placeholder('همه دسته‌بندی‌ها')
                    ->trueLabel('فقط حذف شده‌ها')
                    ->falseLabel('بدون حذف شده‌ها')
                    ->queries(
                        true: fn(Builder $query) => $query->onlyTrashed(),
                        false: fn(Builder $query) => $query->withoutTrashed(),
                        blank: fn(Builder $query) => $query->withTrashed(),
                    ),

                SelectFilter::make('is_active')
                    ->label('وضعیت')
                    ->options([
                        '1' => 'فعال',
                        '0' => 'غیرفعال',
                    ])
                    ->native(false),

                SelectFilter::make('parent_id')
                    ->label('دسته‌بندی والد')
                    ->relationship('parent', 'name')
                    ->searchable()
                    ->preload()
                    ->native(false),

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
                ActionGroup::make([
                    ViewAction::make()
                        ->label('مشاهده')
                        ->color('info'),
                    EditAction::make()
                        ->label('ویرایش')
                        ->color('warning'),
                    DeleteAction::make()
                        ->label('حذف')
                        ->color('danger'),
                    RestoreAction::make()
                        ->label('بازگردانی')
                        ->color('success'),
                    ForceDeleteAction::make()
                        ->label('حذف دائمی')
                        ->color('danger')
                        ->requiresConfirmation(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('حذف انتخاب شده‌ها'),
                    RestoreBulkAction::make()
                        ->label('بازگردانی انتخاب شده‌ها'),
                    ForceDeleteBulkAction::make()
                        ->label('حذف دائمی انتخاب شده‌ها')
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('order', 'asc')
            ->striped()
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->persistColumnSearchesInSession();
    }


    /**
     * ========================================
     * INFOLIST SCHEMA (View Page)
     * ========================================
     */
    public static function infolist(Schema $infolist): Schema
    {
        return $infolist
            ->schema([
                Grid::make([
                    // ========== LEFT SIDE - Main Information ==========
                    Section::make('اطلاعات اصلی')
                        ->schema([
                            TextEntry::make('name')
                                ->label('نام دسته‌بندی')
                                ->weight('bold'),

                            TextEntry::make('slug')
                                ->label('نامک')
                                ->badge()
                                ->color('gray')
                                ->copyable()
                                ->copyMessage('کپی شد!')
                                ->copyMessageDuration(1500),

                            TextEntry::make('description')
                                ->label('توضیحات')
                                ->html()
                                ->columnSpanFull(),

                            ImageEntry::make('image')
                                ->label('تصویر دسته‌بندی')
                                ->height(200)
                                ->defaultImageUrl(url('/images/placeholder.png')),
                        ])
                        ->columns(2)
                        ->grow(),

                    // ========== RIGHT SIDE - Meta Information ==========
                    Section::make([
                        Section::make('اطلاعات تکمیلی')
                            ->schema([
                                TextEntry::make('parent.name')
                                    ->label('دسته‌بندی والد')
                                    ->placeholder('دسته‌بندی اصلی')
                                    ->badge()
                                    ->color('info'),

                                TextEntry::make('order')
                                    ->label('ترتیب نمایش'),

                                IconEntry::make('is_active')
                                    ->label('وضعیت')
                                    ->boolean()
                                    ->trueIcon('heroicon-c-check-circle')
                                    ->falseIcon('heroicon-c-x-circle')
                                    ->trueColor('success')
                                    ->falseColor('danger'),

                                TextEntry::make('icon')
                                    ->label('آیکون'),

                                TextEntry::make('created_at')
                                    ->label('تاریخ ایجاد')
                                    ->dateTime('Y/m/d H:i'),

                                TextEntry::make('updated_at')
                                    ->label('تاریخ ویرایش')
                                    ->dateTime('Y/m/d H:i'),
                            ]),
                    ])
                        ->columnSpan(1),
                ])
                    ->columnSpanFull(),
            ]);
    }

    /**
     * ========================================
     * RELATION MANAGERS
     * ========================================
     */
    /**
     * Get the list of relations to manage for this resource.
     *
     * @return array The relation managers
     */
    public static function getRelations(): array
    {
        return [
            RelationManagers\ProductsRelationManager::class,
        ];
    }

    /**
     * ========================================
     * RESOURCE PAGES
     * ========================================
     */
    /**
     * Get the list of pages available for this resource.
     *
     * @return array The resource pages
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductCategories::route('/'),
            'create' => Pages\CreateProductCategory::route('/create'),
            'view' => Pages\ViewProductCategory::route('/{record}'),
            'edit' => Pages\EditProductCategory::route('/{record}/edit'),
        ];
    }

    /**
     * ========================================
     * ELOQUENT QUERY MODIFIERS
     * ========================================
     */
    /**
     * Modify the Eloquent query used to retrieve models when performing actions.
     *
     * @return Builder The modified Eloquent query
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    /**
     * ========================================
     * GLOBAL SEARCH CONFIGURATION
     * ========================================
     */
    /**
     * Get the attributes that should be searched when performing global searches.
     *
     * @return array The searchable attributes
     */
    public static function getGloballySearchableAttributes(): array
    {
        return [
            'name',
            'slug',
            'description',
        ];
    }

    /**
     * Get additional details to be displayed in the global search results.
     *
     * @param mixed $record The model record
     * @return array The additional details
     */
    public static function getGlobalSearchResultDetails($record): array
    {
        return [
            'وضعیت' => $record->is_active ? 'فعال' : 'غیرفعال',
            'دسته‌بندی والد' => $record->parent?->name ?: 'دسته‌بندی اصلی',
        ];
    }

    /**
     * Get the URL for the global search result.
     *
     * @param mixed $record The model record
     * @return string The URL to the record
     */
    public static function getGlobalSearchResultUrl($record): string
    {
        return static::getUrl('view', ['record' => $record]);
    }

    /**
     * ========================================
     * AUTHORIZATION
     * ========================================
     */
    /**
     * Determine whether the user can view any records.
     *
     * @return bool Whether the user can view any records
     */
    public static function canViewAny(): bool
    {
        return true;
    }
}
