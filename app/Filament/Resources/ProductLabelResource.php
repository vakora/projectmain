<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\ProductLabelResource\Pages;
use App\Filament\Resources\ProductLabelResource\RelationManagers;
use App\Models\ProductLabel;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\Layout\Split;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

/**
 * ========================================
 * FILAMENT V3 RESOURCE: ProductLabel
 * ========================================
 *
 * ProductLabel resource with proper form, table, and infolist schemas
 *
 * @author Your Name
 * @date 2025-10-21
 */
class ProductLabelResource extends Resource
{
    protected static ?string $model = ProductLabel::class;

    protected static ?string $navigationLabel = 'لیبل‌های محصول';

    protected static ?string $modelLabel = 'برچسب';

    protected static ?string $pluralModelLabel = 'لیبل‌های محصول';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    /**
     * Get the icon that should be displayed in the navigation menu.
     */
    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-tag';
    }

    /**
     * Get the navigation group that the resource belongs to.
     */
    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت محصولات';
    }

    /**
     * Get the navigation badge (e.g., count of records).
     */
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    /**
     * Get the color of the navigation badge.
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
                        // ========== LEFT COLUMN (8/12) - Main Content ==========
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 8])
                            ->schema([
                                Section::make('اطلاعات اصلی برچسب')
                                    ->description('نام، نامک و توضیحات برچسب')
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->label('نام برچسب')
                                            ->required()
                                            ->maxLength(100)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Set $set, ?string $state) {
                                                if (!empty($state)) {
                                                    $set('slug', \makePersianSlug($state));
                                                }
                                            })
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                            ]),

                                        Forms\Components\TextInput::make('slug')
                                            ->label('نامک (Slug)')
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->maxLength(100)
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
                                            ->validationMessages([
                                                'required' => 'فیلد :attribute الزامی است.',
                                                'unique' => ':attribute قبلاً ثبت شده است.',
                                                'max' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
                                                'regex' => 'فرمت :attribute صحیح نیست. فقط حروف انگلیسی کوچک، اعداد و خط تیره مجاز است.',
                                            ]),

                                        Forms\Components\Textarea::make('description')
                                            ->label('توضیحات')
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2)
                                    ->collapsible(),

                                Section::make('ویژگی‌های ظاهری')
                                    ->schema([
                                        Forms\Components\ColorPicker::make('color')
                                            ->label('رنگ متن')
                                            ->rgba()
                                            ->helperText('رنگ متن برچسب'),

                                        Forms\Components\ColorPicker::make('background_color')
                                            ->label('رنگ پس‌زمینه')
                                            ->rgba()
                                            ->helperText('رنگ پس‌زمینه برچسب'),

                                        Forms\Components\TextInput::make('icon')
                                            ->label('آیکون')
                                            ->maxLength(255)
                                            ->helperText('نام کلاس آیکون، مثلاً: heroicon-o-tag'),
                                    ])
                                    ->columns(2)
                                    ->collapsible(),
                            ]),

                        // ========== RIGHT COLUMN (4/12) - Sidebar ==========
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('وضعیت')
                                    ->schema([
                                        Forms\Components\Toggle::make('is_active')
                                            ->label('فعال')
                                            ->default(true)
                                            ->helperText('آیا این برچسب قابل نمایش باشد؟'),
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
                Tables\Columns\TextColumn::make('id')
                    ->label('شناسه')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('name')
                    ->label('نام برچسب')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->description(fn ($record) => $record->slug),

                Tables\Columns\TextColumn::make('slug')
                    ->label('نامک')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\ColorColumn::make('color')
                    ->label('رنگ متن')
                    ->toggleable(),

                Tables\Columns\ColorColumn::make('background_color')
                    ->label('رنگ پس‌زمینه')
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('وضعیت')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('تاریخ ویرایش')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('وضعیت')
                    ->placeholder('همه')
                    ->trueLabel('فعال')
                    ->falseLabel('غیرفعال'),

                Tables\Filters\Filter::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->schema([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('از تاریخ')
                            ->native(false),
                        Forms\Components\DatePicker::make('created_until')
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
                Actions\ViewAction::make()
                    ->label('مشاهده')
                    ->color('info'),
                Actions\EditAction::make()
                    ->label('ویرایش')
                    ->color('warning'),
                Actions\DeleteAction::make()
                    ->label('حذف')
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->label('حذف انتخاب شده‌ها'),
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
     * RELATION MANAGERS
     * ========================================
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
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductLabels::route('/'),
            'create' => Pages\CreateProductLabel::route('/create'),
            'view' => Pages\ViewProductLabel::route('/{record}'),
            'edit' => Pages\EditProductLabel::route('/{record}/edit'),
        ];
    }

    /**
     * ========================================
     * ELOQUENT QUERY MODIFIERS
     * ========================================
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
    public static function getGloballySearchableAttributes(): array
    {
        return [
            'name',
            'slug',
            'description',
        ];
    }

    public static function getGlobalSearchResultDetails($record): array
    {
        return [
            'وضعیت' => $record->is_active ? 'فعال' : 'غیرفعال',
        ];
    }

    public static function getGlobalSearchResultUrl($record): string
    {
        return static::getUrl('view', ['record' => $record]);
    }
}
