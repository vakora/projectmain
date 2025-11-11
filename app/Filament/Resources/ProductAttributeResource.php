<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductAttributeResource\Pages;
use App\Filament\Resources\ProductAttributeResource\RelationManagers;
use App\Models\ProductAttribute;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\{
    TextInput,
    Textarea,
    Toggle,
    Select,
    Repeater,
    ColorPicker,
};
use Filament\Tables\Columns\{
    TextColumn,
    ToggleColumn,
    BadgeColumn,
};
use Filament\Tables\Filters\{
    Filter,
    TernaryFilter,
    SelectFilter
};
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ProductAttributeResource extends Resource
{
    protected static ?string $model = ProductAttribute::class;

    protected static ?string $navigationLabel = 'ویژگی‌های محصول';

    protected static ?string $modelLabel = 'ویژگی محصول';

    protected static ?string $pluralModelLabel = 'ویژگی‌های محصول';

    protected static ?int $navigationSort = 4;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-adjustments-horizontal';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت محصولات';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Grid::make(12)
                    ->columnSpanFull()
                    ->schema([
                        // Main Content - 8 columns
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 8])
                            ->schema([
                                Section::make('اطلاعات اصلی ویژگی')
                                    ->description('نام، نوع و تنظیمات اصلی ویژگی محصول')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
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
                                                    ->placeholder('مثال: رنگ، سایز، جنس، وزن')
                                                    ->columnSpan(1),

                                                TextInput::make('slug')
                                                    ->label('نامک (Slug)')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->prefix('تولید خودکار نامک')
                                                    ->suffixAction(
                                                        Action::make('generateSlug')
                                                            ->icon('heroicon-m-arrow-path')
                                                            ->tooltip('تولید نامک از عنوان')
                                                            ->action(function (Get $get, Set $set) {
                                                                $title = $get('title');
                                                                if (!empty($title)) {
                                                                    $set('slug', \makePersianSlug($title));
                                                                }
                                                            })
                                                    )
                                                    ->unique(ProductAttribute::class, 'slug', ignoreRecord: true)
                                                    ->helperText('شناسه یکتا برای این ویژگی')
                                                    ->columnSpan(1),
                                            ]),

                                        Select::make('type')
                                            ->label('نوع ویژگی')
                                            ->required()
                                            ->options(ProductAttribute::getTypeOptions())
                                            ->default(ProductAttribute::TYPE_TEXT)
                                            ->live()
                                            ->helperText('نوع داده‌ای که این ویژگی ذخیره می‌کند')
                                            ->afterStateUpdated(function ($state, Set $set) {
                                                // Reset values when type changes
                                                $set('values', []);
                                            })
                                            ->columnSpanFull(),

                                        Textarea::make('description')
                                            ->label('توضیحات')
                                            ->rows(3)
                                            ->maxLength(1000)
                                            ->helperText('توضیحات اختیاری درباره این ویژگی')
                                            ->columnSpanFull(),
                                    ])
                                    ->collapsible(),

                                Section::make('مقادیر ویژگی')
                                    ->description('تعریف مقادیر قابل انتخاب برای این ویژگی')
                                    ->schema([
                                        // For SELECT type attributes
                                        Repeater::make('values')
                                            ->label('گزینه‌های انتخابی')
                                            ->relationship('values')
                                            ->schema([
                                                Grid::make(3)
                                                    ->schema([
                                                        TextInput::make('name')
                                                            ->label('نام')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->live(onBlur: true)
                                                            ->afterStateUpdated(function (string $state, Set $set, Get $get) {
                                                                if (!empty($state) && empty($get('slug'))) {
                                                                    $set('slug', \makePersianSlug($state));
                                                                    $set('value', $state);
                                                                }
                                                            })
                                                            ->placeholder('مثال: کوچک، متوسط، بزرگ')
                                                            ->columnSpan(1),

                                                        TextInput::make('slug')
                                                            ->label('نامک')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->placeholder('مثال: small, medium, large')
                                                            ->columnSpan(1),

                                                        TextInput::make('value')
                                                            ->label('مقدار')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->placeholder('مقدار ذخیره شده')
                                                            ->columnSpan(1),
                                                    ]),

                                                Textarea::make('description')
                                                    ->label('توضیحات')
                                                    ->rows(2)
                                                    ->maxLength(500)
                                                    ->columnSpanFull(),

                                                Grid::make(2)
                                                    ->schema([
                                                        TextInput::make('order')
                                                            ->label('ترتیب نمایش')
                                                            ->numeric()
                                                            ->default(0)
                                                            ->minValue(0)
                                                            ->columnSpan(1),

                                                        Toggle::make('is_active')
                                                            ->label('فعال')
                                                            ->default(true)
                                                            ->columnSpan(1),
                                                    ]),
                                            ])
                                            ->orderColumn('order')
                                            ->reorderable(true)
                                            ->collapsible()
                                            ->collapsed(false)
                                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                            ->addActionLabel('افزودن گزینه جدید')
                                            ->defaultItems(0)
                                            ->hidden(fn (Get $get): bool =>
                                                $get('type') !== ProductAttribute::TYPE_SELECT
                                            )
                                            ->columnSpanFull(),

                                        // For COLOR type attributes
                                        Repeater::make('color_values')
                                            ->label('رنگ‌ها')
                                            ->relationship('values')
                                            ->schema([
                                                Grid::make(3)
                                                    ->schema([
                                                        TextInput::make('name')
                                                            ->label('نام رنگ')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->live(onBlur: true)
                                                            ->afterStateUpdated(function (string $state, Set $set, Get $get) {
                                                                if (!empty($state) && empty($get('slug'))) {
                                                                    $set('slug', \makePersianSlug($state));
                                                                }
                                                            })
                                                            ->placeholder('مثال: قرمز، آبی، سبز')
                                                            ->columnSpan(1),

                                                        TextInput::make('slug')
                                                            ->label('نامک')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->placeholder('مثال: red, blue, green')
                                                            ->columnSpan(1),

                                                        ColorPicker::make('value')
                                                            ->label('انتخاب رنگ')
                                                            ->required()
                                                            ->helperText('کد هگز رنگ')
                                                            ->columnSpan(1),
                                                    ]),

                                                Textarea::make('description')
                                                    ->label('توضیحات')
                                                    ->rows(2)
                                                    ->maxLength(500)
                                                    ->placeholder('توضیحات اختیاری درباره این رنگ')
                                                    ->columnSpanFull(),

                                                Grid::make(2)
                                                    ->schema([
                                                        TextInput::make('order')
                                                            ->label('ترتیب نمایش')
                                                            ->numeric()
                                                            ->default(0)
                                                            ->minValue(0)
                                                            ->columnSpan(1),

                                                        Toggle::make('is_active')
                                                            ->label('فعال')
                                                            ->default(true)
                                                            ->columnSpan(1),
                                                    ]),
                                            ])
                                            ->orderColumn('order')
                                            ->reorderable(true)
                                            ->collapsible()
                                            ->collapsed(false)
                                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                            ->addActionLabel('افزودن رنگ جدید')
                                            ->defaultItems(0)
                                            ->hidden(fn (Get $get): bool =>
                                                $get('type') !== ProductAttribute::TYPE_COLOR
                                            )
                                            ->columnSpanFull(),
                                    ])
                                    ->visible(fn (Get $get): bool =>
                                        in_array($get('type'), [ProductAttribute::TYPE_SELECT, ProductAttribute::TYPE_COLOR])
                                    )
                                    ->collapsible()
                                    ->collapsed(false),
                            ]),

                        // Sidebar - 4 columns
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('تنظیمات پیشرفته')
                                    ->description('پیکربندی ویژگی')
                                    ->schema([
                                        Toggle::make('is_filterable')
                                            ->label('قابل فیلتر')
                                            ->helperText('نمایش در فیلترهای محصول')
                                            ->default(true)
                                            ->inline(false),

                                        Toggle::make('is_variation')
                                            ->label('تنوع محصول')
                                            ->helperText('استفاده برای ایجاد تنوع محصول')
                                            ->default(false)
                                            ->inline(false),

                                        Toggle::make('is_required')
                                            ->label('الزامی')
                                            ->helperText('ویژگی الزامی برای محصول')
                                            ->default(false)
                                            ->inline(false),

                                        Toggle::make('is_active')
                                            ->label('وضعیت فعال')
                                            ->default(true)
                                            ->helperText('ویژگی فعال قابل استفاده است')
                                            ->inline(false),

                                        TextInput::make('order')
                                            ->label('ترتیب نمایش')
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->helperText('عدد کوچکتر = اولویت بالاتر')
                                            ->columnSpanFull(),
                                    ])
                                    ->collapsible()
                                    ->collapsed(false),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('نام ویژگی')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (ProductAttribute $record): string => $record->slug),

                TextColumn::make('type')
                    ->label('نوع')
                    ->formatStateUsing(fn (string $state): string => ProductAttribute::getTypeOptions()[$state] ?? $state)
                    ->colors([
                        'primary' => ProductAttribute::TYPE_TEXT,
                        'success' => ProductAttribute::TYPE_SELECT,
                        'warning' => ProductAttribute::TYPE_COLOR,
                        'info' => ProductAttribute::TYPE_NUMBER,
                        'secondary' => ProductAttribute::TYPE_TEXTAREA,
                    ])
                    ->icons([
                        'heroicon-m-document-text' => ProductAttribute::TYPE_TEXT,
                        'heroicon-m-list-bullet' => ProductAttribute::TYPE_SELECT,
                        'heroicon-m-swatch' => ProductAttribute::TYPE_COLOR,
                        'heroicon-m-hashtag' => ProductAttribute::TYPE_NUMBER,
                        'heroicon-m-document' => ProductAttribute::TYPE_TEXTAREA,
                    ]),

                TextColumn::make('values_count')
                    ->label('تعداد مقادیر')
                    ->counts('values')
                    ->sortable()
                    ->badge()
                    ->color('success'),

                ToggleColumn::make('is_filterable')
                    ->label('فیلتر')
                    ->sortable()
                    ->toggleable(),

                ToggleColumn::make('is_variation')
                    ->label('تنوع')
                    ->sortable()
                    ->toggleable(),

                ToggleColumn::make('is_required')
                    ->label('الزامی')
                    ->sortable()
                    ->toggleable(),

                ToggleColumn::make('is_active')
                    ->label('فعال')
                    ->sortable(),

                TextColumn::make('order')
                    ->label('ترتیب')
                    ->sortable()
                    ->toggleable()
                    ->badge()
                    ->color('warning'),

                TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('نوع ویژگی')
                    ->options(ProductAttribute::getTypeOptions()),

                TernaryFilter::make('is_filterable')
                    ->label('قابل فیلتر')
                    ->placeholder('همه')
                    ->trueLabel('بله')
                    ->falseLabel('خیر'),

                TernaryFilter::make('is_variation')
                    ->label('تنوع محصول')
                    ->placeholder('همه')
                    ->trueLabel('بله')
                    ->falseLabel('خیر'),

                TernaryFilter::make('is_required')
                    ->label('الزامی')
                    ->placeholder('همه')
                    ->trueLabel('بله')
                    ->falseLabel('خیر'),

                TernaryFilter::make('is_active')
                    ->label('وضعیت فعال')
                    ->placeholder('همه')
                    ->trueLabel('فعال')
                    ->falseLabel('غیرفعال'),

                Filter::make('has_values')
                    ->label('دارای مقادیر')
                    ->query(fn (Builder $query): Builder => $query->has('values')),

                Tables\Filters\TrashedFilter::make()
                    ->label('حذف شده‌ها'),
            ])
            ->recordActions([
                Actions\EditAction::make()
                    ->label('ویرایش'),
                Actions\DeleteAction::make()
                    ->label('حذف'),
                Actions\RestoreAction::make()
                    ->label('بازیابی'),
                Actions\ForceDeleteAction::make()
                    ->label('حذف دائمی'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('حذف'),
                    RestoreBulkAction::make()
                        ->label('بازیابی'),
                    ForceDeleteBulkAction::make()
                        ->label('حذف دائمی'),
                ]),
            ])
            ->defaultSort('order', 'asc')
            ->reorderable('order')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductAttributes::route('/'),
            'create' => Pages\CreateProductAttribute::route('/create'),
            'edit' => Pages\EditProductAttribute::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
            ->withCount('values');
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }
}
