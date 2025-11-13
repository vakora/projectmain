<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostCategoryResource\Pages;
use App\Filament\Resources\PostCategoryResource\RelationManagers;
use App\Models\PostCategory;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Builder;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class PostCategoryResource extends Resource
{
    protected static ?string $model = PostCategory::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-folder';
    }

    protected static ?string $navigationLabel = 'دسته‌بندی‌های مقالات';

    protected static ?string $modelLabel = 'دسته‌بندی مقالات';

    protected static ?string $pluralModelLabel = 'دسته‌بندی‌های مقالات';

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
                                                Section::make('اطلاعات دسته‌بندی')
                                                    ->columns(1)
                                                    ->schema([
                                                        Forms\Components\Select::make('parent_id')
                                                            ->label('دسته‌بندی والد')
                                                            ->relationship('parent', 'name')
                                                            ->searchable()
                                                            ->preload()
                                                            ->placeholder('بدون والد')
                                                            ->helperText('در صورت انتخاب، این دسته‌بندی زیرمجموعه دسته انتخاب‌شده خواهد بود'),

                                                        Forms\Components\TextInput::make('name')
                                                            ->label('نام')
                                                            ->required()
                                                            ->live(onBlur: true)
                                                            ->afterStateUpdated(function (string $state, Set $set) {
                                                                if (!empty($state)) {
                                                                    $set('slug', \makePersianSlug($state));
                                                                }
                                                            })
                                                            ->maxLength(255)
                                                            ->validationMessages([
                                                                'required' => 'نام الزامی است.',
                                                                'max' => 'نام نباید بیشتر از :max کاراکتر باشد.',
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
                                                                        $name = $get('name');
                                                                        if (!empty($name)) {
                                                                            $set('slug', \makePersianSlug($name));
                                                                        }
                                                                    })
                                                            )
                                                            ->unique(table: PostCategory::class, ignoreRecord: true)
                                                            ->maxLength(255)
                                                            ->helperText('فقط حروف انگلیسی کوچک، اعداد و خط تیره مجاز است')
                                                            ->validationMessages([
                                                                'required' => 'نامک الزامی است.',
                                                                'unique' => 'نامک قبلاً ثبت شده است.',
                                                                'regex' => 'فرمت نامک صحیح نیست.',
                                                                'max' => 'نامک نباید بیشتر از :max کاراکتر باشد.',
                                                            ]),

                                                        RichEditor::make('description')
                                                            ->label('محتوا')
                                                            ->required()
                                                            ->columnSpanFull()
                                                            ->extraInputAttributes(['style' => 'min-height: 400px;'])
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
                                                            ->customTextColors()
                                                            // These are informational; actual storage is handled by Spatie provider
                                                            ->validationMessages([
                                                                'required' => 'محتوا الزامی است.',
                                                            ]),

                                                    ]),
                                            ]),

                                        // ===================================
                                        // TAB 2: سئو (SEO)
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
                                                                    ->helperText('حداکثر 60 کاراکتر برای نمایش بهتر در گوگل. در صورت خالی بودن، از نام دسته‌بندی استفاده می‌شود.')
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
                                                                    ->helperText('کلمات کلیدی مرتبط با این دسته‌بندی را با کاما جدا کنید')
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
                                                                    ->helperText('عنوان برای اشتراک‌گذاری در فیسبوک، لینکدین و...')
                                                                    ->columnSpanFull(),

                                                                Forms\Components\Textarea::make('og_description')
                                                                    ->label('توضیحات Open Graph')
                                                                    ->maxLength(65535)
                                                                    ->rows(3)
                                                                    ->helperText('توضیحات برای اشتراک‌گذاری در شبکه‌های اجتماعی')
                                                                    ->columnSpanFull(),

                                                                Forms\Components\FileUpload::make('og_image')
                                                                    ->label('تصویر Open Graph')
                                                                    ->directory('post_category_attachments/og')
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
                                                                    ->directory('post_category_attachments/twitter')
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
                                                                Forms\Components\TextInput::make('canonical_url')
                                                                    ->label('آدرس کانونیکال')
                                                                    ->maxLength(500)
                                                                    ->url()
                                                                    ->helperText('آدرس URL اصلی این دسته‌بندی (در صورت داشتن چند URL)')
                                                                    ->columnSpanFull(),

                                                                Forms\Components\Toggle::make('robots_index')
                                                                    ->label('ایندکس توسط ربات‌ها')
                                                                    ->default(true)
                                                                    ->inline(false)
                                                                    ->helperText('آیا موتورهای جستجو این صفحه را ایندکس کنند؟'),

                                                                Forms\Components\Toggle::make('robots_follow')
                                                                    ->label('دنبال کردن لینک‌ها توسط ربات‌ها')
                                                                    ->default(true)
                                                                    ->inline(false)
                                                                    ->helperText('آیا موتورهای جستجو لینک‌های این صفحه را دنبال کنند؟'),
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
                                Section::make('تنظیمات عمومی')
                                    ->schema([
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

                                        Forms\Components\Toggle::make('is_active')
                                            ->label('فعال')
                                            ->default(true)
                                            ->inline(false)
                                            ->helperText('آیا این دسته‌بندی فعال باشد؟'),
                                    ])
                                    ->columns(1),




                                Section::make('تصاویر')
                                    ->schema([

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

                Tables\Columns\ImageColumn::make('image')
                    ->label('تصویر')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-category.png'))
                    ->toggleable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('نام')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->slug)
                    ->limit(50),

                Tables\Columns\TextColumn::make('parent.name')
                    ->label('دسته‌بندی والد')
                    ->searchable()
                    ->badge()
                    ->color('info')
                    ->default('—')
                    ->limit(30),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('وضعیت')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),

                Tables\Columns\TextColumn::make('posts_count')
                    ->label('تعداد مقالات')
                    ->counts('posts')
                    ->badge()
                    ->color('success')
                    ->sortable(),

                Tables\Columns\TextColumn::make('order')
                    ->label('ترتیب')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),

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

                Tables\Filters\SelectFilter::make('parent')
                    ->label('دسته‌بندی والد')
                    ->relationship('parent', 'name')
                    ->searchable()
                    ->preload()
                    ->placeholder('همه دسته‌ها'),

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
                    Actions\RestoreAction::make(),
                ])
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                    Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('order', 'asc');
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
            'index' => Pages\ListPostCategories::route('/'),
            'create' => Pages\CreatePostCategory::route('/create'),
            'view' => Pages\ViewPostCategory::route('/{record}'),
            'edit' => Pages\EditPostCategory::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['parent', 'seoMeta'])
            ->withCount('posts');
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
