<?php

namespace App\Filament\Resources\PaymentGatewayResource\Pages;

use App\Filament\Resources\PaymentGatewayResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ViewPaymentGateway extends ViewRecord
{
    protected static string $resource = PaymentGatewayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    public function infolist(Schema $infolist): Schema
    {
        return $infolist
            ->schema([
                Section::make('اطلاعات درگاه')
                    ->schema([
                        Components\ImageEntry::make('logo')
                            ->label('لوگو')
                            ->defaultImageUrl(url('/images/placeholder-gateway.png')),

                        Components\TextEntry::make('name')
                            ->label('نام درگاه'),

                        Components\TextEntry::make('provider_name')
                            ->label('سرویس دهنده')
                            ->badge()
                            ->color('primary'),

                        Components\IconEntry::make('is_active')
                            ->label('وضعیت')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle')
                            ->trueColor('success')
                            ->falseColor('danger'),

                        Components\IconEntry::make('is_default')
                            ->label('درگاه پیش‌فرض')
                            ->boolean(),

                        Components\TextEntry::make('sort_order')
                            ->label('ترتیب نمایش'),

                        Components\TextEntry::make('description')
                            ->label('توضیحات')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('تنظیمات')
                    ->schema([
                        Components\KeyValueEntry::make('config')
                            ->label('پیکربندی')
                            ->keyLabel('پارامتر')
                            ->valueLabel('مقدار'),
                    ]),

                Section::make('اطلاعات سیستمی')
                    ->schema([
                        Components\TextEntry::make('created_at')
                            ->label('تاریخ ایجاد')
                            ->dateTime('Y/m/d H:i:s'),

                        Components\TextEntry::make('updated_at')
                            ->label('آخرین بروزرسانی')
                            ->dateTime('Y/m/d H:i:s'),

                        Components\TextEntry::make('transactions_count')
                            ->label('تعداد تراکنش‌ها')
                            ->state(fn ($record) => $record->transactions()->count()),
                    ])
                    ->columns(3)
                    ->collapsible(),
            ]);
    }
}
