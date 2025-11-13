<?php

namespace App\Filament\Resources\TicketResource\Pages;

use App\Filament\Resources\TicketResource;
use App\Helpers\TicketHelper;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ViewTicket extends ViewRecord
{
    protected static string $resource = TicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('assign')
                ->label('ارجاع تیکت')
                ->icon('heroicon-o-user-plus')
                ->color('warning')
                ->schema([
                    \Filament\Forms\Components\Select::make('assigned_to')
                        ->label('تخصیص به')
                        ->options(fn() => TicketHelper::getAssignableUsers())
                        ->searchable()
                        ->required()
                        ->helperText('این تیکت به کاربر انتخابی ارجاع می‌شود'),
                ])
                ->action(function (array $data) {
                    $this->record->update([
                        'assigned_to' => $data['assigned_to'],
                        'status' => 'in_progress',
                    ]);

                    \Filament\Notifications\Notification::make()
                        ->title('تیکت با موفقیت ارجاع شد')
                        ->success()
                        ->send();
                })
                ->visible(fn() => !$this->record->hasAgentAssigned()),

            Actions\Action::make('close')
                ->label('بستن تیکت')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('بستن تیکت')
                ->modalDescription('آیا مطمئن هستید که می‌خواهید این تیکت را ببندید؟')
                ->action(function () {
                    $this->record->update([
                        'status' => 'closed',
                        'closed_at' => now(),
                        'closed_by' => auth()->id(),
                    ]);

                    \Filament\Notifications\Notification::make()
                        ->title('تیکت با موفقیت بسته شد')
                        ->success()
                        ->send();
                })
                ->visible(fn() => !$this->record->isClosed()),

            Actions\EditAction::make(),

            Actions\DeleteAction::make(),
        ];
    }

    public function infolist(Schema $infolist): Schema
    {
        return $infolist
            ->schema([
                Section::make('اطلاعات تیکت')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Components\TextEntry::make('ticket_number')
                                    ->label('شماره تیکت')
                                    ->copyable()
                                    ->badge()
                                    ->color('info'),

                                Components\TextEntry::make('user.name')
                                    ->label('کاربر')
                                    ->badge()
                                    ->color(fn() => $this->record->user?->isVendor() ? 'purple' : 'gray')
                                    ->formatStateUsing(fn() =>
                                        $this->record->user?->name .
                                        ($this->record->user?->isVendor() ? ' (فروشنده)' : '')
                                    ),

                                Components\TextEntry::make('department')
                                    ->label('دپارتمان')
                                    ->badge()
                                    ->color(fn(string $state): string =>
                                        TicketHelper::getDepartmentColor($state)
                                    ),

                                Components\TextEntry::make('priority')
                                    ->label('اولویت')
                                    ->badge()
                                    ->color(fn(string $state): string => match ($state) {
                                        'low' => 'gray',
                                        'medium' => 'info',
                                        'high' => 'warning',
                                        'urgent' => 'danger',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn(string $state): string => match ($state) {
                                        'low' => 'کم',
                                        'medium' => 'متوسط',
                                        'high' => 'بالا',
                                        'urgent' => 'فوری',
                                        default => $state,
                                    }),

                                Components\TextEntry::make('status')
                                    ->label('وضعیت')
                                    ->badge()
                                    ->color(fn(string $state): string => match ($state) {
                                        'open' => 'info',
                                        'in_progress' => 'warning',
                                        'waiting_customer' => 'secondary',
                                        'resolved' => 'success',
                                        'closed' => 'gray',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn(string $state): string => match ($state) {
                                        'open' => 'باز',
                                        'in_progress' => 'در حال پیگیری',
                                        'waiting_customer' => 'در انتظار مشتری',
                                        'resolved' => 'حل شده',
                                        'closed' => 'بسته شده',
                                        default => $state,
                                    }),

                                Components\TextEntry::make('assignedTo.name')
                                    ->label('تخصیص داده شده به')
                                    ->default('ندارد')
                                    ->badge()
                                    ->color('warning'),
                            ]),

                        Components\TextEntry::make('subject')
                            ->label('موضوع')
                            ->columnSpanFull(),

                        Components\TextEntry::make('created_at')
                            ->label('تاریخ ایجاد')
                            ->dateTime('Y/m/d H:i')
                            ->badge(),

                        Components\TextEntry::make('updated_at')
                            ->label('آخرین به‌روزرسانی')
                            ->dateTime('Y/m/d H:i')
                            ->badge(),
                    ]),

                Section::make('پیام‌های تیکت')
                    ->schema([
                        Components\RepeatableEntry::make('messages')
                            ->label('')
                            ->schema([
                               Grid::make(12)
                                    ->schema([
                                        Components\TextEntry::make('user.name')
                                            ->label('فرستنده')
                                            ->columnSpan(2)
                                            ->badge()
                                            ->color(fn($record) =>
                                                $record->user?->isVendor() || $record->user?->isCustomer()
                                                    ? 'info'
                                                    : 'success'
                                            ),

                                        Components\TextEntry::make('message')
                                            ->label('پیام')
                                            ->columnSpan(8)
                                            ->html(),

                                        Components\TextEntry::make('created_at')
                                            ->label('زمان')
                                            ->columnSpan(2)
                                            ->dateTime('Y/m/d H:i')
                                            ->badge(),
                                    ]),
                            ])
                            ->contained(false),
                    ])
                    ->collapsible()
                    ->collapsed(false),
            ]);
    }
}
