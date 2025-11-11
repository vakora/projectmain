<?php

declare(strict_types=1);

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AddressesRelationManager extends RelationManager
{
    protected static string $relationship = 'addresses';

    protected static ?string $title = 'آدرس‌های کاربر';

    protected static ?string $modelLabel = 'آدرس';

    protected static ?string $pluralModelLabel = 'آدرس‌ها';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('title')
                    ->label('عنوان آدرس')
                    ->maxLength(100)
                    ->helperText('مثال: خانه، محل کار')
                    ->columnSpan(1),

                TextInput::make('recipient_name')
                    ->label('نام گیرنده')
                    ->maxLength(255)
                    ->columnSpan(1),

                TextInput::make('recipient_phone')
                    ->label('شماره تماس گیرنده')
                    ->tel()
                    ->maxLength(20)
                    ->columnSpan(1),

                TextInput::make('postal_code')
                    ->label('کد پستی')
                    ->maxLength(10)
                    ->columnSpan(1),

                Select::make('province_id')
                    ->label('استان')
                    ->relationship('province', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpan(1),

                Select::make('city_id')
                    ->label('شهر')
                    ->relationship('city', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpan(1),

                Textarea::make('address')
                    ->label('آدرس کامل')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),

                TextInput::make('latitude')
                    ->label('عرض جغرافیایی (Latitude)')
                    ->numeric()
                    ->columnSpan(1),

                TextInput::make('longitude')
                    ->label('طول جغرافیایی (Longitude)')
                    ->numeric()
                    ->columnSpan(1),

                Toggle::make('is_default')
                    ->label('آدرس پیش‌فرض')
                    ->helperText('فقط یک آدرس می‌تواند پیش‌فرض باشد.')
                    ->inline(false)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->label('عنوان')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('province.name')
                    ->label('استان')
                    ->sortable(),

                TextColumn::make('city.name')
                    ->label('شهر')
                    ->sortable(),

                TextColumn::make('address')
                    ->label('آدرس')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->address),

                TextColumn::make('postal_code')
                    ->label('کد پستی')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('is_default')
                    ->label('پیش‌فرض')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_default')
                    ->label('آدرس پیش‌فرض'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('افزودن آدرس'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
