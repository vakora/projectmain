<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\UserAddress;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Schemas\Schema;

class BillingAddressRelationManager extends RelationManager
{
    protected static string $relationship = 'billingAddress';

    protected static ?string $recordTitleAttribute = 'address';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('کاربر')
                    ->helperText('انتخاب کاربر صاحب آدرس'),
                Forms\Components\TextInput::make('first_name')
                    ->required()
                    ->maxLength(255)
                    ->label('نام'),
                Forms\Components\TextInput::make('last_name')
                    ->required()
                    ->maxLength(255)
                    ->label('نام خانوادگی'),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->required()
                    ->maxLength(20)
                    ->label('شماره تلفن'),
                Forms\Components\TextInput::make('address')
                    ->required()
                    ->maxLength(255)
                    ->label('آدرس کامل'),
                Forms\Components\Select::make('province_id')
                    ->relationship('province', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('استان')
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set, $state) => $set('city_id', null)),
                Forms\Components\Select::make('city_id')
                    ->relationship('city', 'name', fn (Builder $query, callable $get) => $query->where('province_id', $get('province_id')))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('شهر')
                    ->reactive(),
                Forms\Components\TextInput::make('postal_code')
                    ->maxLength(10)
                    ->label('کد پستی'),
                Forms\Components\Textarea::make('notes')
                    ->maxLength(65535)
                    ->rows(2)
                    ->label('یادداشت آدرس'),
                Forms\Components\Toggle::make('is_default')
                    ->required()
                    ->default(false)
                    ->label('آدرس پیشفرض'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('address')
            ->columns([
                Tables\Columns\TextColumn::make('user.email')
                    ->searchable()
                    ->sortable()
                    ->label('کاربر')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('نام کامل')
                    ->getStateUsing(fn (UserAddress $record) => $record->first_name . ' ' . $record->last_name)
                    ->searchable(['first_name', 'last_name'])
                    ->sortable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable()
                    ->sortable()
                    ->label('شماره تلفن')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('address')
                    ->searchable()
                    ->sortable()
                    ->label('آدرس')
                    ->wrap(),
                Tables\Columns\TextColumn::make('province.name')
                    ->searchable()
                    ->sortable()
                    ->label('استان')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('city.name')
                    ->searchable()
                    ->sortable()
                    ->label('شهر')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('postal_code')
                    ->searchable()
                    ->toggleable()
                    ->label('کد پستی'),
                Tables\Columns\IconColumn::make('is_default')
                    ->boolean()
                    ->sortable()
                    ->label('پیشفرض'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('تاریخ ایجاد'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('تاریخ ویرایش'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Typically, you wouldn't create a new address directly from here,
                // but rather associate an existing one.
                // If creation is needed, it can be added.
                // Tables\Actions\CreateAction::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
