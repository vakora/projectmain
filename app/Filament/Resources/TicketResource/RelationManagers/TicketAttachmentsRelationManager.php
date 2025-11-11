<?php

namespace App\Filament\Resources\TicketResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use App\Models\TicketAttachment;
use Filament\Schemas\Schema;

class TicketAttachmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'attachments';

    protected static ?string $title = 'پیوست‌های تیکت';

    protected static ?string $modelLabel = 'پیوست';

    protected static ?string $pluralModelLabel = 'پیوست‌ها';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('file_path')
                    ->label('فایل')
                    ->directory('ticket_attachments')
                    ->acceptedFileTypes(['application/pdf', 'image/*', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                    ->maxSize(10240) // 10MB
                    ->required(),

                Forms\Components\TextInput::make('file_name')
                    ->label('نام فایل')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('file_type')
                    ->label('نوع فایل')
                    ->maxLength(100)
                    ->helperText('نوع فایل به صورت خودکار تعیین می‌شود'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('file_name')
                    ->label('نام فایل')
                    ->searchable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('file_type')
                    ->label('نوع فایل')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('file_size')
                    ->label('حجم فایل')
                    ->formatStateUsing(function ($state) {
                        if ($state >= 1048576) {
                            return round($state / 1048576, 2) . ' MB';
                        } elseif ($state >= 1024) {
                            return round($state / 1024, 2) . ' KB';
                        } else {
                            return $state . ' B';
                        }
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Actions\CreateAction::make()
                    ->label('افزودن پیوست'),
            ])
            ->actions([
                Actions\ViewAction::make()
                    ->label('مشاهده')
                    ->url(fn ($record) => asset('storage/' . $record->file_path), true),
                Actions\DeleteAction::make()
                    ->label('حذف'),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
