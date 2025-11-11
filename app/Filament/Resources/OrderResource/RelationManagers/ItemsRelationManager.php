<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Models\OrderItem;
use Filament\Actions;
use Filament\Schemas\Schema;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $recordTitleAttribute = 'product.name';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'name')
                    ->searchable(['name', 'sku'])
                    ->preload()
                    ->required()
                    ->label('محصول')
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set, $state) => $set('unit_price', null)),

                Forms\Components\Select::make('product_variant_id')
                    ->label('ویژگی محصول')
                    ->relationship(
                        'productVariant',
                        'sku',
                        fn (Builder $query, callable $get) => $query->where('product_id', $get('product_id'))
                    )
                    ->searchable()
                    ->preload()
                    ->visible(fn (callable $get) => $get('product_id') !== null)
                    ->helperText('انتخاب ویژگی محصول مانند رنگ، سایز و...'),

                Forms\Components\TextInput::make('sku')
                    ->maxLength(255)
                    ->label('SKU')
                    ->dehydrated()
                    ->disabled()
                    ->hidden(fn (callable $get) => $get('product_variant_id') !== null),

                Forms\Components\TextInput::make('quantity')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->default(1)
                    ->label('تعداد'),

                Forms\Components\TextInput::make('unit_price')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->prefix('﷼')
                    ->label('قیمت واحد')
                    ->helperText('قیمت واحد محصول در زمان سفارش')
                    ->dehydrated()
                    ->disabled(fn (callable $get) => $get('product_id') && $get('product_variant_id')),

                Forms\Components\TextInput::make('total_price')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->prefix('﷼')
                    ->label('قیمت کل')
                    ->dehydrated()
                    ->disabled()
                    ->formatStateUsing(fn ($get, $set, $state, $record) => $record ? $record->total_price : ($get('quantity') * $get('unit_price')))
                    ->reactive()
                    ->afterStateHydrated(fn ($get, $set, $state, $record) => $set('total_price', $record ? $record->total_price : ($get('quantity') * $get('unit_price')))),

                Forms\Components\Textarea::make('notes')
                    ->maxLength(65535)
                    ->rows(2)
                    ->label('یادداشت آیتم'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product.name')
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->searchable()
                    ->sortable()
                    ->label('محصول')
                    ->limit(50)
                    ->description(fn (OrderItem $record): ?string => $record->product?->sku)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('productVariant.sku')
                    ->searchable()
                    ->sortable()
                    ->label('ویژگی محصول')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('sku')
                    ->searchable()
                    ->sortable()
                    ->label('SKU')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('quantity')
                    ->numeric()
                    ->sortable()
                    ->label('تعداد')
                    ->badge(),

                Tables\Columns\TextColumn::make('unit_price')
                    ->money('IRR')
                    ->sortable()
                    ->label('قیمت واحد'),

                Tables\Columns\TextColumn::make('total_price')
                    ->money('IRR')
                    ->sortable()
                    ->label('قیمت کل')
                    ->weight('bold'),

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
                // Order items are typically created when the order is created or updated.
                // Direct creation from here might not be standard practice.
                // Tables\Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'asc');
    }
}
