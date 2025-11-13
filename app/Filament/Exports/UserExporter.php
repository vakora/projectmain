<?php
// app/Filament/Exports/UserExporter.php

namespace App\Filament\Exports;

use App\Models\User;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class UserExporter extends Exporter
{
    protected static ?string $model = User::class;

    public function getFormats(): array
    {
        return [
            ExportFormat::Csv,
            ExportFormat::Xlsx,
        ];
    }

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('شناسه'),

            ExportColumn::make('first_name')
                ->label('نام'),

            ExportColumn::make('last_name')
                ->label('نام خانوادگی'),

            ExportColumn::make('username')
                ->label('نام کاربری'),

            ExportColumn::make('email')
                ->label('ایمیل'),

            ExportColumn::make('phone')
                ->label('شماره تلفن'),

            ExportColumn::make('national_code')
                ->label('کد ملی'),

            ExportColumn::make('user_type')
                ->label('نوع کاربر')
                ->formatStateUsing(fn(string $state): string => match ($state) {
                    'customer' => 'مشتری عادی',
                    'vendor' => 'فروشنده',
                    'legal_customer' => 'مشتری حقوقی',
                    'admin' => 'مدیر سیستم',
                    'support' => 'پشتیبان',
                    default => $state,
                }),

            ExportColumn::make('status')
                ->label('وضعیت')
                ->formatStateUsing(fn(string $state): string => match ($state) {
                    'active' => 'فعال',
                    'banned' => 'مسدود',
                    'pending' => 'در انتظار',
                    'suspended' => 'معلق',
                    default => $state,
                }),

            ExportColumn::make('groups.name')
                ->label('گروه‌های کاربری'),

            ExportColumn::make('email_verified_at')
                ->label('تایید ایمیل')
                ->formatStateUsing(fn($state) => $state ? 'بله' : 'خیر'),

            ExportColumn::make('phone_verified_at')
                ->label('تایید موبایل')
                ->formatStateUsing(fn($state) => $state ? 'بله' : 'خیر'),

            ExportColumn::make('shahkar_verified')
                ->label('تایید شاهکار')
                ->formatStateUsing(fn($state) => $state ? 'بله' : 'خیر'),

            ExportColumn::make('is_legal_user')
                ->label('کاربر حقوقی')
                ->formatStateUsing(fn($state) => $state ? 'بله' : 'خیر'),

            ExportColumn::make('purchase_limit')
                ->label('محدودیت خرید'),

            ExportColumn::make('last_login_at')
                ->label('آخرین ورود'),

            ExportColumn::make('created_at')
                ->label('تاریخ ثبت'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'خروجی کاربران با موفقیت تکمیل شد و ' . number_format($export->successful_rows) . ' ردیف صادر گردید.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ردیف با خطا مواجه شد.';
        }

        return $body;
    }
}
