<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\Vendor;
use Filament\Actions;
use Filament\Schemas\Schema;

class VendorRelationManager extends RelationManager
{
    protected static string $relationship = 'vendor';

    protected static ?string $recordTitleAttribute = 'shop_name';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('shop_name')
                    ->required()
                    ->maxLength(255)
                    ->label('نام فروشگاه'),
                Forms\Components\TextInput::make('brand_name')
                    ->maxLength(255)
                    ->label('نام برند'),
                Forms\Components\Textarea::make('description')
                    ->maxLength(65535)
                    ->rows(3)
                    ->label('توضیحات'),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->maxLength(20)
                    ->label('شماره تلفن'),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->maxLength(255)
                    ->label('ایمیل'),
                Forms\Components\Toggle::make('is_active')
                    ->required()
                    ->default(true)
                    ->label('فعال'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('shop_name')
            ->columns([
                Tables\Columns\TextColumn::make('shop_name')
                    ->searchable()
                    ->sortable()
                    ->label('نام فروشگاه'),
                Tables\Columns\TextColumn::make('brand_name')
                    ->searchable()
                    ->toggleable()
                    ->label('نام برند'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable()
                    ->label('فعال'),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable()
                    ->toggleable()
                    ->label('شماره تلفن'),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->toggleable()
                    ->label('ایمیل'),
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
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
