<?php
// app/Filament/Widgets/LatestOrdersWidget.php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrdersWidget extends BaseWidget
{
    protected static ?int $sort = 6;
    protected ?int $defaultTableRecordsPerPage = 10; // ✅ Non-static

    public function table(Table $table): Table
    {
        return $table

            ->query(
                Order::query()
                    ->with(['user'])
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('شماره سفارش')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.email')
                    ->label('کاربر')
                    ->searchable(),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('مبلغ')
                    ->money('IRR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_status')
                    ->label('وضعیت پرداخت')
                    ->badge(true)
                    ->colors([
                        'success' => 'paid',
                        'warning' => 'pending',
                        'danger' => 'failed',
                    ])
                    ->state([
                        'paid' => 'پرداخت شده',
                        'pending' => 'در انتظار',
                        'failed' => 'ناموفق',
                    ]),

                Tables\Columns\TextColumn::make('order_status')
                    ->label('وضعیت سفارش')
                     ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'info' => 'processing',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                    ])
                    ->state([
                        'pending' => 'در انتظار',
                        'processing' => 'در حال پردازش',
                        'completed' => 'تکمیل شده',
                        'cancelled' => 'لغو شده',
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->dateTime('Y/m/d H:i')
                    ->sortable(),
            ]);
    }
}
