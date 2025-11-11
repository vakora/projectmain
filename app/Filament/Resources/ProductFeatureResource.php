<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductFeatures\Pages\CreateProductFeature;
use App\Filament\Resources\ProductFeatures\Pages\EditProductFeature;
use App\Filament\Resources\ProductFeatures\Pages\ListProductFeatures;
use App\Models\ProductFeature;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductFeatureResource extends Resource
{
    protected static ?string $model = ProductFeature::class;

    protected static ?string $navigationLabel = 'امکانات محصول';

    protected static ?string $modelLabel = 'امکان محصول';

    protected static ?string $pluralModelLabel = 'امکانات محصول';


    protected static ?int $navigationSort = 4;

    /**
     * Get the icon that should be displayed in the navigation menu.
     *
     * @return string|null The navigation icon identifier
     */
    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-squares-2x2';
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

                                Section::make('مشخصات اصلی')
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->label('نام ویژگی')
                                            ->placeholder('مثال: برند، رنگ، سایز')
                                            ->required()
                                            ->maxLength(100)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (string $state, Set $set) {
                                                if (!empty($state)) {
                                                    $set('slug', \makePersianSlug($state));
                                                }
                                            })
                                            ->validationMessages([
                                                'required' => 'نام ویژگی الزامی است.',
                                                'max' => 'نام نباید بیشتر از :max کاراکتر باشد.',
                                            ]),

                                        Forms\Components\TextInput::make('slug')
                                            ->label('نامک (Slug)')
                                            ->required()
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
                                            ->unique(ignoreRecord: true)

                                            ->helperText('فقط حروف انگلیسی کوچک، اعداد و خط تیره')
                                            ->validationMessages([
                                                'required' => 'نامک الزامی است.',
                                                'unique' => 'این نامک قبلاً استفاده شده است.',
                                                'regex' => 'فرمت نامک صحیح نیست.',
                                            ]),

                                        Forms\Components\Textarea::make('description')
                                            ->label('توضیحات')
                                            ->placeholder('توضیحات تکمیلی برای این ویژگی')
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->columnSpanFull()
                                            ->validationMessages([
                                                'max' => 'توضیحات نباید بیشتر از :max کاراکتر باشد.',
                                            ]),
                                        Forms\Components\Repeater::make('options')
                                            ->label('گزینه‌ها')
                                            ->schema([
                                                Grid::make(2) // Two columns for name and slug
                                                    ->schema([
                                                        Forms\Components\TextInput::make('name')
                                                            ->label('نام')
                                                            ->placeholder('مثال: سامسونگ')
                                                            ->required()
                                                            ->maxLength(100)
                                                            ->live(onBlur: true)
                                                            ->afterStateUpdated(function (string $state, Set $set) {
                                                                if (!empty($state)) {
                                                                    $set('slug', \makePersianSlug($state));
                                                                }
                                                            })
                                                            ->validationMessages([
                                                                'required' => 'نام گزینه الزامی است.',
                                                                'max' => 'نام نباید بیشتر از :max کاراکتر باشد.',
                                                            ]),

                                                        Forms\Components\TextInput::make('slug')
                                                            ->label('نامک')
                                                            ->placeholder('samsung')
                                                            ->required()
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
                                                            ->validationMessages([
                                                                'required' => 'نامک الزامی است.',
                                                                'regex' => 'فرمت نامک صحیح نیست.',
                                                            ]),
                                                    ]),

                                                Forms\Components\Textarea::make('description')
                                                    ->label('توضیحات')
                                                    ->placeholder('توضیحات اختیاری')
                                                    ->rows(2)
                                                    ->maxLength(255)
                                                    ->columnSpanFull() // Full width
                                                    ->validationMessages([
                                                        'max' => 'توضیحات نباید بیشتر از :max کاراکتر باشد.',
                                                    ]),
                                            ])
                                            ->reorderable()
                                            ->collapsible()
                                            ->itemLabel(fn(array $state): ?string => $state['name'] ?? null)
                                            ->addActionLabel('افزودن گزینه')
                                            ->defaultItems(0)
                                            ->columnSpanFull(),
                                    ]),


                            ]),
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([

                                Section::make('تنظیمات')
                                    ->description('گزینه‌های موجود برای این ویژگی (مثلاً: سامسونگ، اپل، ال‌جی)')
                                    ->schema([
                                        Forms\Components\Select::make('type')
                                            ->label('نوع ویژگی')
                                            ->options([
                                                'select' => 'انتخاب تکی',
                                                'multiselect' => 'انتخاب چندگانه',
                                                'color' => 'رنگ',
                                                'text' => 'متن',
                                            ])
                                            ->default('select')
                                            ->required()
                                            ->validationMessages([
                                                'required' => 'نوع ویژگی الزامی است.',
                                            ]),

                                        Forms\Components\TextInput::make('order')
                                            ->label('ترتیب نمایش')
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->helperText('عدد کمتر = نمایش زودتر')
                                            ->validationMessages([
                                                'numeric' => 'ترتیب باید عدد باشد.',
                                                'min' => 'ترتیب نمی‌تواند منفی باشد.',
                                            ]),

                                        Forms\Components\Toggle::make('is_filterable')
                                            ->label('قابل فیلتر')
                                            ->helperText('نمایش در فیلترهای لیست محصولات')
                                            ->default(true)
                                            ->inline(false),

                                        Forms\Components\Toggle::make('is_required')
                                            ->label('الزامی')
                                            ->helperText('باید برای محصول مقداردهی شود')
                                            ->default(false)
                                            ->inline(false),

                                        Forms\Components\Toggle::make('is_active')
                                            ->label('فعال')
                                            ->default(true)
                                            ->inline(false),
                                    ]),



                            ]),


                    ]),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('شناسه')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('name')
                    ->label('نام ویژگی')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('slug')
                    ->label('نامک')
                    ->searchable()
                    ->copyable()
                    ->fontFamily('mono')
                    ->toggleable(),

                Tables\Columns\BadgeColumn::make('type')
                    ->label('نوع')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'select' => 'انتخاب تکی',
                        'multiselect' => 'انتخاب چندگانه',
                        'color' => 'رنگ',
                        'text' => 'متن',
                        default => $state,
                    })
                    ->colors([
                        'primary' => 'select',
                        'success' => 'multiselect',
                        'warning' => 'color',
                        'info' => 'text',
                    ]),


                Tables\Columns\IconColumn::make('is_filterable')
                    ->label('فیلتر')
                    ->boolean()
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_required')
                    ->label('الزامی')
                    ->boolean()
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('فعال')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('order')
                    ->label('ترتیب')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('products_count')
                    ->label('تعداد محصولات')
                    ->counts('products')
                    ->badge()
                    ->color('success')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('نوع')
                    ->options([
                        'select' => 'انتخاب تکی',
                        'multiselect' => 'انتخاب چندگانه',
                        'color' => 'رنگ',
                        'text' => 'متن',
                    ]),

                Tables\Filters\TernaryFilter::make('is_filterable')
                    ->label('قابل فیلتر')
                    ->placeholder('همه')
                    ->trueLabel('فعال')
                    ->falseLabel('غیرفعال'),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('وضعیت')
                    ->placeholder('همه')
                    ->trueLabel('فعال')
                    ->falseLabel('غیرفعال'),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->label('مشاهده'),
                Actions\EditAction::make()
                    ->label('ویرایش'),
                Actions\DeleteAction::make()
                    ->label('حذف'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->label('حذف انتخاب شده‌ها'),
                ]),
            ])
            ->defaultSort('order');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProductFeatures::route('/'),
            'create' => CreateProductFeature::route('/create'),
            'edit' => EditProductFeature::route('/{record}/edit'),
        ];
    }
}
