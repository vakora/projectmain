<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketResource\Pages;
use App\Filament\Resources\TicketResource\RelationManagers;
use App\Helpers\TicketHelper;
use App\Models\Ticket;
use Filament\Forms;
use Filament\Actions;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;


class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static ?string $navigationLabel = 'تیکت‌ها';
    protected static ?string $modelLabel = 'تیکت';
    protected static ?string $pluralModelLabel = 'تیکت‌ها';
    protected static ?int $navigationSort = 5;


    public static function getNavigationGroup(): ?string
    {
        return 'پشتیبانی کاربران';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Section::make('اطلاعات تیکت')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('ticket_number')
                                    ->label('شماره تیکت')
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->visible(fn($record) => $record !== null)
                                    ->default(fn() => 'خودکار'),

                                TextEntry::make('user_info')
                                    ->label('کاربر')
                                    ->state(function ($record) {
                                        if (!$record) {
                                            $user = auth()->user();
                                            $badge = $user?->isVendor() ? ' 🏪 (فروشنده)' : '';
                                            return ($user?->name ?? 'نامشخص') . $badge;
                                        }
                                        $user = $record->user;
                                        $badge = $user?->isVendor() ? ' 🏪 (فروشنده)' : '';
                                        return ($user?->name ?? 'نامشخص') . $badge;
                                    })
                                    ->visible(fn($record) => $record !== null),

                                Forms\Components\Select::make('department')
                                    ->label('دپارتمان')
                                    ->options(fn() => TicketHelper::getDepartmentOptions())
                                    ->required()
                                    ->searchable()
                                    ->helperText('دپارتمان مربوط به تیکت را انتخاب کنید'),

                                Forms\Components\Select::make('priority')
                                    ->label('اولویت')
                                    ->options([
                                        'low' => 'کم',
                                        'medium' => 'متوسط',
                                        'high' => 'بالا',
                                        'urgent' => 'فوری',
                                    ])
                                    ->default('medium')
                                    ->required()
                                    ->native(false),

                                Forms\Components\Select::make('status')
                                    ->label('وضعیت')
                                    ->options([
                                        'open' => 'باز',
                                        'in_progress' => 'در حال پیگیری',
                                        'waiting_customer' => 'در انتظار مشتری',
                                        'resolved' => 'حل شده',
                                        'closed' => 'بسته شده',
                                    ])
                                    ->default('open')
                                    ->required()
                                    ->native(false),

                                Forms\Components\Select::make('assigned_to')
                                    ->label('تخصیص به')
                                    ->options(fn() => TicketHelper::getAssignableUsers())
                                    ->searchable()
                                    ->helperText('این تیکت به کاربر انتخابی ارجاع می‌شود')
                                    ->nullable(),
                            ]),

                        Forms\Components\TextInput::make('subject')
                            ->label('موضوع')
                            ->required()
                            ->maxLength(500)
                            ->placeholder('موضوع تیکت را وارد کنید')
                            ->columnSpanFull(),

                        // ⭐ پیام اولیه فقط در زمان ایجاد
                        Forms\Components\RichEditor::make('initial_message')
                            ->label('پیام اولیه')
                            ->placeholder('توضیحات مشکل یا درخواست خود را بنویسید...')
                            ->required()
                            ->visible(fn($record) => $record === null)
                            ->dehydrated(false)
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make('closed_info')
                            ->label('اطلاعات بستن تیکت')
                            ->content(function ($record) {
                                if (!$record || !$record->closed_at) {
                                    return 'تیکت هنوز بسته نشده';
                                }
                                $closedBy = $record->closedBy?->name ?? 'نامشخص';
                                $closedAt = $record->closed_at->format('Y/m/d H:i');
                                return "بسته شده توسط {$closedBy} در تاریخ {$closedAt}";
                            })
                            ->visible(fn($record) => $record && $record->closed_at)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_number')
                    ->label('شماره تیکت')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('کاربر')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color(fn($record) => $record->user?->isVendor() ? 'purple' : 'gray')
                    ->formatStateUsing(fn($record) =>
                        $record->user?->name .
                        ($record->user?->isVendor() ? ' (فروشنده)' : '')
                    ),

                Tables\Columns\TextColumn::make('subject')
                    ->label('موضوع')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(fn($record) => $record->subject),

                Tables\Columns\TextColumn::make('department')
                    ->label('دپارتمان')
                    ->badge()
                    ->color(fn(string $state): string => TicketHelper::getDepartmentColor($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('priority')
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
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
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
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('assignedTo.name')
                    ->label('تخصیص داده شده به')
                    ->default('ندارد')
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('آخرین به‌روزرسانی')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'open' => 'باز',
                        'in_progress' => 'در حال پیگیری',
                        'waiting_customer' => 'در انتظار مشتری',
                        'resolved' => 'حل شده',
                        'closed' => 'بسته شده',
                    ])
                    ->multiple(),

                Tables\Filters\SelectFilter::make('priority')
                    ->label('اولویت')
                    ->options([
                        'low' => 'کم',
                        'medium' => 'متوسط',
                        'high' => 'بالا',
                        'urgent' => 'فوری',
                    ])
                    ->multiple(),

                Tables\Filters\SelectFilter::make('department')
                    ->label('دپارتمان')
                    ->options(fn() => TicketHelper::getDepartmentOptions())
                    ->multiple(),

                Tables\Filters\Filter::make('assigned')
                    ->label('تخصیص داده شده')
                    ->query(fn(Builder $query): Builder => $query->whereNotNull('assigned_to')),

                Tables\Filters\Filter::make('unassigned')
                    ->label('تخصیص داده نشده')
                    ->query(fn(Builder $query): Builder => $query->whereNull('assigned_to')),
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

    public static function getRelations(): array
    {
        return [
            RelationManagers\TicketMessagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'view' => Pages\ViewTicket::route('/{record}'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
            // ⭐ حذف مسیر create
            'create' => Pages\CreateTicket::route('/create'),
        ];
    }
}
