<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RedirectResource\Pages;
use App\Filament\Resources\RedirectResource\RelationManagers;
use App\Models\Redirect;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use Illuminate\Database\Eloquent\Builder;

class RedirectResource extends Resource
{
    protected static ?string $model = Redirect::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-arrow-path';
    }

    protected static ?string $navigationLabel = 'ریدایرکت‌ها';

    protected static ?string $modelLabel = 'ریدایرکت';

    protected static ?string $pluralModelLabel = 'ریدایرکت‌ها';

    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت سئو';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\Section::make('اطلاعات ریدایرکت')
                    ->schema([
                        Forms\Components\TextInput::make('old_url')
                            ->label('آدرس قدیمی')
                            ->required()
                            ->maxLength(500)
                            ->url()
                            ->helperText('آدرس URL که باید ریدایرکت شود')
                            ->validationMessages([
                                'required' => 'آدرس قدیمی الزامی است.',
                                'url' => 'فرمت آدرس قدیمی صحیح نیست.',
                            ]),

                        Forms\Components\TextInput::make('new_url')
                            ->label('آدرس جدید')
                            ->required()
                            ->maxLength(500)
                            ->url()
                            ->helperText('آدرس URL جدید برای ریدایرکت')
                            ->validationMessages([
                                'required' => 'آدرس جدید الزامی است.',
                                'url' => 'فرمت آدرس جدید صحیح نیست.',
                            ]),

                        Forms\Components\Select::make('redirect_code')
                            ->label('کد ریدایرکت')
                            ->options([
                                '301' => '301 - جابجایی دائم',
                                '302' => '302 - جابجایی موقت',
                                '307' => '307 - جابجایی موقت',
                            ])
                            ->default('301')
                            ->required()
                            ->native(false)
                            ->validationMessages([
                                'required' => 'انتخاب کد ریدایرکت الزامی است.',
                            ]),

                        Forms\Components\Toggle::make('is_active')
                            ->label('فعال')
                            ->default(true)
                            ->helperText('آیا این ریدایرکت فعال باشد؟')
                            ->inline(false),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('old_url')
                    ->label('آدرس قدیمی')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('new_url')
                    ->label('آدرس جدید')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('redirect_code')
                    ->label('کد')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        '301' => 'success',
                        '302' => 'warning',
                        '307' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('وضعیت')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('hit_count')
                    ->label('تعداد استفاده')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('last_used_at')
                    ->label('آخرین استفاده')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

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

                Tables\Filters\SelectFilter::make('redirect_code')
                    ->label('کد ریدایرکت')
                    ->options([
                        '301' => '301 - جابجایی دائم',
                        '302' => '302 - جابجایی موقت',
                        '307' => '307 - جابجایی موقت',
                    ]),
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
            // No relations for Redirect model
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRedirects::route('/'),
            'create' => Pages\CreateRedirect::route('/create'),
            'view' => Pages\ViewRedirect::route('/{record}'),
            'edit' => Pages\EditRedirect::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }
}
