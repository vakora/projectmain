<?php

declare(strict_types=1);

namespace App\Filament\Resources\ShippingMethodResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

class OrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'orders';

    protected static ?string $title = 'سفارشات با این روش ارسال';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('شناسه سفارش')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('مشتری')
                    ->searchable(),

                TextColumn::make('total_price')
                    ->label('مبلغ کل')
                    ->money('IRR'),

                TextColumn::make('shipping_cost')
                    ->label('هزینه ارسال')
                    ->money('IRR'),

                BadgeColumn::make('status')
                    ->label('وضعیت')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'در انتظار',
                        'processing' => 'در حال پردازش',
                        'shipped' => 'ارسال شده',
                        'delivered' => 'تحویل داده شده',
                        'cancelled' => 'لغو شده',
                        default => $state,
                    })
                    ->colors([
                        'warning' => 'pending',
                        'primary' => 'processing',
                        'info' => 'shipped',
                        'success' => 'delivered',
                        'danger' => 'cancelled',
                    ]),

                TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->dateTime('Y/m/d H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
