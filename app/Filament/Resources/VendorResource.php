<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\VendorResource\Pages;
use App\Filament\Resources\VendorResource\RelationManagers;
use App\Models\User;
use App\Models\Vendor;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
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
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;

/**
 * ========================================
 * FILAMENT V4 RESOURCE: Vendor
 * ========================================
 *
 * Vendor resource with proper form, table, and infolist schemas
 *
 * @author Your Name
 * @date 2025-01-12
 */
class VendorResource extends Resource
{
    protected static ?string $model = Vendor::class;

    protected static ?string $navigationLabel = 'فروشندگان';

    protected static ?string $modelLabel = 'فروشنده';

    protected static ?string $pluralModelLabel = 'فروشندگان';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'shop_name';

    protected static ?int $defaultTableRecordsPerPage = 25;

    /**
     * Get the icon that should be displayed in the navigation menu.
     *
     * @return string|null The navigation icon identifier
     */
    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-shopping-bag';
    }

    /**
     * Get the navigation group that the resource belongs to.
     *
     * @return string|null The navigation group name
     */
    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت فروشندگان';
    }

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
                    ->columnSpan('full')
                    ->schema([
                        // ============================================
                        // LEFT COLUMN: Main Content & SEO (8/12)
                        // ============================================
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 8])
                            ->schema([
                                Section::make('اطلاعات کاربر')
                                    ->description('اطلاعات مربوط به کاربر فروشنده')
                                    ->schema([
                                        Select::make('user_id')
                                            ->label('کاربر')
                                            ->relationship('user', 'email')
                                            ->searchable()
                                            ->preload()

                                            ->live()
                                            ->afterStateUpdated(function ($state, callable $set) {
                                                // ✅ Auto-create folder when user is selected
                                                Log::info('User selected', ['user_id' => $state]);
                                            })
                                            ->required()
                                            ->helperText('کاربری که این فروشگاه متعلق به آن است')
                                            ->validationMessages([
                                                'required' => 'انتخاب کاربر الزامی است.',
                                            ]),

                                        TextInput::make('shop_name')
                                            ->label('نام فروشگاه')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (string $state, Set $set) {
                                                if (!empty($state)) {
                                                    $set('shop_slug', \makePersianSlug($state));
                                                }
                                            })
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                            ]),

                                        TextInput::make('shop_slug')
                                            ->label('نامک فروشگاه')
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->maxLength(255)
                                            ->prefix('تولید خودکار نامک')
                                            ->suffixAction(
                                                Action::make('generateSlug')
                                                    ->icon('heroicon-m-arrow-path')
                                                    ->tooltip('تولید نامک از عنوان')
                                                    ->action(function (Get $get, Set $set) {
                                                        $name = $get('shop_name');
                                                        if (!empty($name)) {
                                                            $set('shop_slug', \makePersianSlug($name));
                                                        }
                                                    })
                                            )
                                            ->helperText('برای استفاده در URL فروشگاه')
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                                'unique' => ':attribute قبلاً ثبت شده است.',
                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                                'regex' => 'فرمت :attribute صحیح نیست. فقط حروف انگلیسی کوچک، اعداد و خط تیره مجاز است.',
                                            ]),
                                    ])
                                    ->columns(1)
                                    ->collapsible(),

                                Section::make('اطلاعات تجاری')
                                    ->description('اطلاعات تجاری و قانونی فروشنده')
                                    ->schema([
                                        TextInput::make('legal_name')
                                            ->label('نام قانونی')
                                            ->maxLength(255)
                                            ->helperText('نام رسمی شرکت یا شخص حقیقی'),

                                        TextInput::make('registration_number')
                                            ->label('شماره ثبت')
                                            ->maxLength(50)
                                            ->helperText('شماره ثبت شرکت یا کسب و کار'),

                                        TextInput::make('economic_code')
                                            ->label('کد اقتصادی')
                                            ->maxLength(50)
                                            ->helperText('کد اقتصادی فروشنده'),

                                        TextInput::make('national_id')
                                            ->label('شناسه ملی')
                                            ->maxLength(10)
                                            ->helperText('شناسه ملی فروشنده'),
                                    ])
                                    ->columns(2)
                                    ->collapsible(),

                                Section::make('توضیحات فروشگاه')
                                    ->schema([
                                        Textarea::make('shop_description')
                                            ->label('توضیحات فروشگاه')
                                            ->rows(4)
                                            ->columnSpanFull(),

                                        RichEditor::make('shop_description_extended')
                                            ->toolbarButtons([
                                                'bold',
                                                'italic',
                                                'underline',
                                                'strike',
                                                'link',
                                                'bulletList',
                                                'orderedList',
                                                'redo',
                                                'undo',
                                                'codeBlock',
                                                'blockquote',
                                                'gridDelete',
                                            ])

                                            ->extraInputAttributes(['style' => 'min-height: 400px;'])
                                            ->label('توضیحات کامل فروشگاه')
                                            ->columnSpanFull(),
                                    ])
                                    ->collapsible(),
                            ]),

                        // ========== RIGHT COLUMN (4/12) - Sidebar ==========
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('تنظیمات عمومی')
                                    ->schema([

                                        SpatieMediaLibraryFileUpload::make('shop_logo')
                                            ->label('لوگوی فروشگاه')
                                            ->helperText('حداکثر حجم: 2 مگابایت - فرمت: JPG, PNG')

                                            ->validationMessages([
                                                'required' => 'انتخاب لوگوی فروشگاه الزامی است.',
                                            ])
                                            ->columnSpanFull(),

                                        SpatieMediaLibraryFileUpload::make('shop_banner')
                                            ->label('بنر فروشگاه')
                                            ->helperText('حداکثر حجم: 2 مگابایت - فرمت: JPG, PNG')

                                            ->columnSpanFull(),


                                    ])
                                    ->collapsible(),

                                Section::make('وضعیت و تنظیمات')
                                    ->schema([
                                        Select::make('status')
                                            ->label('وضعیت')
                                            ->options([
                                                'pending' => 'در انتظار تایید',
                                                'approved' => 'تایید شده',
                                                'rejected' => 'رد شده',
                                                'suspended' => 'معلق',
                                                'blocked' => 'مسدود',
                                            ])
                                            ->required()
                                            ->default('pending')
                                            ->helperText('وضعیت فعلی فروشگاه')
                                            ->native(false)
                                            ->validationMessages([
                                                'required' => 'انتخاب وضعیت الزامی است.',
                                            ]),

                                        Toggle::make('shahkar_verified')
                                            ->label('تایید شاهکار')
                                            ->default(false)
                                            ->helperText('آیا فروشنده توسط شاهکار تایید شده است؟'),

                                        Toggle::make('is_featured')
                                            ->label('فروشنده ویژه')
                                            ->default(false)
                                            ->helperText('آیا فروشنده در لیست ویژه نمایش داده شود؟'),
                                    ])
                                    ->collapsible(),

                                Section::make('اطلاعات مالی')
                                    ->schema([
                                        TextInput::make('commission_rate')
                                            ->label('نرخ کارمزد (%)')
                                            ->numeric()
                                            ->minValue(0)
                                            ->maxValue(100)
                                            ->default(0.00)
                                            ->suffix('%')
                                            ->helperText('درصد کارمزد از فروش برای پلتفرم'),
                                    ])
                                    ->collapsible(),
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

                TextColumn::make('shop_name')
                    ->label('نام فروشگاه')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                TextColumn::make('user.email')
                    ->label('ایمیل کاربر')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('shop_slug')
                    ->label('نامک فروشگاه')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                BadgeColumn::make('status')
                    ->label('وضعیت')
                    ->color(fn(string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        'suspended' => 'info',
                        'blocked' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'approved' => 'تایید شده',
                        'pending' => 'در انتظار تایید',
                        'rejected' => 'رد شده',
                        'suspended' => 'معلق',
                        'blocked' => 'مسدود',
                        default => $state,
                    }),

                IconColumn::make('shahkar_verified')
                    ->label('تایید شاهکار')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('gray'),

                IconColumn::make('is_featured')
                    ->label('فروشنده ویژه')
                    ->boolean()
                    ->trueColor('warning')
                    ->falseColor('gray'),



                TextColumn::make('total_sales')
                    ->label('مجموع فروش')
                    ->money('IRR')
                    ->sortable(),

                TextColumn::make('total_orders')
                    ->label('تعداد سفارشات')
                    ->numeric()
                    ->sortable(),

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
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'pending' => 'در انتظار تایید',
                        'approved' => 'تایید شده',
                        'rejected' => 'رد شده',
                        'suspended' => 'معلق',
                        'blocked' => 'مسدود',
                    ])
                    ->native(false),

                SelectFilter::make('shahkar_verified')
                    ->label('تایید شاهکار')
                    ->options([
                        '1' => 'تایید شده',
                        '0' => 'تایید نشده',
                    ])
                    ->native(false),

                TernaryFilter::make('is_featured')
                    ->label('فروشنده ویژه')
                    ->placeholder('همه')
                    ->trueLabel('فقط ویژه')
                    ->falseLabel('غیر ویژه'),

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
                ViewAction::make()
                    ->label('مشاهده')
                    ->color('info'),

                EditAction::make()
                    ->label('ویرایش')
                    ->color('warning'),

                // ✅ Restore Action (only for trashed records)
                RestoreAction::make()
                    ->label('بازیابی')
                    ->color('success')
                    ->successNotificationTitle('فروشنده با موفقیت بازیابی شد'),

                DeleteAction::make()
                    ->label('حذف')
                    ->color('danger')
                    ->successNotificationTitle('فروشنده به سطل زباله منتقل شد'),

                // ✅ Force Delete Action (permanent delete)
                ForceDeleteAction::make()
                    ->label('حذف دائمی')
                    ->color('danger')
                    ->icon('heroicon-o-trash')
                    ->requiresConfirmation()
                    ->modalHeading('حذف دائمی فروشنده')
                    ->modalDescription('
                        ⚠️ **هشدار:** این عملیات غیرقابل بازگشت است!

                        با حذف دائمی این فروشنده:
                        - تمام اطلاعات فروشنده به طور کامل حذف می‌شود
                        - فایل‌های آپلود شده حذف نمی‌شوند (نیاز به حذف دستی)
                        - این عملیات قابل بازگشت نیست

                        آیا مطمئن هستید؟
                    ')
                    ->modalSubmitActionLabel('بله، حذف دائمی شود')
                    ->successNotificationTitle('فروشنده به طور کامل حذف شد')
                    ,
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('حذف انتخاب شده‌ها')
                        ->successNotificationTitle('فروشندگان انتخاب شده به سطل زباله منتقل شدند'),

                    // ✅ Restore Bulk Action
                    RestoreBulkAction::make()
                        ->label('بازیابی انتخاب شده‌ها')
                        ->color('success')
                        ->successNotificationTitle('فروشندگان انتخاب شده بازیابی شدند'),

                    // ✅ Force Delete Bulk Action
                    ForceDeleteBulkAction::make()
                        ->label('حذف دائمی انتخاب شده‌ها')
                        ->color('danger')
                        ->icon('heroicon-o-trash')
                        ->requiresConfirmation()
                        ->modalHeading('حذف دائمی چندین فروشنده')
                        ->modalDescription('
                            ⚠️ **هشدار شدید:** این عملیات غیرقابل بازگشت است!

                            شما در حال حذف دائمی چندین فروشنده هستید.
                            تمام اطلاعات آنها برای همیشه از دست خواهد رفت.

                            آیا کاملاً مطمئن هستید؟
                        ')
                        ->modalSubmitActionLabel('بله، همه را حذف دائمی کن')
                        ->successNotificationTitle('فروشندگان انتخاب شده به طور کامل حذف شدند'),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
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
            RelationManagers\VendorWorkingPlacesRelationManager::class,
            RelationManagers\VendorFinancesRelationManager::class,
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
            'index' => Pages\ListVendors::route('/'),
            'create' => Pages\CreateVendor::route('/create'),
            'view' => Pages\ViewVendor::route('/{record}'),
            'edit' => Pages\EditVendor::route('/{record}/edit'),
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
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'user',
                'workingPlaces',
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
            'shop_name',
            'shop_slug',
            'legal_name',
            'registration_number',
            'user.email',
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
            'وضعیت' => match ($record->status) {
                'approved' => 'تایید شده',
                'pending' => 'در انتظار تایید',
                'rejected' => 'رد شده',
                'suspended' => 'معلق',
                'blocked' => 'مسدود',
                default => $record->status,
            },
            'کاربر' => $record->user->email,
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
