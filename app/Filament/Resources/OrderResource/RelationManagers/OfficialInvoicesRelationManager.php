<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Schemas\Schema;

class OfficialInvoicesRelationManager extends RelationManager
{
    protected static string $relationship = 'officialInvoices';

    protected static ?string $recordTitleAttribute = 'invoice_number';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('invoice_number')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->label('شماره فاکتور رسمی')
                    ->helperText('شماره منحصر به فاکتور رسمی'),

                Forms\Components\Select::make('invoice_type')
                    ->options([
                        'commercial' => 'فاکتور تجاری',
                        'official' => 'رسید رسمی',
                        'tax' => 'فاکتور مالیاتی',
                        'other' => 'سایر',
                    ])
                    ->required()
                    ->native(false)
                    ->label('نوع فاکتور'),

                Forms\Components\DatePicker::make('issue_date')
                    ->required()
                    ->label('تاریخ صدور'),

                Forms\Components\DatePicker::make('due_date')
                    ->nullable()
                    ->label('تاریخ سررسید'),

                Forms\Components\TextInput::make('amount')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->prefix('﷼')
                    ->label('مبلغ فاکتور'),

                Forms\Components\TextInput::make('tax_amount')
                    ->numeric()
                    ->minValue(0)
                    ->prefix('﷼')
                    ->default(0)
                    ->label('مبلغ مالیات'),

                Forms\Components\TextInput::make('discount_amount')
                    ->numeric()
                    ->minValue(0)
                    ->prefix('﷼')
                    ->default(0)
                    ->label('مبلغ تخفیف'),

                Forms\Components\Toggle::make('is_paid')
                    ->required()
                    ->default(false)
                    ->label('پرداخت شده'),

                Forms\Components\DatePicker::make('paid_at')
                    ->nullable()
                    ->label('تاریخ پرداخت')
                    ->visible(fn (callable $get) => $get('is_paid')),

                Forms\Components\Select::make('payment_method')
                    ->options([
                        'online' => 'آنلاین',
                        'bank_transfer' => 'واریز بانکی',
                        'cash' => 'نقدی',
                        'other' => 'سایر',
                    ])
                    ->required()
                    ->native(false)
                    ->label('روش پرداخت')
                    ->visible(fn (callable $get) => $get('is_paid')),

                Forms\Components\Textarea::make('notes')
                    ->maxLength(65535)
                    ->rows(3)
                    ->label('یادداشت فاکتور'),

                Forms\Components\Toggle::make('is_sent')
                    ->required()
                    ->default(false)
                    ->label('ارسال شده به مشتری'),

                Forms\Components\DatePicker::make('sent_at')
                    ->nullable()
                    ->label('تاریخ ارسال')
                    ->visible(fn (callable $get) => $get('is_sent')),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('invoice_number')
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->searchable()
                    ->sortable()
                    ->label('شماره فاکتور')
                    ->copyable()
                    ->copyMessage('شماره کپی شد!')
                    ->copyMessageDuration(1500),

                Tables\Columns\BadgeColumn::make('invoice_type')
                    ->colors([
                        'primary' => 'commercial',
                        'success' => 'official',
                        'warning' => 'tax',
                        'secondary' => 'other',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'commercial' => 'فاکتور تجاری',
                        'official' => 'رسید رسمی',
                        'tax' => 'فاکتور مالیاتی',
                        'other' => 'سایر',
                        default => $state,
                    })
                    ->label('نوع فاکتور')
                    ->sortable(),

                Tables\Columns\TextColumn::make('amount')
                    ->money('IRR')
                    ->sortable()
                    ->label('مبلغ فاکتور'),

                Tables\Columns\TextColumn::make('tax_amount')
                    ->money('IRR')
                    ->sortable()
                    ->label('مالیات')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('discount_amount')
                    ->money('IRR')
                    ->sortable()
                    ->label('تخفیف')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('is_paid')
                    ->boolean()
                    ->sortable()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->label('پرداخت شده'),

                Tables\Columns\IconColumn::make('is_sent')
                    ->boolean()
                    ->sortable()
                    ->trueIcon('heroicon-o-paper-airplane')
                    ->falseIcon('heroicon-o-envelope')
                    ->trueColor('primary')
                    ->falseColor('secondary')
                    ->label('ارسال شده'),

                Tables\Columns\TextColumn::make('issue_date')
                    ->dateTime('Y/m/d')
                    ->sortable()
                    ->label('تاریخ صدور'),

                Tables\Columns\TextColumn::make('due_date')
                    ->dateTime('Y/m/d')
                    ->sortable()
                    ->label('تاریخ سررسید')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('paid_at')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->label('تاریخ پرداخت')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('sent_at')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->label('تاریخ ارسال')
                    ->toggleable(isToggledHiddenByDefault: true),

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
                Tables\Filters\SelectFilter::make('invoice_type')
                    ->label('نوع فاکتور')
                    ->options([
                        'commercial' => 'فاکتور تجاری',
                        'official' => 'رسید رسمی',
                        'tax' => 'فاکتور مالیاتی',
                        'other' => 'سایر',
                    ])
                    ->multiple(),

                Tables\Filters\TernaryFilter::make('is_paid')
                    ->label('وضعیت پرداخت')
                    ->placeholder('همه')
                    ->trueLabel('پرداخت شده')
                    ->falseLabel('پرداخت نشده')
                    ->queries(
                        true: fn (Builder $query) => $query->where('is_paid', true),
                        false: fn (Builder $query) => $query->where('is_paid', false),
                    ),

                Tables\Filters\TernaryFilter::make('is_sent')
                    ->label('وضعیت ارسال')
                    ->placeholder('همه')
                    ->trueLabel('ارسال شده')
                    ->falseLabel('ارسال نشده')
                    ->queries(
                        true: fn (Builder $query) => $query->where('is_sent', true),
                        false: fn (Builder $query) => $query->where('is_sent', false),
                    ),

                Tables\Filters\Filter::make('issue_date')
                    ->form([
                        Forms\Components\DatePicker::make('issue_from')
                            ->label('از تاریخ صدور'),
                        Forms\Components\DatePicker::make('issue_until')
                            ->label('تا تاریخ صدور'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['issue_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('issue_date', '>=', $date),
                            )
                            ->when(
                                $data['issue_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('issue_date', '<=', $date),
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
            ->defaultSort('created_at', 'desc');
    }
}
