<?php

namespace App\Filament\Resources\ProductLabelResource\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;

class ProductsRelationManager extends RelationManager
{
    protected static string $relationship = 'products';

    protected static ?string $title = 'محصولات';

    protected static ?string $modelLabel = 'محصول';

    protected static ?string $pluralModelLabel = 'محصولات';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('نام محصول')
                    ->required()
                    ->maxLength(500),

                Forms\Components\TextInput::make('sku')
                    ->label('کد محصول')
                    ->maxLength(100)
                    ->unique(ignoreRecord: true),

                Forms\Components\TextInput::make('price')
                    ->label('قیمت')
                    ->numeric()
                    ->minValue(0)
                    ->required(),

                Forms\Components\TextInput::make('stock_quantity')
                    ->label('موجودی')
                    ->numeric()
                    ->minValue(0)
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('نام محصول')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('sku')
                    ->label('کد محصول')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('قیمت')
                    ->money('IRR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('stock_quantity')
                    ->label('موجودی')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('وضعیت')
                    ->colors([
                        'success' => 'published',
                        'warning' => 'draft',
                        'danger' => 'out_of_stock',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'published' => 'منتشر شده',
                        'draft' => 'پیش‌نویس',
                        'out_of_stock' => 'ناموجود',
                        default => $state,
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'published' => 'منتشر شده',
                        'draft' => 'پیش‌نویس',
                        'out_of_stock' => 'ناموجود',
                    ])
                    ->native(false),
            ])
            ->headerActions([
                Actions\CreateAction::make()
                    ->label('افزودن محصول'),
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
