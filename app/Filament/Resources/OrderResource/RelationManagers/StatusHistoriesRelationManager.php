<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\OrderStatusHistory;
use Filament\Schemas\Schema;
use Filament\Actions;

class StatusHistoriesRelationManager extends RelationManager
{
    protected static string $relationship = 'statusHistories';

    protected static ?string $recordTitleAttribute = 'status';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\Select::make('order_status')
                    ->options([
                        'pending' => 'در انتظار',
                        'processing' => 'در حال پردازش',
                        'shipped' => 'ارسال شده',
                        'delivered' => 'تحویل داده شده',
                        'cancelled' => 'لغو شده',
                        'returned' => 'مرجوع شده',
                    ])
                    ->required()
                    ->native(false)
                    ->label('وضعیت سفارش'),

                Forms\Components\Select::make('payment_status')
                    ->options([
                        'pending' => 'در انتظار',
                        'paid' => 'پرداخت شده',
                        'failed' => 'ناموفق',
                        'refunded' => 'برگشت خورده',
                        'partial' => 'پرداخت جزئی',
                    ])
                    ->required()
                    ->native(false)
                    ->label('وضعیت پرداخت'),

                Forms\Components\Select::make('changed_by_type')
                    ->options([
                        'admin' => 'ادمین',
                        'user' => 'کاربر',
                        'vendor' => 'فروشنده',
                        'system' => 'سیستم',
                    ])
                    ->required()
                    ->native(false)
                    ->label('تغییر توسط')
                    ->helperText('نوع کاربر یا سیستم که باعث تغییر وضعیت شده'),

                Forms\Components\TextInput::make('changed_by_id')
                    ->numeric()
                    ->nullable()
                    ->label('ID تغییر دهنده'),

                Forms\Components\Textarea::make('notes')
                    ->maxLength(65535)
                    ->rows(3)
                    ->label('یادداشت تغییر وضعیت'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('status')
            ->columns([
                Tables\Columns\BadgeColumn::make('order_status')
                    ->colors([
                        'warning' => 'pending',
                        'info' => 'processing',
                        'primary' => 'shipped',
                        'success' => 'delivered',
                        'danger' => 'cancelled',
                        'secondary' => 'returned',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'در انتظار',
                        'processing' => 'در حال پردازش',
                        'shipped' => 'ارسال شده',
                        'delivered' => 'تحویل داده شده',
                        'cancelled' => 'لغو شده',
                        'returned' => 'مرجوع شده',
                        default => $state,
                    })
                    ->label('وضعیت سفارش')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('payment_status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'paid',
                        'danger' => 'failed',
                        'info' => 'refunded',
                        'secondary' => 'partial',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'در انتظار',
                        'paid' => 'پرداخت شده',
                        'failed' => 'ناموفق',
                        'refunded' => 'برگشت خورده',
                        'partial' => 'پرداخت جزئی',
                        default => $state,
                    })
                    ->label('وضعیت پرداخت')
                    ->sortable(),

                Tables\Columns\TextColumn::make('changed_by_type')
                    ->searchable()
                    ->sortable()
                    ->label('تغییر توسط')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'admin' => 'ادمین',
                        'user' => 'کاربر',
                        'vendor' => 'فروشنده',
                        'system' => 'سیستم',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('changed_by_id')
                    ->numeric()
                    ->sortable()
                    ->label('ID تغییر دهنده')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('notes')
                    ->searchable()
                    ->limit(100)
                    ->wrap()
                    ->label('یادداشت'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->label('زمان تغییر'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Status histories are typically created automatically.
                // Manual creation might be needed in some cases.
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
            ->defaultSort('created_at', 'desc');
    }
}
