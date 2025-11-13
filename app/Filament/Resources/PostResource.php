<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use App\Models\User;
use App\Models\PostCategory;
use App\Models\PostTag;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-newspaper';
    }

    protected static ?string $navigationLabel = 'مقالات';

    protected static ?string $modelLabel = 'مقاله';

    protected static ?string $pluralModelLabel = 'مقالات';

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
                        // ============================================
                        // LEFT COLUMN: Main Content & SEO (8/12)
                        // ============================================
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 8])
                            ->schema([
                                Tabs::make('Tabs')
                                    ->tabs([
                                        // ===================================
                                        // TAB 1: اطلاعات اصلی
                                        // ===================================
                                        Tabs\Tab::make('اطلاعات اصلی')
                                            ->icon('heroicon-o-information-circle')
                                            ->schema([
                                                Section::make('اطلاعات مقاله')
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
                                                                'max' => 'عنوان نباید بیشتر از :max کاراکتر باشد.',
                                                            ]),

                                                        Forms\Components\TextInput::make('slug')
                                                            ->label('نامک')
                                                            ->required()
                                                            ->prefix('تولید خودکار نامک')
                                                            ->suffixAction(
                                                                \Filament\Actions\Action::make('generateSlug')
                                                                    ->icon('heroicon-m-arrow-path')
                                                                    ->tooltip('تولید نامک از عنوان')
                                                                    ->action(function (Get $get, Set $set) {
                                                                        $title = $get('title');
                                                                        if (!empty($title)) {
                                                                            $set('slug', \makePersianSlug($title));
                                                                        }
                                                                    })
                                                            )
                                                            ->unique(table: Post::class, ignoreRecord: true)
                                                            ->maxLength(500)
                                                            ->helperText('فقط حروف انگلیسی کوچک، اعداد و خط تیره مجاز است')
                                                            ->validationMessages([
                                                                'required' => 'نامک الزامی است.',
                                                                'unique' => 'نامک قبلاً ثبت شده است.',
                                                                'max' => 'نامک نباید بیشتر از :max کاراکتر باشد.',
                                                            ]),

                                                        Forms\Components\Textarea::make('excerpt')
                                                            ->label('خلاصه')
                                                            ->maxLength(65535)
                                                            ->rows(3)
                                                            ->helperText('خلاصه‌ای از مقاله برای نمایش در لیست مقالات')
                                                            ->columnSpanFull(),

                                                        Forms\Components\RichEditor::make('content')
                                                            ->label('محتوا')
                                                            ->required()
                                                            ->extraInputAttributes(['style' => 'min-height: 400px;'])
                                                            ->columnSpanFull()
                                                            ->fileAttachmentsDisk('public')
                                                            ->fileAttachmentsDirectory('post_attachments/editor')
                                                            ->fileAttachmentsVisibility('public')
                                                            ->validationMessages([
                                                                'required' => 'محتوا الزامی است.',
                                                            ]),
                                                    ])
                                                    ->columns(1),
                                            ]),

                                        // ===================================
                                        // TAB 2: سئو (Complete Implementation)
                                        // ===================================
                                        Tabs\Tab::make('سئو')
                                            ->icon('heroicon-o-globe-alt')
                                            ->schema([
                                                Group::make()
                                                    ->relationship('seoMeta')
                                                    ->schema([
                                                        Section::make('اطلاعات سئو پایه')
                                                            ->description('اطلاعات بهینه‌سازی موتور جستجو')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('title')
                                                                    ->label('عنوان متا')
                                                                    ->maxLength(255)
                                                                    ->helperText('حداکثر 60 کاراکتر برای نمایش بهتر در گوگل. در صورت خالی بودن، از عنوان مقاله استفاده می‌شود.')
                                                                    ->columnSpanFull()
                                                                    ->validationMessages([
                                                                        'max' => 'عنوان متا نباید بیشتر از :max کاراکتر باشد.',
                                                                    ]),

                                                                Forms\Components\Textarea::make('description')
                                                                    ->label('توضیحات متا')
                                                                    ->maxLength(65535)
                                                                    ->rows(3)
                                                                    ->helperText('حداکثر 160 کاراکتر برای نمایش بهتر در نتایج جستجو')
                                                                    ->columnSpanFull(),

                                                                Forms\Components\TagsInput::make('keywords')
                                                                    ->label('کلمات کلیدی')
                                                                    ->helperText('کلمات کلیدی مرتبط را با کاما جدا کنید')
                                                                    ->columnSpanFull(),
                                                            ])
                                                            ->columns(1)
                                                            ->collapsible(),

                                                        Section::make('تنظیمات Open Graph')
                                                            ->description('تنظیمات اشتراک‌گذاری در شبکه‌های اجتماعی')
                                                            ->schema([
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
                                                                    ->imageEditor()
                                                                    ->maxSize(1024)
                                                                    ->helperText('تصویر برای اشتراک‌گذاری در شبکه‌های اجتماعی (توصیه: 1200×630 پیکسل)')
                                                                    ->columnSpanFull(),
                                                            ])
                                                            ->columns(1)
                                                            ->collapsible()
                                                            ->collapsed(),

                                                        Section::make('تنظیمات Twitter Card')
                                                            ->description('تنظیمات نمایش در توییتر')
                                                            ->schema([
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
                                                                    ->imageEditor()
                                                                    ->maxSize(1024)
                                                                    ->helperText('تصویر برای Twitter Card (توصیه: 800×418 پیکسل)')
                                                                    ->columnSpanFull(),
                                                            ])
                                                            ->columns(1)
                                                            ->collapsible()
                                                            ->collapsed(),

                                                        Section::make('تنظیمات پیشرفته')
                                                            ->description('تنظیمات ربات‌های موتور جستجو')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('canonical_url')
                                                                    ->label('آدرس کانونیکال')
                                                                    ->url()
                                                                    ->maxLength(500)
                                                                    ->helperText('آدرس URL اصلی این صفحه')
                                                                    ->columnSpanFull(),

                                                                Forms\Components\Toggle::make('robots_index')
                                                                    ->label('ایندکس توسط ربات‌ها')
                                                                    ->default(true)
                                                                    ->helperText('آیا موتورهای جستجو این مقاله را ایندکس کنند؟')
                                                                    ->inline(false),

                                                                Forms\Components\Toggle::make('robots_follow')
                                                                    ->label('دنبال کردن لینک‌ها توسط ربات‌ها')
                                                                    ->default(true)
                                                                    ->helperText('آیا موتورهای جستجو لینک‌های این مقاله را دنبال کنند؟')
                                                                    ->inline(false),
                                                            ])
                                                            ->columns(2)
                                                            ->collapsible()
                                                            ->collapsed(),
                                                    ])
                                                    ->columns(1),
                                            ]),
                                    ])
                                    ->columnSpanFull(),
                            ]),

                        // ============================================
                        // RIGHT SIDEBAR: Settings (4/12)
                        // ============================================
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('تنظیمات انتشار')
                                    ->schema([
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

                                        Forms\Components\DateTimePicker::make('published_at')
                                            ->label('تاریخ انتشار')
                                            ->jalali(true)
                                            ->helperText('تاریخ و زمان انتشار مقاله')
                                            ->default(now()),

                                        Forms\Components\Select::make('author_id')
                                            ->label('نویسنده')
                                            ->relationship('author', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->default(auth()->id())
                                            ->helperText('نویسنده این مقاله'),

                                        Forms\Components\TextInput::make('reading_time')
                                            ->label('زمان مطالعه')
                                            ->numeric()
                                            ->suffix('دقیقه')
                                            ->helperText('زمان تقریبی مطالعه مقاله')
                                            ->validationMessages([
                                                'numeric' => 'زمان مطالعه باید عدد باشد.',
                                            ]),
                                    ])
                                    ->columns(1),

                                Section::make('دسته‌بندی و برچسب‌ها')
                                    ->schema([
                                        Forms\Components\Select::make('categories')
                                            ->label('دسته‌بندی‌ها')
                                            ->relationship('categories', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->multiple()
                                            ->helperText('می‌توانید چند دسته‌بندی انتخاب کنید'),

                                        Forms\Components\Select::make('tags')
                                            ->label('برچسب‌ها')
                                            ->relationship('tags', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->multiple()
                                            ->createOptionForm([
                                                Forms\Components\TextInput::make('name')
                                                    ->label('نام برچسب')
                                                    ->required()
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(function (string $state, Set $set) {
                                                        if (!empty($state)) {
                                                            $set('slug', \makePersianSlug($state));
                                                        }
                                                    })
                                                    ->maxLength(255),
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
                                                    ->maxLength(255),
                                            ])
                                            ->helperText('می‌توانید برچسب جدید ایجاد کنید'),
                                    ])
                                    ->columns(1),

                                Section::make('تصویر شاخص')
                                    ->schema([


                                        FileUpload::make('featured_image')
                                            ->label('تصویر شاخص')
                                            ->single()
                                            ->collection('featured_image'),
                                    ])
                                    ->columns(1)
                                    ->collapsible(),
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

                SpatieMediaLibraryImageColumn::make('featured_image')
                    ->label('تصویر')
                    ->circular()
                    ->getStateUsing(function ($record) {
                        // Get the media URL from Tomato Media Manager
                        return $record->getMediaManagerUrl('featured_image') ?? '/placeholder.png';
                    })
                    ->toggleable(),

                Tables\Columns\TextColumn::make('title')
                    ->label('عنوان')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->slug)
                    ->limit(50)
                    ->wrap(),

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
                    ->badge()
                    ->color('info')
                    ->limit(30),

                Tables\Columns\TextColumn::make('categories.name')
                    ->label('دسته‌بندی‌ها')
                    ->badge()
                    ->separator(',')
                    ->limit(3)
                    ->searchable(),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('تاریخ انتشار')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('reading_time')
                    ->label('زمان مطالعه')
                    ->suffix(' دقیقه')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('views_count')
                    ->label('بازدید')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('تاریخ ویرایش')
                    ->jalaliDateTime('Y/m/d H:i')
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

                Tables\Filters\SelectFilter::make('categories')
                    ->label('دسته‌بندی')
                    ->relationship('categories', 'name')
                    ->searchable()
                    ->preload()
                    ->multiple(),

                Tables\Filters\SelectFilter::make('tags')
                    ->label('برچسب')
                    ->relationship('tags', 'name')
                    ->searchable()
                    ->preload()
                    ->multiple(),

                Tables\Filters\Filter::make('created_at')
                    ->schema([
                        Forms\Components\DatePicker::make('created_from')
                            ->jalali()
                            ->label('از تاریخ'),
                        Forms\Components\DatePicker::make('created_until')
                            ->jalali()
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
                    Actions\RestoreAction::make(),
                ])
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                    Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'view' => Pages\ViewPost::route('/{record}'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['author', 'categories', 'tags', 'seoMeta']);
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
