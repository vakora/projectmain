<?php

namespace App\Filament\Resources\VendorResource\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;

class VendorWorkingPlacesRelationManager extends RelationManager
{
    protected static string $relationship = 'workingPlaces';

    protected static ?string $title = 'محل‌های کار';

    protected static ?string $modelLabel = 'محل کار';

    protected static ?string $pluralModelLabel = 'محل‌های کار';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('نام محل کار')
                    ->maxLength(255)
                    ->required(),

                Forms\Components\Select::make('province_id')
                    ->label('استان')
                    ->relationship('province', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\Select::make('city_id')
                    ->label('شهر')
                    ->relationship('city', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\Textarea::make('address')
                    ->label('آدرس')
                    ->rows(3)
                    ->required(),

                Forms\Components\TextInput::make('postal_code')
                    ->label('کد پستی')
                    ->maxLength(10),

                Forms\Components\TextInput::make('phone')
                    ->label('تلفن')
                    ->tel()
                    ->maxLength(20),

                Forms\Components\Toggle::make('is_main')
                    ->label('محل اصلی'),

                Forms\Components\TextInput::make('latitude')
                    ->label('عرض جغرافیایی')
                    ->numeric()
                    ->helperText('مختصات جغرافیایی محل کار'),

                Forms\Components\TextInput::make('longitude')
                    ->label('طول جغرافیایی')
                    ->numeric()
                    ->helperText('مختصات جغرافیایی محل کار'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('نام')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('province.name')
                    ->label('استان')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('city.name')
                    ->label('شهر')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('address')
                    ->label('آدرس')
                    ->limit(50),

                Tables\Columns\TextColumn::make('postal_code')
                    ->label('کد پستی')
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('تلفن')
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_main')
                    ->label('محل اصلی')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_main')
                    ->label('محل اصلی')
                    ->placeholder('همه')
                    ->trueLabel('فقط اصلی')
                    ->falseLabel('غیر اصلی'),
            ])
            ->headerActions([
                Actions\CreateAction::make()
                    ->label('افزودن محل کار'),
            ])
            ->recordActions([
                Actions\EditAction::make()
                    ->label('ویرایش'),
                Actions\DeleteAction::make()
                    ->label('حذف'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->label('حذف انتخاب شده‌ها'),
                ]),
            ]);
    }
}
