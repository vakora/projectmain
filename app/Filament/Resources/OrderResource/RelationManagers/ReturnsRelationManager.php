<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Schemas\Schema;

class ReturnsRelationManager extends RelationManager
{
    protected static string $relationship = 'returns';

    protected static ?string $recordTitleAttribute = 'return_number';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('return_number')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->label('شماره مرجوعی')
                    ->helperText('شماره منحصر به فرد برای مرجوعی'),

                Forms\Components\Select::make('return_status')
                    ->options([
                        'pending' => 'در انتظار بررسی',
                        'approved' => 'تایید شده',
                        'rejected' => 'رد شده',
                        'shipped' => 'ارسال شده به سمت مشتری',
                        'received' => 'دریافت شده توسط فروشنده',
                        'processed' => 'پردازش شده (بازگشت وجه/کالا)',
                        'cancelled' => 'لغو شده',
                    ])
                    ->required()
                    ->native(false)
                    ->label('وضعیت مرجوعی'),

                Forms\Components\Textarea::make('reason')
                    ->required()
                    ->maxLength(65535)
                    ->rows(3)
                    ->label('دلیل مرجوعی'),

                Forms\Components\Textarea::make('admin_notes')
                    ->maxLength(65535)
                    ->rows(2)
                    ->label('یادداشت مدیر'),

                Forms\Components\DatePicker::make('requested_at')
                    ->required()
                    ->label('تاریخ درخواست مرجوعی'),

                Forms\Components\DatePicker::make('approved_at')
                    ->nullable()
                    ->label('تاریخ تایید'),

                Forms\Components\DatePicker::make('shipped_at')
                    ->nullable()
                    ->label('تاریخ ارسال مرجوعی'),

                Forms\Components\DatePicker::make('received_at')
                    ->nullable()
                    ->label('تاریخ دریافت مرجوعی'),

                Forms\Components\DatePicker::make('processed_at')
                    ->nullable()
                    ->label('تاریخ پردازش نهایی'),

                Forms\Components\TextInput::make('tracking_number')
                    ->maxLength(255)
                    ->label('شماره پیگیری مرجوعی'),

                Forms\Components\Toggle::make('is_refund')
                    ->required()
                    ->default(true)
                    ->label('مرجوعی برای استرداد وجه')
                    ->helperText('تغییر این گزینه نوع مرجوعی را مشخص می‌کند (استرداد وجه یا تعویض کالا)'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('return_number')
            ->columns([
                Tables\Columns\TextColumn::make('return_number')
                    ->searchable()
                    ->sortable()
                    ->label('شماره مرجوعی')
                    ->copyable()
                    ->copyMessage('شماره کپی شد!')
                    ->copyMessageDuration(1500),

                Tables\Columns\BadgeColumn::make('return_status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                        'info' => 'shipped',
                        'primary' => 'received',
                        'secondary' => 'processed',
                        'gray' => 'cancelled',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'در انتظار بررسی',
                        'approved' => 'تایید شده',
                        'rejected' => 'رد شده',
                        'shipped' => 'ارسال شده به سمت مشتری',
                        'received' => 'دریافت شده توسط فروشنده',
                        'processed' => 'پردازش شده',
                        'cancelled' => 'لغو شده',
                        default => $state,
                    })
                    ->label('وضعیت')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_refund')
                    ->boolean()
                    ->sortable()
                    ->getStateUsing(fn ($record) => $record->is_refund ?? true) // Default to true if null
                    ->trueIcon('heroicon-o-arrow-left-on-rectangle')
                    ->falseIcon('heroicon-o-arrow-path')
                    ->trueLabel('استرداد وجه')
                    ->falseLabel('تعویض کالا')
                    ->label('نوع مرجوعی'),

                Tables\Columns\TextColumn::make('reason')
                    ->searchable()
                    ->limit(50)
                    ->wrap()
                    ->label('دلیل مرجوعی'),

                Tables\Columns\TextColumn::make('tracking_number')
                    ->searchable()
                    ->toggleable()
                    ->label('شماره پیگیری'),

                Tables\Columns\TextColumn::make('requested_at')
                    ->dateTime('Y/m/d')
                    ->sortable()
                    ->label('تاریخ درخواست'),

                Tables\Columns\TextColumn::make('processed_at')
                    ->dateTime('Y/m/d')
                    ->sortable()
                    ->label('تاریخ پردازش')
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
                Tables\Filters\SelectFilter::make('return_status')
                    ->label('وضعیت مرجوعی')
                    ->options([
                        'pending' => 'در انتظار بررسی',
                        'approved' => 'تایید شده',
                        'rejected' => 'رد شده',
                        'shipped' => 'ارسال شده به سمت مشتری',
                        'received' => 'دریافت شده توسط فروشنده',
                        'processed' => 'پردازش شده',
                        'cancelled' => 'لغو شده',
                    ])
                    ->multiple(),

                Tables\Filters\TernaryFilter::make('is_refund')
                    ->label('نوع مرجوعی')
                    ->placeholder('همه')
                    ->trueLabel('استرداد وجه')
                    ->falseLabel('تعویض کالا')
                    ->queries(
                        true: fn (Builder $query) => $query->where('is_refund', true),
                        false: fn (Builder $query) => $query->where('is_refund', false),
                    ),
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
