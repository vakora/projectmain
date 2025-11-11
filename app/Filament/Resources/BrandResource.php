<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrandResource\Pages;
use App\Filament\Resources\BrandResource\RelationManagers;
use App\Models\Brand;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\{
    FileUpload,
    TagsInput,
    TextInput,
    Textarea,
    Toggle,
};
use Filament\Tables\Columns\{
    TextColumn,
    ToggleColumn,
    ImageColumn,
    SpatieMediaLibraryImageColumn
};
use Filament\Tables\Filters\{
    Filter,
    TernaryFilter,
    SelectFilter
};
use Filament\Schemas\Schema;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class BrandResource extends Resource
{
    protected static ?string $model = Brand::class;


    protected static ?string $navigationLabel = 'برندها';

    protected static ?string $modelLabel = 'برند';

    protected static ?string $pluralModelLabel = 'برندها';



    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-tag';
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
                    ->columnSpan('full')
                    ->schema([
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 8])
                            ->schema([

                                Tabs::make('Tabs')
                                    ->tabs([
                                        Tabs\Tab::make('اطلاعات اصلی')
                                            ->icon('heroicon-o-information-circle')
                                            ->schema([
                                                TextInput::make('name')
                                                    ->label('نام برند')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(function (string $state, Set $set) {
                                                        if (!empty($state)) {
                                                            $set('slug', \makePersianSlug($state));
                                                        }
                                                    })

                                                    ->columnSpan(1),

                                                TextInput::make('slug')
                                                    ->label('نامک (Slug)')
                                                    ->required()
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
                                                    ->maxLength(255)
                                                    ->unique(Brand::class, 'slug', ignoreRecord: true)
                                                    ->helperText('URL برای این برند')
                                                    ->columnSpan(1),
                                                Textarea::make('description')
                                                    ->label('توضیحات')
                                                    ->rows(4)
                                                    ->maxLength(1000)
                                                    ->columnSpanFull(),


                                            ]),
                                        Tabs\Tab::make('مدیریت سئو')
                                            ->icon('heroicon-o-information-circle')
                                            ->schema([
                                                Fieldset::make('متای اصلی')
                                                    ->schema([
                                                        TextInput::make('seoMeta.title')
                                                            ->label('عنوان SEO')
                                                            ->maxLength(60)
                                                            ->helperText('عنوان برای موتورهای جستجو (حداکثر 60 کاراکتر)')
                                                            ->columnSpanFull(),

                                                        Textarea::make('seoMeta.description')
                                                            ->label('توضیحات SEO')
                                                            ->rows(3)
                                                            ->maxLength(160)
                                                            ->helperText('توضیحات برای موتورهای جستجو (حداکثر 160 کاراکتر)')
                                                            ->columnSpanFull(),

                                                        TagsInput::make('seoMeta.keywords')
                                                            ->label('کلمات کلیدی')
                                                            ->helperText('کلمات کلیدی را با ویرگول جدا کنید')
                                                            ->columnSpanFull(),
                                                    ]),

                                                Fieldset::make('Open Graph (شبکه‌های اجتماعی)')
                                                    ->schema([
                                                        TextInput::make('seoMeta.og_title')
                                                            ->label('عنوان OG')
                                                            ->maxLength(60)
                                                            ->columnSpanFull(),

                                                        Textarea::make('seoMeta.og_description')
                                                            ->label('توضیحات OG')
                                                            ->rows(2)
                                                            ->maxLength(160)
                                                            ->columnSpanFull(),

                                                        TextInput::make('seoMeta.og_image')
                                                            ->label('تصویر OG')
                                                            ->url()
                                                            ->helperText('URL کامل تصویر برای اشتراک‌گذاری در شبکه‌های اجتماعی')
                                                            ->columnSpanFull(),
                                                    ]),

                                                Fieldset::make('Twitter Card')
                                                    ->schema([
                                                        TextInput::make('seoMeta.twitter_title')
                                                            ->label('عنوان Twitter')
                                                            ->maxLength(60)
                                                            ->columnSpanFull(),

                                                        Textarea::make('seoMeta.twitter_description')
                                                            ->label('توضیحات Twitter')
                                                            ->rows(2)
                                                            ->maxLength(160)
                                                            ->columnSpanFull(),

                                                        TextInput::make('seoMeta.twitter_image')
                                                            ->label('تصویر Twitter')
                                                            ->url()
                                                            ->columnSpanFull(),
                                                    ]),

                                                Fieldset::make('تنظیمات پیشرفته')
                                                    ->schema([
                                                        TextInput::make('seoMeta.canonical_url')
                                                            ->label('URL کنونیکال')
                                                            ->url()
                                                            ->helperText('URL اصلی این صفحه')
                                                            ->columnSpanFull(),

                                                        Grid::make(2)
                                                            ->columnSpanFull()
                                                            ->schema([
                                                                Toggle::make('seoMeta.robots_index')
                                                                    ->label('نمایه‌سازی توسط موتورهای جستجو')
                                                                    ->default(true)
                                                                    ->columnSpan(1),

                                                                Toggle::make('seoMeta.robots_follow')
                                                                    ->label('دنبال کردن لینک‌ها')
                                                                    ->default(true)
                                                                    ->columnSpan(1),
                                                            ]),
                                                    ]),
                                            ]),
                                    ]),
                            ]),
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('تصاویر ')
                                    ->schema([
                                        FileUpload::make('logo')
                                            ->label('تصویر لوگو'),

                                    ])
                                    ->collapsible(),


                                Section::make('تنظیمات')
                                    ->schema([
                                        Grid::make(1)
                                            ->schema([
                                                Toggle::make('is_active')
                                                    ->label('وضعیت فعال')
                                                    ->default(true)
                                                    ->helperText('برند فعال در سایت نمایش داده می‌شود')
                                                    ->columnSpan(1),

                                                TextInput::make('order')
                                                    ->label('ترتیب نمایش')
                                                    ->numeric()
                                                    ->default(0)
                                                    ->minValue(0)
                                                    ->helperText('عدد کوچکتر = اولویت بالاتر')
                                                    ->columnSpan(1),
                                            ]),
                                    ])
                                    ->collapsible(),

                            ]),
                    ]),







            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('logo')
                    ->label('لوگو')
                    ->collection('logo')
                    ->conversion('thumb')
                    ->circular()
                    ->defaultImageUrl(function ($record) {
                        return 'https://ui-avatars.com/api/?name=' . urlencode($record->name) . '&color=7F9CF5&background=EBF4FF';
                    })
                    ->imageSize(50),

                TextColumn::make('name')
                    ->label('نام برند')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable()
                    ->description(fn(Brand $record): string => $record->slug),

                TextColumn::make('country')
                    ->label('کشور')
                    ->searchable()
                    ->sortable()
                    ->toggleable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('products_count')
                    ->label('تعداد محصولات')
                    ->counts('products')
                    ->sortable()
                    ->badge()
                    ->color('success'),

                TextColumn::make('website')
                    ->label('وبسایت')
                    ->toggleable()
                    ->url(fn(Brand $record): ?string => $record->website ? 'https://' . str_replace(['http://', 'https://'], '', $record->website) : null)
                    ->openUrlInNewTab()
                    ->icon('heroicon-m-globe-alt')
                    ->color('primary'),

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

                TextColumn::make('updated_at')
                    ->label('آخرین بروزرسانی')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('وضعیت فعال')
                    ->placeholder('همه برندها')
                    ->trueLabel('فعال')
                    ->falseLabel('غیرفعال'),

                Filter::make('has_products')
                    ->label('دارای محصول')
                    ->query(fn(Builder $query): Builder => $query->has('products')),

                Filter::make('no_products')
                    ->label('بدون محصول')
                    ->query(fn(Builder $query): Builder => $query->doesntHave('products')),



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
                    Actions\DeleteBulkAction::make()
                        ->label('حذف'),
                    Actions\RestoreBulkAction::make()
                        ->label('بازیابی'),
                    Actions\ForceDeleteBulkAction::make()
                        ->label('حذف دائمی'),
                ]),
            ])
            ->defaultSort('order', 'asc')
            ->reorderable('order')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ProductsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBrands::route('/'),
            'create' => Pages\CreateBrand::route('/create'),
            'edit' => Pages\EditBrand::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
            ->withCount('products');
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }
}
