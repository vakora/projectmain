<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\InstallmentOrder;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Schemas\Schema;

class InstallmentOrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'installmentOrders';

    protected static ?string $recordTitleAttribute = 'installment_plan_name';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\Select::make('installment_plan_id')
                    ->relationship('installmentPlan', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('پلن اقساطی')
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set, $state) => $set(
                        'monthly_payment_amount',
                        $state ? \App\Models\InstallmentPlan::find($state)->monthly_payment_amount : null
                    )),

                Forms\Components\TextInput::make('installment_plan_name')
                    ->required()
                    ->maxLength(255)
                    ->label('نام پلن اقساطی')
                    ->dehydrated()
                    ->disabled(),

                Forms\Components\TextInput::make('total_amount')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->prefix('﷼')
                    ->label('مکل کل اقساطی')
                    ->dehydrated()
                    ->disabled(),

                Forms\Components\TextInput::make('down_payment_amount')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->prefix('﷼')
                    ->label('پیش پرداخت')
                    ->dehydrated()
                    ->disabled(),

                Forms\Components\TextInput::make('monthly_payment_amount')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->prefix('﷼')
                    ->label('مبلغ قسط')
                    ->dehydrated()
                    ->disabled(),

                Forms\Components\TextInput::make('number_of_installments')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->label('تعداد اقساط')
                    ->dehydrated()
                    ->disabled(),

                Forms\Components\DatePicker::make('start_date')
                    ->required()
                    ->label('تاریخ شروع'),

                Forms\Components\DatePicker::make('end_date')
                    ->required()
                    ->label('تاریخ پایان'),

                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'در انتظار تایید',
                        'active' => 'فعال',
                        'paused' => 'موقتا متوقف شده',
                        'completed' => 'تکمیل شده',
                        'defaulted' => 'مغایرت در پرداخت',
                        'cancelled' => 'لغو شده',
                    ])
                    ->required()
                    ->native(false)
                    ->label('وضعیت'),

                Forms\Components\Textarea::make('notes')
                    ->maxLength(65535)
                    ->rows(2)
                    ->label('یادداشت'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('installment_plan_name')
            ->columns([
                Tables\Columns\TextColumn::make('installment_plan.name')
                    ->searchable()
                    ->sortable()
                    ->label('نام پلن اقساطی')
                    ->limit(50),

                Tables\Columns\TextColumn::make('total_amount')
                    ->money('IRR')
                    ->sortable()
                    ->label('مبلغ کل اقساطی'),

                Tables\Columns\TextColumn::make('down_payment_amount')
                    ->money('IRR')
                    ->sortable()
                    ->label('پیش پرداخت'),

                Tables\Columns\TextColumn::make('monthly_payment_amount')
                    ->money('IRR')
                    ->sortable()
                    ->label('مبلغ قسط'),

                Tables\Columns\TextColumn::make('number_of_installments')
                    ->numeric()
                    ->sortable()
                    ->label('تعداد اقساط'),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'active',
                        'secondary' => 'paused',
                        'info' => 'completed',
                        'danger' => 'defaulted',
                        'gray' => 'cancelled',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'در انتظار تایید',
                        'active' => 'فعال',
                        'paused' => 'موقتا متوقف شده',
                        'completed' => 'تکمیل شده',
                        'defaulted' => 'مغایرت در پرداخت',
                        'cancelled' => 'لغو شده',
                        default => $state,
                    })
                    ->label('وضعیت')
                    ->sortable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->dateTime('Y/m/d')
                    ->sortable()
                    ->label('تاریخ شروع'),

                Tables\Columns\TextColumn::make('end_date')
                    ->dateTime('Y/m/d')
                    ->sortable()
                    ->label('تاریخ پایان'),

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
                Tables\Filters\SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'pending' => 'در انتظار تایید',
                        'active' => 'فعال',
                        'paused' => 'موقتا متوقف شده',
                        'completed' => 'تکمیل شده',
                        'defaulted' => 'مغایرت در پرداخت',
                        'cancelled' => 'لغو شده',
                    ])
                    ->multiple(),

                Tables\Filters\Filter::make('date_range')
                    ->form([
                        Forms\Components\DatePicker::make('start_from')
                            ->label('از تاریخ شروع'),
                        Forms\Components\DatePicker::make('start_until')
                            ->label('تا تاریخ شروع'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['start_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('start_date', '>=', $date),
                            )
                            ->when(
                                $data['start_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('start_date', '<=', $date),
                            );
                    }),
            ])
            ->headerActions([
                CreateAction::make(),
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
