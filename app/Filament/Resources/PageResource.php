<?php

namespace App\Filament\Resources;

use App\Filament\Forms\Components\CustomRichEditor;
use App\Filament\Forms\Components\MediaPicker;
use App\Filament\Forms\Components\RichEditor\RichContentCustomBlocks\CallToActionBlock;
use App\Filament\Forms\Components\RichEditor\RichContentCustomBlocks\HeroBlock;
use App\Filament\Forms\Components\RichEditor\RichContentCustomBlocks\ImageGalleryBlock;
use App\Filament\Forms\Components\RichEditor\RichContentCustomBlocks\ProductSliderBlock;
use App\Filament\Resources\PageResource\Pages;
use App\Forms\Components\MediaRichEditor;
use App\Models\Page;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Builder;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

use Filament\Forms\Components\RichEditor\TextColor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-document-text';
    }

    protected static ?string $navigationLabel = 'صفحات';

    protected static ?string $modelLabel = 'صفحه';

    protected static ?string $pluralModelLabel = 'صفحات';

    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت محتوا';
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
                                                Forms\Components\TextInput::make('title')
                                                    ->label('عنوان')
                                                    ->required()
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(function (string $state, Set $set) {
                                                        if (!empty($state)) {
                                                            $set('slug', \makePersianSlug($state));
                                                        }
                                                    })
                                                    ->maxLength(500)
                                                    ->validationMessages([
                                                        'required' => 'عنوان الزامی است.',
                                                    ]),

                                                Forms\Components\TextInput::make('slug')
                                                    ->label('نامک')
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
                                                    ->unique(table: Page::class, ignoreRecord: true)
                                                    ->maxLength(500) // Updated from 255 to 500
                                                    ->helperText('فقط حروف انگلیسی کوچک، اعداد و خط تیره مجاز است')
                                                    ->validationMessages([
                                                        'required' => 'نامک الزامی است.',
                                                        'unique' => 'نامک قبلاً ثبت شده است.',
                                                        'max' => 'نامک نباید بیشتر از :max کاراکتر باشد.', // Added validation message
                                                    ]),

                                                Forms\Components\Textarea::make('excerpt')
                                                    ->label('خلاصه')
                                                    ->maxLength(65535)
                                                    ->rows(3)
                                                    ->columnSpanFull(),

                                                CustomRichEditor::make('content')
                                                    ->label('محتوا')
                                                    ->columnSpanFull()
                                                    ->fileAttachmentsDirectory('pages/attachments')
                                                    ->mediaPicker() // Enable media picker button
                                                    ->mediaCollection('pages') // Set media collection
                                                    ->required(),

                                                RichEditor::make('content')
                                                    ->label('محتوا')
                                                    ->required()
                                                    ->columnSpanFull()
                                                    ->customBlocks([
                                                        HeroBlock::class,
                                                        // Add more custom blocks here
                                                        CallToActionBlock::class,
                                                        ProductSliderBlock::class,
                                                        ImageGalleryBlock::class,
                                                    ])

                                                    ->mergeTags([
                                                        'user_name' => 'نام کاربر',
                                                        'user_email' => 'ایمیل کاربر',
                                                        'user_phone' => 'شماره موبایل',
                                                        'user_first_name' => 'نام',
                                                        'user_last_name' => 'نام خانوادگی',
                                                        'current_date' => 'تاریخ امروز',
                                                        'current_time' => 'زمان فعلی',
                                                        'current_year' => 'سال جاری',
                                                        'site_name' => 'نام سایت',
                                                        'site_url' => 'آدرس سایت',
                                                        'page_title' => 'عنوان صفحه',
                                                        'page_slug' => 'نامک صفحه',
                                                        'category_name' => 'نام دسته‌بندی',
                                                    ])

                                                    ->extraInputAttributes(['style' => 'min-height: 400px;'])
                                                    ->toolbarButtons([
                                                        ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link', 'textColor'],
                                                        ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd', 'horizontalRule', 'customBlocks'],
                                                        ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                                                        ['table', 'attachFiles'], // The `customBlocks` and `mergeTags` tools are also added here if those features are used.
                                                        ['undo', 'redo'],
                                                    ])->floatingToolbars([
                                                        'paragraph' => [
                                                            'bold',
                                                            'italic',
                                                            'underline',
                                                            'textColor',
                                                            'strike',
                                                            'subscript',
                                                            'superscript',
                                                        ],
                                                        'heading' => [
                                                            'h1',
                                                            'h2',
                                                            'h3',
                                                        ],
                                                        'table' => [
                                                            'tableAddColumnBefore',
                                                            'tableAddColumnAfter',
                                                            'tableDeleteColumn',
                                                            'tableAddRowBefore',
                                                            'tableAddRowAfter',
                                                            'tableDeleteRow',
                                                            'tableMergeCells',
                                                            'tableSplitCell',
                                                            'tableToggleHeaderRow',
                                                            'tableDelete',
                                                        ],
                                                    ])
                                                    ->textColors([
                                                        'brand-primary' => TextColor::make('اصلی برند', '#0ea5e9'),
                                                        'danger' => TextColor::make('خطر', '#ef4444'),
                                                        'success' => TextColor::make('موفقیت', '#10b981'),
                                                        'warning' => TextColor::make('هشدار', '#f59e0b'),
                                                        'info' => TextColor::make('اطلاعات', '#3b82f6'),
                                                        ...TextColor::getDefaults(),
                                                    ])
                                                    ->customTextColors()
                                                    // These are informational; actual storage is handled by Spatie provider
                                                    ->fileAttachmentsDisk('public')
                                                    ->fileAttachmentsDirectory('page_attachments')
                                                    ->fileAttachmentsMaxSize(5120) // 5MB max
                                                    ->validationMessages([
                                                        'required' => 'محتوا الزامی است.',
                                                    ]),


                                            ]),

                                        Tabs\Tab::make('سئو')
                                            ->icon('heroicon-o-globe-alt')
                                            ->schema([
                                                Group::make() // Changed from Forms\Components\Group to Group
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

                                                        Forms\Components\TagsInput::make('keywords')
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
                                                            ->maxLength(65535) // TEXT in DB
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
                                                            ->maxLength(65535) // TEXT in DB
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
                                                            ->helperText('آدرس URL اصلی این صفحه')
                                                            ->columnSpanFull(),

                                                        Forms\Components\Toggle::make('robots_index')
                                                            ->label('ایندکس توسط ربات‌ها')
                                                            ->default(true)
                                                            ->helperText('آیا موتورهای جستجو این صفحه را ایندکس کنند؟'),

                                                        Forms\Components\Toggle::make('robots_follow')
                                                            ->label('دنبال کردن لینک‌ها توسط ربات‌ها')
                                                            ->default(true)
                                                            ->helperText('آیا موتورهای جستجو لینک‌های این صفحه را دنبال کنند؟'),

                                                    ])
                                                    ->columns(1),
                                            ]),
                                    ])
                                    ->columnSpanFull(),
                            ]),


                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('تنظیمات عمومی')
                                    ->schema([
                                        Forms\Components\Select::make('template')
                                            ->label('قالب')
                                            ->options([
                                                'default' => 'پیش‌فرض',
                                                'full_width' => 'تمام عرض',
                                                'landing' => 'لندینگ',
                                            ])
                                            ->default('default')
                                            ->native(false),

                                        Forms\Components\Select::make('status')
                                            ->label('وضعیت')
                                            ->options([
                                                'draft' => 'پیش‌نویس',
                                                'published' => 'منتشر شده',
                                                'scheduled' => 'زمان‌بندی شده',
                                            ])
                                            ->default('draft')
                                            ->required()
                                            ->native(false)
                                            ->validationMessages([
                                                'required' => 'انتخاب وضعیت الزامی است.',
                                            ]),

                                        Forms\Components\Select::make('author_id')
                                            ->label('نویسنده')
                                            ->relationship('author', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->default(fn() => auth()->id()),

                                        Forms\Components\DateTimePicker::make('published_at')
                                            ->label('تاریخ انتشار')
                                            ->jalali()
                                            ->native(false),

                                        Forms\Components\TextInput::make('order')
                                            ->label('ترتیب نمایش')
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->helperText('عدد کوچکتر = اولویت بیشتر')
                                            ->validationMessages([
                                                'numeric' => 'ترتیب باید عدد باشد.',
                                                'min' => 'ترتیب نمی‌تواند منفی باشد.',
                                            ]),

                                        SpatieMediaLibraryFileUpload::make('featured_images') // ⚠️ Note: plural!
                                            ->label('تصویر شاخص')
                                            ->collection('featured_images')
                                            ->disk('public')
                                            ->image()
                                            ->imageEditor()
                                            ->imageEditorAspectRatios([
                                                null,
                                                '16:9',
                                                '4:3',
                                                '1:1',
                                            ])
                                            ->maxSize(2048)
                                            ->responsiveImages()
                                            ->helperText('تصویر شاخص صفحه (حداکثر 2 مگابایت)')
                                            ->validationMessages([
                                                'image' => 'فایل باید تصویر باشد.',
                                                'max' => 'حجم فایل نباید بیشتر از 2 مگابایت باشد.',
                                            ]),

                                        MediaPicker::make('featured_image')
                                            ->collection('products')
                                            ->label('تصویر شاخص'),

                                        MediaPicker::make('galleries')
                                            ->label('تصاویر گالری')
                                            ->multiple()
                                            ->maxItems(10)
                                            ->collection('products')
                                            ->acceptedFileTypes(['image/*'])
                                            ->required(),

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
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('title')
                    ->label('عنوان')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('slug')
                    ->label('نامک')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'draft' => 'warning',
                        'published' => 'success',
                        'scheduled' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'draft' => 'پیش‌نویس',
                        'published' => 'منتشر شده',
                        'scheduled' => 'زمان‌بندی شده',
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('author.name')
                    ->label('نویسنده')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('تاریخ انتشار')
                    ->dateTime('Y/m/d H:i')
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
                Tables\Filters\SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'draft' => 'پیش‌نویس',
                        'published' => 'منتشر شده',
                        'scheduled' => 'زمان‌بندی شده',
                    ]),

                Tables\Filters\SelectFilter::make('author')
                    ->label('نویسنده')
                    ->relationship('author', 'name')
                    ->searchable()
                    ->preload(),

                // Added date range filter for created_at
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('از تاریخ'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('تا تاریخ'),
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
                Actions\ActionGroup::make([
                    Actions\ViewAction::make(),
                    Actions\EditAction::make(),
                    Actions\DeleteAction::make(),
                ])
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            // SeoMeta is now managed inline, so no relation manager needed here.
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('seoMeta');
    }

    public static function getModelLabel(): string
    {
        return __(static::$modelLabel);
    }

    public static function getPluralModelLabel(): string
    {
        return __(static::$pluralModelLabel);
    }
}
