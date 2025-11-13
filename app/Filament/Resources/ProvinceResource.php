<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProvinceResource\Pages;
use App\Filament\Resources\ProvinceResource\RelationManagers;
use App\Models\Province;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use Filament\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class ProvinceResource extends Resource
{
    protected static ?string $model = Province::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-map';
    }

    protected static ?string $navigationLabel = 'استان‌ها';

    protected static ?string $modelLabel = 'استان';

    protected static ?string $pluralModelLabel = 'استان‌ها';

    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت فروشگاه';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Section::make('اطلاعات استان')
                    ->columnSpan('full')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('نام استان')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $state, Set $set, Get $get) {
                                // Auto-generate slug from title
                                if (!empty($state)) {
                                    $set('slug', \makePersianSlug($state));
                                }
                            })
                            ->validationMessages([
                                'required' => 'نام استان الزامی است.',
                            ]),

                        Forms\Components\TextInput::make('slug')
                            ->label('نامک')
                            ->required()
                            ->unique(table: Province::class, ignoreRecord: true)
                            ->maxLength(255)
                            ->helperText('فقط حروف انگلیسی کوچک، اعداد و خط تیره مجاز است')
                            ->validationMessages([
                                'required' => 'نامک الزامی است.',
                                'unique' => 'نامک قبلاً ثبت شده است.',
                                'regex' => 'فرمت نامک صحیح نیست.',
                            ])->prefix("تولید خودکار نامک")
                            ->suffixAction(
                                Action::make('generateSlug')
                                    ->icon('heroicon-m-arrow-path')
                                    ->tooltip('Generate slug from title')
                                    ->action(function (Get $get, Set $set) {
                                        $title = $get('title');
                                        if (!empty($title)) {
                                            // Use the static method to generate a Persian-friendly slug
                                            $set('slug', \makePersianSlug($title));
                                        }
                                    })
                            )
                            ->afterStateUpdated(function ($state, Set $set, ?string $operation = null) {
                                // Check if state is not null before trying to use it
                                if ($state !== null) {
                                    // Use a Persian-friendly slug generator
                                    $set('slug', \makePersianSlug($state));
                                }
                            }),

                        Forms\Components\TextInput::make('code')
                            ->label('کد')
                            ->maxLength(10)
                            ->helperText('کد استان (اختیاری)'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('فعال')
                            ->default(true)
                            ->helperText('آیا این استان فعال باشد؟')
                            ->inline(false),
                    ])
                    ->columns(2),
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
                    ->label('نام استان')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('slug')
                    ->label('نامک')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('code')
                    ->label('کد')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('وضعیت')
                    ->boolean()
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
                    ->placeholder('همه'),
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
            ->defaultSort('name', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\CitiesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProvinces::route('/'),
            'create' => Pages\CreateProvince::route('/create'),
            'view' => Pages\ViewProvince::route('/{record}'),
            'edit' => Pages\EditProvince::route('/{record}/edit'),
        ];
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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }
}
