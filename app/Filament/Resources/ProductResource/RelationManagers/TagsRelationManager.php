<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProductResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Models\ProductTag;
use Filament\Schemas\Schema;
use Filament\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Set;

/**
 * ========================================
 * PRODUCT TAGS RELATION MANAGER
 * ========================================
 *
 * Manages many-to-many relationship between Product and ProductTag
 *
 */
class TagsRelationManager extends RelationManager
{
    protected static string $relationship = 'tags';

    protected static ?string $title = 'تگ‌های محصول';

    protected static ?string $modelLabel = 'تگ';

    protected static ?string $pluralModelLabel = 'تگ‌ها';


    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-tag';
    }
    /**
     * ========================================
     * FORM SCHEMA (for attach/create modal)
     * ========================================
     */
    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\Select::make('product_tag_id')
                    ->label('انتخاب تگ')
                    ->relationship(
                        name: 'tags',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) => $query->active()->ordered()
                    )
                    ->searchable()
                    ->preload()
                    ->required()
                    ->createOptionForm([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('نام تگ')
                                    ->required()
                                    ->maxLength(100)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, ?string $state) {
                                        if (!empty($state)) {
                                            $set('slug', \Illuminate\Support\Str::slug($state));
                                        }
                                    }),

                                Forms\Components\TextInput::make('slug')
                                    ->label('نامک (Slug)')
                                    ->required()
                                    ->unique(ProductTag::class, 'slug')
                                    ->maxLength(100)
                                    ->helperText('به صورت خودکار از نام تولید می‌شود'),

                                Forms\Components\Textarea::make('content')
                                    ->label('توضیحات')
                                    ->rows(3)
                                    ->maxLength(500)
                                    ->columnSpanFull(),

                                Forms\Components\FileUpload::make('image')
                                    ->label('تصویر')
                                    ->image()
                                    ->directory('product-tags')
                                    ->maxSize(2048)
                                    ->imageEditor()
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('order')
                                    ->label('ترتیب نمایش')
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0),

                                Forms\Components\Toggle::make('is_active')
                                    ->label('وضعیت')
                                    ->default(true)
                                    ->inline(false),
                            ]),
                    ])
                    ->createOptionUsing(function (array $data): int {
                        $tag = ProductTag::create($data);
                        return $tag->id;
                    }),
            ]);
    }

    /**
     * ========================================
     * TABLE SCHEMA
     * ========================================
     */
    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('نام تگ')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record) => $record->slug),

                Tables\Columns\ImageColumn::make('image')
                    ->label('تصویر')
                    ->circular()
                    ->defaultImageUrl(url('/images/placeholder-tag.png'))
                    ->toggleable(),

                Tables\Columns\TextColumn::make('content')
                    ->label('توضیحات')
                    ->limit(50)
                    ->wrap()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('products_count')
                    ->label('تعداد محصولات')
                    ->counts('products')
                    ->badge()
                    ->color('info')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('وضعیت')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->sortable(),

                Tables\Columns\TextColumn::make('order')
                    ->label('ترتیب')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('وضعیت')
                    ->placeholder('همه')
                    ->trueLabel('فعال')
                    ->falseLabel('غیرفعال'),
            ])
            ->headerActions([
                Actions\AttachAction::make()
                    ->label('افزودن تگ')
                    ->color('primary')
                    ->icon('heroicon-o-plus')
                    ->preloadRecordSelect()
                    ->recordSelectSearchColumns(['name', 'slug'])
                    ->recordSelectOptionsQuery(fn (Builder $query) => $query->active()->ordered())
                    ->modalHeading('افزودن تگ به محصول')
                    ->modalSubmitActionLabel('افزودن')
                    ->modalWidth('md')
                    ->successNotificationTitle('تگ با موفقیت اضافه شد'),

                Actions\CreateAction::make()
                    ->label('ایجاد تگ جدید')
                    ->color('success')
                    ->icon('heroicon-o-plus-circle')
                    ->modalHeading('ایجاد تگ جدید')
                    ->modalSubmitActionLabel('ایجاد')
                    ->modalWidth('lg')
                    ->successNotificationTitle('تگ جدید با موفقیت ایجاد شد'),
            ])
            ->recordActions([
                Actions\DetachAction::make()
                    ->label('حذف')
                    ->color('danger')
                    ->icon('heroicon-o-trash')
                    ->requiresConfirmation()
                    ->modalHeading('حذف تگ از محصول')
                    ->modalDescription('آیا مطمئن هستید که می‌خواهید این تگ را از محصول حذف کنید؟')
                    ->modalSubmitActionLabel('حذف')
                    ->successNotificationTitle('تگ با موفقیت حذف شد'),

                Actions\Action::make('view')
                    ->label('مشاهده')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->url(fn ($record) => route('filament.admin.resources.product-tags.view', ['record' => $record->id]))
                    ->openUrlInNewTab(),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DetachBulkAction::make()
                        ->label('حذف انتخاب شده‌ها')
                        ->color('danger')
                        ->icon('heroicon-o-trash')
                        ->requiresConfirmation()
                        ->modalHeading('حذف تگ‌های انتخاب شده')
                        ->modalDescription('آیا مطمئن هستید که می‌خواهید تگ‌های انتخاب شده را از محصول حذف کنید؟')
                        ->modalSubmitActionLabel('حذف')
                        ->successNotificationTitle('تگ‌ها با موفقیت حذف شدند'),
                ]),
            ])
            ->defaultSort('order', 'asc')
            ->emptyStateHeading('هیچ تگی یافت نشد')
            ->emptyStateDescription('برای افزودن تگ به این محصول، از دکمه بالا استفاده کنید.')
            ->emptyStateIcon('heroicon-o-tag')
            ->emptyStateActions([
                Actions\AttachAction::make()
                    ->label('افزودن اولین تگ')
                    ->color('primary')
                    ->icon('heroicon-o-plus'),
            ]);
    }

    /**
     * ========================================
     * QUERY CUSTOMIZATION
     * ========================================
     */
    public function isReadOnly(): bool
    {
        return false;
    }

    /**
     * Get the relationship query
     */
    protected function getTableQuery(): Builder
    {
        return parent::getTableQuery()
            ->withCount('products')
            ->orderBy('order')
            ->orderBy('name');
    }
}
