<?php

namespace App\Filament\Resources\VendorResource\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;

class VendorFinancesRelationManager extends RelationManager
{
    protected static string $relationship = 'finances';

    protected static ?string $title = 'تراکنش‌های مالی';

    protected static ?string $modelLabel = 'تراکنش';

    protected static ?string $pluralModelLabel = 'تراکنش‌های مالی';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\Select::make('transaction_type')
                    ->label('نوع تراکنش')
                    ->options([
                        'sale' => 'فروش',
                        'commission' => 'کارمزد',
                        'settlement' => 'تسویه',
                        'debt' => 'بدهی',
                        'credit' => 'بستانکاری',
                    ])
                    ->required()
                    ->native(false),

                Forms\Components\TextInput::make('amount')
                    ->label('مبلغ')
                    ->numeric()
                    ->minValue(0)
                    ->required()
                    ->suffix('ریال'),

                Forms\Components\TextInput::make('balance')
                    ->label('موجودی')
                    ->numeric()
                    ->minValue(0)
                    ->required()
                    ->suffix('ریال'),

                Forms\Components\TextInput::make('reference_id')
                    ->label('شناسه مرجع')
                    ->numeric(),

                Forms\Components\TextInput::make('reference_type')
                    ->label('نوع مرجع')
                    ->maxLength(100),

                Forms\Components\Textarea::make('description')
                    ->label('توضیحات')
                    ->rows(3),

                Forms\Components\Select::make('status')
                    ->label('وضعیت')
                    ->options([
                        'pending' => 'در انتظار',
                        'completed' => 'تکمیل شده',
                        'cancelled' => 'لغو شده',
                    ])
                    ->default('pending')
                    ->native(false),

                Forms\Components\DatePicker::make('settlement_date')
                    ->label('تاریخ تسویه')
                    ->native(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('transaction_type')
                    ->label('نوع تراکنش')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'sale' => 'success',
                        'commission' => 'warning',
                        'settlement' => 'info',
                        'debt' => 'danger',
                        'credit' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'sale' => 'فروش',
                        'commission' => 'کارمزد',
                        'settlement' => 'تسویه',
                        'debt' => 'بدهی',
                        'credit' => 'بستانکاری',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('amount')
                    ->label('مبلغ')
                    ->money('IRR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('balance')
                    ->label('موجودی')
                    ->money('IRR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('وضعیت')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'در انتظار',
                        'completed' => 'تکمیل شده',
                        'cancelled' => 'لغو شده',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('reference_type')
                    ->label('نوع مرجع')
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('transaction_type')
                    ->label('نوع تراکنش')
                    ->options([
                        'sale' => 'فروش',
                        'commission' => 'کارمزد',
                        'settlement' => 'تسویه',
                        'debt' => 'بدهی',
                        'credit' => 'بستانکاری',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'pending' => 'در انتظار',
                        'completed' => 'تکمیل شده',
                        'cancelled' => 'لغو شده',
                    ])
                    ->native(false),
            ])
            ->headerActions([
                Actions\CreateAction::make()
                    ->label('افزودن تراکنش'),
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
