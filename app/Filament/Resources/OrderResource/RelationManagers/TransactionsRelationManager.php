<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\Transaction;
use Filament\Schemas\Schema;
use Filament\Actions;

class TransactionsRelationManager extends RelationManager
{
    protected static string $relationship = 'transactions';

    protected static ?string $recordTitleAttribute = 'transaction_id';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\Select::make('transaction_type')
                    ->options([
                        'payment' => 'پرداخت',
                        'refund' => 'استرداد',
                        'credit' => 'اعتبار',
                        'debit' => 'بدهی',
                        'penalty' => 'جریمه',
                        'discount' => 'تخفیف',
                        'shipping_cost' => 'هزینه ارسال',
                        'other' => 'سایر',
                    ])
                    ->required()
                    ->native(false)
                    ->label('نوع تراکنش'),

                Forms\Components\TextInput::make('transaction_id')
                    ->maxLength(255)
                    ->label('ID تراکنش (اختیاری)')
                    ->helperText('ID تراکنش در درگاه پرداخت یا سیستم'),

                Forms\Components\Select::make('payment_method')
                    ->options([
                        'online' => 'آنلاین',
                        'bank_transfer' => 'واریز بانکی',
                        'cash' => 'نقدی',
                        'wallet' => 'کیف پول',
                        'installment' => 'اقساط',
                        'other' => 'سایر',
                    ])
                    ->required()
                    ->native(false)
                    ->label('روش پرداخت'),

                Forms\Components\TextInput::make('amount')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->prefix('﷼')
                    ->label('مبلغ تراکنش'),

                Forms\Components\Toggle::make('is_successful')
                    ->required()
                    ->default(true)
                    ->label('موفق بودن تراکنش'),

                Forms\Components\Textarea::make('failure_reason')
                    ->maxLength(65535)
                    ->rows(2)
                    ->label('دلیل عدم موفقیت')
                    ->visible(fn (callable $get) => !$get('is_successful')),

                Forms\Components\Textarea::make('description')
                    ->maxLength(65535)
                    ->rows(2)
                    ->label('توضیحات تراکنش'),

                Forms\Components\DatePicker::make('transaction_date')
                    ->required()
                    ->default(now())
                    ->label('تاریخ تراکنش'),

                Forms\Components\TextInput::make('reference_number')
                    ->maxLength(255)
                    ->label('شماره مرجع'),

                Forms\Components\Textarea::make('gateway_response')
                    ->maxLength(65535)
                    ->rows(3)
                    ->label('پاسخ درگاه پرداخت')
                    ->helperText('خروجی خام از درگاه پرداخت'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('transaction_id')
            ->columns([
                Tables\Columns\BadgeColumn::make('transaction_type')
                    ->colors([
                        'success' => 'payment',
                        'info' => 'refund',
                        'warning' => 'credit',
                        'danger' => 'debit',
                        'secondary' => 'penalty',
                        'primary' => 'discount',
                        'gray' => 'shipping_cost',
                        'purple' => 'other',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'payment' => 'پرداخت',
                        'refund' => 'استرداد',
                        'credit' => 'اعتبار',
                        'debit' => 'بدهی',
                        'penalty' => 'جریمه',
                        'discount' => 'تخفیف',
                        'shipping_cost' => 'هزینه ارسال',
                        'other' => 'سایر',
                        default => $state,
                    })
                    ->label('نوع تراکنش')
                    ->sortable(),

                Tables\Columns\TextColumn::make('transaction_id')
                    ->searchable()
                    ->sortable()
                    ->label('ID تراکنش')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\BadgeColumn::make('payment_method')
                    ->colors([
                        'primary' => 'online',
                        'info' => 'bank_transfer',
                        'success' => 'cash',
                        'warning' => 'wallet',
                        'secondary' => 'installment',
                        'gray' => 'other',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'online' => 'آنلاین',
                        'bank_transfer' => 'واریز بانکی',
                        'cash' => 'نقدی',
                        'wallet' => 'کیف پول',
                        'installment' => 'اقساط',
                        'other' => 'سایر',
                        default => $state,
                    })
                    ->label('روش پرداخت')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('amount')
                    ->money('IRR')
                    ->sortable()
                    ->label('مبلغ'),

                Tables\Columns\IconColumn::make('is_successful')
                    ->boolean()
                    ->sortable()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->label('موفق'),

                Tables\Columns\TextColumn::make('reference_number')
                    ->searchable()
                    ->sortable()
                    ->label('شماره مرجع')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('transaction_date')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->label('تاریخ تراکنش'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('تاریخ ثبت'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('تاریخ ویرایش'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('transaction_type')
                    ->label('نوع تراکنش')
                    ->options([
                        'payment' => 'پرداخت',
                        'refund' => 'استرداد',
                        'credit' => 'اعتبار',
                        'debit' => 'بدهی',
                        'penalty' => 'جریمه',
                        'discount' => 'تخفیف',
                        'shipping_cost' => 'هزینه ارسال',
                        'other' => 'سایر',
                    ])
                    ->multiple(),

                Tables\Filters\SelectFilter::make('payment_method')
                    ->label('روش پرداخت')
                    ->options([
                        'online' => 'آنلاین',
                        'bank_transfer' => 'واریز بانکی',
                        'cash' => 'نقدی',
                        'wallet' => 'کیف پول',
                        'installment' => 'اقساط',
                        'other' => 'سایر',
                    ])
                    ->multiple(),

                Tables\Filters\TernaryFilter::make('is_successful')
                    ->label('وضعیت تراکنش')
                    ->placeholder('همه')
                    ->trueLabel('موفق')
                    ->falseLabel('ناموفق')
                    ->queries(
                        true: fn (Builder $query) => $query->where('is_successful', true),
                        false: fn (Builder $query) => $query->where('is_successful', false),
                    ),

                Tables\Filters\Filter::make('transaction_date')
                    ->form([
                        Forms\Components\DatePicker::make('transaction_from')
                            ->label('از تاریخ'),
                        Forms\Components\DatePicker::make('transaction_until')
                            ->label('تا تاریخ'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['transaction_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('transaction_date', '>=', $date),
                            )
                            ->when(
                                $data['transaction_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('transaction_date', '<=', $date),
                            );
                    }),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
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
            ->defaultSort('transaction_date', 'desc');
    }
}
