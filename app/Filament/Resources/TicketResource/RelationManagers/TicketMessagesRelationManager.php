<?php

namespace App\Filament\Resources\TicketResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;


class TicketMessagesRelationManager extends RelationManager
{
    protected static string $relationship = 'messages';
    protected static ?string $title = 'پیام‌های تیکت';
    protected static ?string $recordTitleAttribute = 'message';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\RichEditor::make('message')
                    ->label('پیام')
                    ->required()
                    ->columnSpanFull(),

                Forms\Components\Toggle::make('is_internal')
                    ->label('یادداشت داخلی')
                    ->helperText('این پیام فقط برای ادمین‌ها قابل مشاهده است')
                    ->default(false),

                Forms\Components\FileUpload::make('attachments')
                    ->label('پیوست‌ها')
                    ->multiple()
                    ->directory('ticket-attachments')
                    ->maxSize(10240) // 10MB
                    ->acceptedFileTypes(['image/*', 'application/pdf', 'application/msword', 'application/vnd.*'])
                    ->helperText('حداکثر حجم: 10 مگابایت')
                    ->dehydrated(false), // برای ذخیره جداگانه
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('message')
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('فرستنده')
                    ->badge()
                    ->color(fn($record) =>
                        $record->user?->isVendor() || $record->user?->isCustomer()
                            ? 'info'
                            : 'success'
                    ),

                Tables\Columns\TextColumn::make('message')
                    ->label('پیام')
                    ->limit(100)
                    ->html()
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_internal')
                    ->label('داخلی')
                    ->boolean()
                    ->trueIcon('heroicon-o-lock-closed')
                    ->falseIcon('heroicon-o-lock-open'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ')
                    ->dateTime('Y/m/d H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_internal')
                    ->label('نوع پیام')
                    ->placeholder('همه')
                    ->trueLabel('داخلی')
                    ->falseLabel('عمومی'),
            ])
            ->headerActions([
                Actions\CreateAction::make()
                    ->mutateDataUsing(function (array $data): array {
                        $data['user_id'] = auth()->id();
                        return $data;
                    })
                    ->after(function ($record, array $data) {
                        // ذخیره پیوست‌ها
                        if (!empty($data['attachments'])) {
                            foreach ($data['attachments'] as $attachment) {
                                \App\Models\TicketAttachment::create([
                                    'ticket_message_id' => $record->id,
                                    'file_path' => $attachment,
                                    'file_name' => basename($attachment),
                                ]);
                            }
                        }
                    }),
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
