<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\Factor;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Schemas\Schema;

class FactorsRelationManager extends RelationManager
{
    protected static string $relationship = 'factors';

    protected static ?string $recordTitleAttribute = 'factor_number';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('factor_number')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->label('شماره فاکتور')
                    ->helperText('شماره منحصر به فرد فاکتور'),

                Forms\Components\Select::make('factor_type')
                    ->options([
                        'proforma' => 'پیش فاکتور',
                        'final' => 'فاکتور نهایی',
                        'credit' => 'فاکتور اعتباری',
                        'deposit' => 'فاکتور پیش پرداخت',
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

                Forms\Components\Textarea::make('notes')
                    ->maxLength(65535)
                    ->rows(3)
                    ->label('یادداشت فاکتور'),

                Forms\Components\Toggle::make('is_paid')
                    ->required()
                    ->default(false)
                    ->label('پرداخت شده'),

                Forms\Components\DatePicker::make('paid_at')
                    ->nullable()
                    ->label('تاریخ پرداخت')
                    ->visible(fn(callable $get) => $get('is_paid')),

                Forms\Components\TextInput::make('payment_method')
                    ->maxLength(255)
                    ->label('روش پرداخت')
                    ->visible(fn(callable $get) => $get('is_paid')),

                Forms\Components\TextInput::make('amount')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->prefix('﷼')
                    ->label('مبلغ فاکتور'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('factor_number')
            ->columns([
                Tables\Columns\TextColumn::make('factor_number')
                    ->searchable()
                    ->sortable()
                    ->label('شماره فاکتور')
                    ->copyable()
                    ->copyMessage('شماره کپی شد!')
                    ->copyMessageDuration(1500),

                Tables\Columns\BadgeColumn::make('factor_type')
                    ->colors([
                        'info' => 'proforma',
                        'success' => 'final',
                        'warning' => 'credit',
                        'secondary' => 'deposit',
                    ])
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'proforma' => 'پیش فاکتور',
                        'final' => 'فاکتور نهایی',
                        'credit' => 'فاکتور اعتباری',
                        'deposit' => 'فاکتور پیش پرداخت',
                        default => $state,
                    })
                    ->label('نوع فاکتور')
                    ->sortable(),

                Tables\Columns\TextColumn::make('amount')
                    ->money('IRR')
                    ->sortable()
                    ->label('مبلغ فاکتور'),

                Tables\Columns\IconColumn::make('is_paid')
                    ->boolean()
                    ->sortable()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->label('پرداخت شده'),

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
                Tables\Filters\SelectFilter::make('factor_type')
                    ->label('نوع فاکتور')
                    ->options([
                        'proforma' => 'پیش فاکتور',
                        'final' => 'فاکتور نهایی',
                        'credit' => 'فاکتور اعتباری',
                        'deposit' => 'فاکتور پیش پرداخت',
                    ])
                    ->multiple(),

                Tables\Filters\TernaryFilter::make('is_paid')
                    ->label('وضعیت پرداخت')
                    ->placeholder('همه')
                    ->trueLabel('پرداخت شده')
                    ->falseLabel('پرداخت نشده')
                    ->queries(
                        true: fn(Builder $query) => $query->where('is_paid', true),
                        false: fn(Builder $query) => $query->where('is_paid', false),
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
                                fn(Builder $query, $date): Builder => $query->whereDate('issue_date', '>=', $date),
                            )
                            ->when(
                                $data['issue_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('issue_date', '<=', $date),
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
