<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductTagResource\Pages;
use App\Models\ProductTag;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Schemas\Components\{Section, Grid, Group, Tabs};
use Filament\Schemas\Components\Utilities\{Set, Get};
use Filament\Schemas\Schema;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TagsInput;
use Illuminate\Support\Str;

class ProductTagResource extends Resource
{
    protected static ?string $model = ProductTag::class;

    protected static ?string $navigationLabel = 'تگهای محصول';
    protected static ?string $modelLabel = 'تگ محصول';
    protected static ?string $pluralModelLabel = 'تگهای محصول';
    protected static ?int $navigationSort = 4;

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
                        // ستون اصلی (8 ستون)
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 8])
                            ->schema([
                                Tabs::make('Tabs')
                                    ->tabs([
                                        // تب اطلاعات اصلی
                                        Tabs\Tab::make('اطلاعات اصلی')
                                            ->icon('heroicon-o-information-circle')
                                            ->schema([
                                                Forms\Components\TextInput::make('name')
                                                    ->label('نام برچسب')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(function (string $state, Set $set) {
                                                        if (!empty($state)) {
                                                            $set('slug', \makePersianSlug($state));
                                                        }
                                                    })
                                                    ->validationMessages([
                                                        'required' => 'نام برچسب الزامی است.',
                                                        'max' => 'نام نباید بیشتر از 255 کاراکتر باشد.',
                                                    ]),

                                                Forms\Components\TextInput::make('slug')
                                                    ->label('نامک (Slug)')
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
                                                    ->unique(ProductTag::class, ignoreRecord: true)
                                                    ->maxLength(255)
                                                    ->helperText('فقط حروف انگلیسی کوچک، اعداد و خط تیره')
                                                    ->validationMessages([
                                                        'required' => 'نامک الزامی است.',
                                                        'unique' => 'این نامک قبلاً استفاده شده است.',
                                                        'regex' => 'فرمت نامک صحیح نیست.',
                                                    ]),

                                                Forms\Components\RichEditor::make('content')
                                                    ->label('توضیحات')
                                                    ->columnSpanFull()
                                                    ->extraInputAttributes(['style' => 'min-height: 400px;'])

                                                    ->toolbarButtons([
                                                        'bold',
                                                        'italic',
                                                        'link',
                                                        'bulletList',
                                                        'orderedList',
                                                    ]),
                                            ]),

                                        // تب سئو
                                        Tabs\Tab::make('سئو')
                                            ->icon('heroicon-o-globe-alt')
                                            ->schema([
                                                Group::make()
                                                    ->relationship('seoMeta')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('title')
                                                            ->label('عنوان متا')
                                                            ->maxLength(255)
                                                            ->helperText('حداکثر 255 کاراکتر برای نمایش بهتر در گوگل')
                                                            ->columnSpanFull()
                                                            ->validationMessages([
                                                                'max' => 'عنوان متا نباید بیشتر از :max کاراکتر باشد.',
                                                            ]),

                                                        Forms\Components\Textarea::make('description')
                                                            ->label('توضیحات متا')
                                                            ->maxLength(65535)
                                                            ->rows(3)
                                                            ->helperText('توضیحات متا برای نمایش در نتایج جستجو')
                                                            ->columnSpanFull(),

                                                        TagsInput::make('keywords')
                                                            ->label('کلمات کلیدی')
                                                            ->helperText('کلمات کلیدی را با کاما جدا کنید')
                                                            ->columnSpanFull(),

                                                        Forms\Components\TextInput::make('og_title')
                                                            ->label('عنوان Open Graph')
                                                            ->maxLength(255)
                                                            ->helperText('عنوان برای اشتراک‌گذاری در شبکه‌های اجتماعی')
                                                            ->columnSpanFull(),

                                                        Forms\Components\Textarea::make('og_description')
                                                            ->label('توضیحات Open Graph')
                                                            ->maxLength(65535)
                                                            ->rows(3)
                                                            ->helperText('توضیحات برای اشتراک‌گذاری در شبکه‌های اجتماعی')
                                                            ->columnSpanFull(),

                                                        Forms\Components\FileUpload::make('og_image')
                                                            ->label('تصویر Open Graph')
                                                            ->directory('seo_meta_attachments/og')
                                                            ->image()
                                                            ->maxSize(1024)
                                                            ->helperText('تصویر برای اشتراک‌گذاری در شبکه‌های اجتماعی (1200×630 پیکسل)')
                                                            ->columnSpanFull(),

                                                        Forms\Components\TextInput::make('twitter_title')
                                                            ->label('عنوان Twitter Card')
                                                            ->maxLength(255)
                                                            ->helperText('عنوان برای Twitter Card')
                                                            ->columnSpanFull(),

                                                        Forms\Components\Textarea::make('twitter_description')
                                                            ->label('توضیحات Twitter Card')
                                                            ->maxLength(65535)
                                                            ->rows(3)
                                                            ->helperText('توضیحات برای Twitter Card')
                                                            ->columnSpanFull(),

                                                        Forms\Components\FileUpload::make('twitter_image')
                                                            ->label('تصویر Twitter Card')
                                                            ->directory('seo_meta_attachments/twitter')
                                                            ->image()
                                                            ->maxSize(1024)
                                                            ->helperText('تصویر برای Twitter Card (800×418 پیکسل)')
                                                            ->columnSpanFull(),

                                                        Forms\Components\TextInput::make('canonical_url')
                                                            ->label('آدرس کانونیکال')
                                                            ->maxLength(500)
                                                            ->helperText('آدرس URL اصلی این برچسب')
                                                            ->columnSpanFull(),

                                                        Forms\Components\Toggle::make('robots_index')
                                                            ->label('ایندکس توسط ربات‌ها')
                                                            ->default(true)
                                                            ->helperText('آیا موتورهای جستجو این برچسب را ایندکس کنند؟'),

                                                        Forms\Components\Toggle::make('robots_follow')
                                                            ->label('دنبال کردن لینک‌ها توسط ربات‌ها')
                                                            ->default(true)
                                                            ->helperText('آیا موتورهای جستجو لینک‌های این برچسب را دنبال کنند؟'),
                                                    ])
                                                    ->columns(1),
                                            ]),
                                    ])
                                    ->columnSpanFull(),
                            ]),

                        // ستون جانبی (4 ستون)
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('تنظیمات عمومی')
                                    ->schema([
                                        Forms\Components\Toggle::make('is_active')
                                            ->label('فعال')
                                            ->default(true)
                                            ->helperText('برچسب فعال در سایت نمایش داده می‌شود'),


                                        SpatieMediaLibraryFileUpload::make('image')
                                            ->label('تصویر شاخص')
                                            ->collection('attachments'),

                                        Forms\Components\TextInput::make('order')
                                            ->label('ترتیب نمایش')
                                            ->numeric()
                                            ->default(0)
                                            ->helperText('عدد کمتر = نمایش زودتر')
                                            ->validationMessages([
                                                'numeric' => 'ترتیب باید عدد باشد.',
                                            ]),
                                    ])
                                    ->columns(1),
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
                    ->searchable(),

                Tables\Columns\ImageColumn::make('image')
                    ->label('تصویر')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('نام')
                    ->sortable()
                    ->searchable()
                    ->description(fn($record) => $record->slug),

                Tables\Columns\TextColumn::make('products_count')
                    ->label('تعداد محصولات')
                    ->counts('products')
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('وضعیت')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),

                Tables\Columns\TextColumn::make('order')
                    ->label('ترتیب')
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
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

                Tables\Filters\Filter::make('has_products')
                    ->label('دارای محصول')
                    ->query(fn($query) => $query->has('products'))
                    ->toggle(),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('order', 'asc');
    }

    public static function infolist(Schema $infolist): Schema
    {
        return $infolist
            ->schema([
                Section::make('اطلاعات برچسب')
                    ->schema([
                        Infolists\Components\ImageEntry::make('image')
                            ->label('تصویر')
                            ->circular()
                            ->defaultImageUrl(
                                fn() =>
                                'https://ui-avatars.com/api/?name=Tag&background=random'
                            ),

                        Infolists\Components\TextEntry::make('name')
                            ->label('نام'),

                        Infolists\Components\TextEntry::make('slug')
                            ->label('نامک')
                            ->badge()
                            ->color('info'),

                        Infolists\Components\TextEntry::make('is_active')
                            ->label('وضعیت')
                            ->state(fn($record) => $record->is_active ? 'فعال' : 'غیرفعال')
                            ->badge()
                            ->color(fn($record) => $record->is_active ? 'success' : 'danger'),

                        Infolists\Components\TextEntry::make('order')
                            ->label('ترتیب نمایش'),

                        Infolists\Components\TextEntry::make('products_count')
                            ->label('تعداد محصولات')
                            ->state(fn($record) => $record->products()->count())
                            ->badge()
                            ->color('info'),
                    ])
                    ->columns(2),

                Section::make('توضیحات')
                    ->schema([
                        Infolists\Components\TextEntry::make('content')
                            ->label('')
                            ->html()
                            ->columnSpanFull(),
                    ])
                    ->visible(fn($record) => !empty($record->content)),

                Section::make('اطلاعات سئو')
                    ->schema([
                        Infolists\Components\TextEntry::make('seoMeta.title')
                            ->label('عنوان متا')
                            ->placeholder('تنظیم نشده'),

                        Infolists\Components\TextEntry::make('seoMeta.description')
                            ->label('توضیحات متا')
                            ->placeholder('تنظیم نشده')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('seoMeta.keywords')
                            ->label('کلمات کلیدی')
                            ->placeholder('تنظیم نشده')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('seoMeta.canonical_url')
                            ->label('آدرس کانونیکال')
                            ->placeholder('تنظیم نشده')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('seoMeta.robots_index')
                            ->label('ایندکس ربات‌ها')
                            ->state(fn($record) => $record->seoMeta?->robots_index ? 'فعال' : 'غیرفعال')
                            ->badge()
                            ->color(fn($record) => $record->seoMeta?->robots_index ? 'success' : 'danger'),

                        Infolists\Components\TextEntry::make('seoMeta.robots_follow')
                            ->label('دنبال کردن لینک‌ها')
                            ->state(fn($record) => $record->seoMeta?->robots_follow ? 'فعال' : 'غیرفعال')
                            ->badge()
                            ->color(fn($record) => $record->seoMeta?->robots_follow ? 'success' : 'danger'),
                    ])
                    ->columns(2)
                    ->collapsed()
                    ->visible(fn($record) => $record->seoMeta()->exists()),

                Section::make('تاریخچه')
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('تاریخ ایجاد')
                            ->dateTime('Y/m/d H:i:s'),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('آخرین بروزرسانی')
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
            'index' => Pages\ListProductTags::route('/'),
            'create' => Pages\CreateProductTag::route('/create'),
            'edit' => Pages\EditProductTag::route('/{record}/edit'),
        ];
    }
}
