<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostTagResource\Pages;
use App\Filament\Resources\PostTagResource\RelationManagers;
use App\Models\PostTag;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use Filament\Forms\Components\TagsInput;
use Filament\Infolists\Components\TextEntry;
use Illuminate\Database\Eloquent\Builder;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class PostTagResource extends Resource
{
    protected static ?string $model = PostTag::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-tag';
    }

    protected static ?string $navigationLabel = 'برچسب‌های مقالات';

    protected static ?string $modelLabel = 'برچسب مقالات';

    protected static ?string $pluralModelLabel = 'برچسب‌های مقالات';

    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت محتوا';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                // ============================================
                // 8/4 GRID LAYOUT (Like PageResource)
                // ============================================
                Grid::make(12)
                    ->columnSpan('full')
                    ->schema([
                        // ========================================
                        // LEFT SECTION (8 COLUMNS) - MAIN CONTENT
                        // ========================================
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 8])
                            ->schema([
                                // Tab 1: اطلاعات اصلی
                                Tabs::make('MainTabs')
                                    ->tabs([
                                        Tabs\Tab::make('اطلاعات اصلی')
                                            ->icon('heroicon-o-information-circle')
                                            ->schema([
                                                Section::make('اطلاعات برچسب')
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
                                                            ->placeholder('مثال: فناوری، سلامت، آموزش')
                                                            ->helperText('نام برچسب باید واضح و مرتبط با محتوای مقالات باشد')
                                                            ->validationMessages([
                                                                'required' => 'نام برچسب الزامی است.',
                                                                'max' => 'نام نباید بیشتر از :max کاراکتر باشد.',
                                                            ]),

                                                        Forms\Components\TextInput::make('slug')
                                                            ->label('نامک (Slug)')
                                                            ->required()
                                                            ->unique(table: PostTag::class, ignoreRecord: true)
                                                            ->maxLength(255)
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
                                                            ->placeholder('technology, health, education')
                                                            ->helperText('فقط حروف انگلیسی کوچک، اعداد و خط تیره مجاز است')
                                                            ->validationMessages([
                                                                'required' => 'نامک الزامی است.',
                                                                'unique' => 'این نامک قبلاً ثبت شده است.',
                                                                'max' => 'نامک نباید بیشتر از :max کاراکتر باشد.',
                                                                'regex' => 'فرمت نامک صحیح نیست. فقط حروف کوچک انگلیسی، اعداد و خط تیره مجاز است.',
                                                            ]),

                                                        Forms\Components\Textarea::make('description')
                                                            ->label('توضیحات برچسب')
                                                            ->maxLength(65535)
                                                            ->rows(4)
                                                            ->placeholder('توضیحات کوتاه درباره این برچسب و کاربرد آن...')
                                                            ->helperText('توضیحات مختصری برای توصیف برچسب و استفاده در صفحه آرشیو')
                                                            ->columnSpanFull(),
                                                    ])
                                                    ->columns(1),
                                            ]),

                                        // Tab 2: سئو
                                        Tabs\Tab::make('سئو')
                                            ->icon('heroicon-o-globe-alt')
                                            ->schema([
                                                Section::make('بهینه‌سازی موتور جستجو (SEO)')
                                                    ->description('تنظیمات SEO برای بهبود رتبه‌بندی در موتورهای جستجو')
                                                    ->schema([
                                                        Group::make()
                                                            ->relationship('seoMeta')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('title')
                                                                    ->label('عنوان متا (Meta Title)')
                                                                    ->maxLength(255)
                                                                    ->placeholder('عنوان برای نمایش در گوگل')
                                                                    ->helperText('حداکثر 255 کاراکتر - این عنوان در نتایج گوگل نمایش داده می‌شود')
                                                                    ->columnSpanFull()
                                                                    ->validationMessages([
                                                                        'max' => 'عنوان متا نباید بیشتر از :max کاراکتر باشد.',
                                                                    ]),

                                                                Forms\Components\Textarea::make('description')
                                                                    ->label('توضیحات متا (Meta Description)')
                                                                    ->maxLength(65535)
                                                                    ->rows(3)
                                                                    ->placeholder('توضیحات کوتاه برای نمایش در گوگل')
                                                                    ->helperText('توضیحات متا برای نمایش در نتایج جستجو')
                                                                    ->columnSpanFull(),

                                                                TagsInput::make('keywords')
                                                                    ->label('کلمات کلیدی (Keywords)')
                                                                    ->placeholder('کلمه۱، کلمه۲، کلمه۳')
                                                                    ->helperText('کلمات کلیدی مرتبط را با کاما (،) جدا کنید')
                                                                    ->columnSpanFull(),

                                                                Forms\Components\TextInput::make('og_title')
                                                                    ->label('عنوان Open Graph')
                                                                    ->maxLength(255)
                                                                    ->placeholder('عنوان برای شبکه‌های اجتماعی')
                                                                    ->helperText('عنوان برای اشتراک‌گذاری در شبکه‌های اجتماعی')
                                                                    ->columnSpanFull(),

                                                                Forms\Components\Textarea::make('og_description')
                                                                    ->label('توضیحات Open Graph')
                                                                    ->maxLength(65535)
                                                                    ->rows(2)
                                                                    ->placeholder('توضیحات برای شبکه‌های اجتماعی')
                                                                    ->helperText('توضیحات برای اشتراک‌گذاری در شبکه‌های اجتماعی')
                                                                    ->columnSpanFull(),

                                                                Forms\Components\FileUpload::make('og_image')
                                                                    ->label('تصویر Open Graph')
                                                                    ->directory('post_tag_attachments/og')
                                                                    ->image()
                                                                    ->imageEditor()
                                                                    ->maxSize(2048)
                                                                    ->helperText('تصویر برای اشتراک‌گذاری در شبکه‌های اجتماعی (توصیه: 1200×630 پیکسل)')
                                                                    ->columnSpanFull()
                                                                    ->validationMessages([
                                                                        'max' => 'حجم تصویر نباید بیشتر از 2 مگابایت باشد.',
                                                                        'image' => 'فایل باید تصویر باشد.',
                                                                    ]),

                                                                Forms\Components\TextInput::make('twitter_title')
                                                                    ->label('عنوان Twitter Card')
                                                                    ->maxLength(255)
                                                                    ->placeholder('عنوان برای Twitter')
                                                                    ->helperText('عنوان برای Twitter Card')
                                                                    ->columnSpanFull(),

                                                                Forms\Components\Textarea::make('twitter_description')
                                                                    ->label('توضیحات Twitter Card')
                                                                    ->maxLength(65535)
                                                                    ->rows(2)
                                                                    ->placeholder('توضیحات برای Twitter')
                                                                    ->helperText('توضیحات برای Twitter Card')
                                                                    ->columnSpanFull(),

                                                                Forms\Components\FileUpload::make('twitter_image')
                                                                    ->label('تصویر Twitter Card')
                                                                    ->directory('post_tag_attachments/twitter')
                                                                    ->image()
                                                                    ->maxSize(1024)
                                                                    ->helperText('تصویر برای Twitter Card (800×418 پیکسل)')
                                                                    ->columnSpanFull(),

                                                                Forms\Components\TextInput::make('canonical_url')
                                                                    ->label('آدرس Canonical')
                                                                    ->url()
                                                                    ->maxLength(500)
                                                                    ->placeholder('https://example.com/tags/technology')
                                                                    ->helperText('آدرس اصلی این برچسب (برای جلوگیری از محتوای تکراری)')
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
                                                    ])
                                                    ->collapsible()
                                                    ->collapsed(false),
                                            ]),
                                    ])
                                    ->columnSpanFull(),
                            ]),

                        // ========================================
                        // RIGHT SIDEBAR (4 COLUMNS) - METADATA
                        // ========================================
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('اطلاعات اضافی')
                                    ->schema([
                                        TextEntry::make('posts_count')
                                            ->label('تعداد مقالات')
                                            ->formatStateUsing(fn(PostTag $record): string => number_format($record->posts()->count()) . ' مقاله')
                                            ->badge()
                                            ->color('success'),

                                        TextEntry::make('created_at')
                                            ->label('تاریخ ایجاد')
                                            ->formatStateUsing(fn($state): string => $state?->format('Y/m/d H:i') ?? '-')
                                            ->jalaliDateTime('Y/m/d H:i'),

                                        TextEntry::make('updated_at')
                                            ->label('آخرین ویرایش')
                                            ->formatStateUsing(fn($state): string => $state?->format('Y/m/d H:i') ?? '-')
                                            ->jalaliDateTime('Y/m/d H:i')
                                            ->since()
                                            ->badge(),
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

                Tables\Columns\TextColumn::make('name')
                    ->label('نام برچسب')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->description(fn(PostTag $record): string => $record->slug),

                Tables\Columns\TextColumn::make('posts_count')
                    ->label('تعداد مقالات')
                    ->counts('posts')
                    ->sortable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('description')
                    ->label('توضیحات')
                    ->searchable()
                    ->limit(80)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('آخرین ویرایش')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('has_posts')
                    ->label('وضعیت مقالات')
                    ->options([
                        'with_posts' => 'دارای مقاله',
                        'without_posts' => 'بدون مقاله',
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (!isset($data['value'])) {
                            return $query;
                        }

                        return match ($data['value']) {
                            'with_posts' => $query->has('posts'),
                            'without_posts' => $query->doesntHave('posts'),
                            default => $query,
                        };
                    }),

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
                ]),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('name', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PostsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPostTags::route('/'),
            'create' => Pages\CreatePostTag::route('/create'),
            'view' => Pages\ViewPostTag::route('/{record}'),
            'edit' => Pages\EditPostTag::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount('posts')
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
