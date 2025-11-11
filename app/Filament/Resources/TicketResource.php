<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketResource\Pages;
use App\Filament\Resources\TicketResource\RelationManagers;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Vendor;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use Illuminate\Database\Eloquent\Builder;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-chat-bubble-left-right';
    }

    protected static ?string $navigationLabel = 'تیکت‌ها';

    protected static ?string $modelLabel = 'تیکت';

    protected static ?string $pluralModelLabel = 'تیکت‌ها';

    public static function getNavigationGroup(): ?string
    {
        return 'پشتیبانی';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\Section::make('اطلاعات تیکت')
                    ->schema([
                        Forms\Components\TextInput::make('ticket_number')
                            ->label('شماره تیکت')
                            ->unique(table: Ticket::class, ignoreRecord: true)
                            ->maxLength(50)
                            ->required()
                            ->helperText('شماره تیکت به صورت خودکار تولید می‌شود')
                            ->validationMessages([
                                'unique' => 'شماره تیکت قبلاً ثبت شده است.',
                            ]),

                        Forms\Components\Select::make('user_id')
                            ->label('کاربر')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->validationMessages([
                                'required' => 'انتخاب کاربر الزامی است.',
                            ]),

                        Forms\Components\Select::make('vendor_id')
                            ->label('فروشنده')
                            ->relationship('vendor', 'shop_name')
                            ->searchable()
                            ->preload()
                            ->helperText('در صورت نیاز به پشتیبانی فروشنده'),

                        Forms\Components\Select::make('department')
                            ->label('دپارتمان')
                            ->options([
                                'support' => 'پشتیبانی',
                                'technical' => 'فنی',
                                'financial' => 'مالی',
                                'complaint' => 'شکایت',
                            ])
                            ->required()
                            ->native(false)
                            ->validationMessages([
                                'required' => 'انتخاب دپارتمان الزامی است.',
                            ]),

                        Forms\Components\TextInput::make('subject')
                            ->label('موضوع')
                            ->required()
                            ->maxLength(500)
                            ->validationMessages([
                                'required' => 'موضوع الزامی است.',
                            ]),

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
                            ->native(false)
                            ->validationMessages([
                                'required' => 'انتخاب اولویت الزامی است.',
                            ]),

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
                            ->native(false)
                            ->validationMessages([
                                'required' => 'انتخاب وضعیت الزامی است.',
                            ]),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('تخصیص و بستن')
                    ->schema([
                        Forms\Components\Select::make('assigned_to')
                            ->label('تخصیص داده شده به')
                            ->relationship('assignedTo', 'name')
                            ->searchable()
                            ->preload()
                            ->helperText('کاربری که این تیکت را پیگیری می‌کند'),

                        Forms\Components\Select::make('closed_by')
                            ->label('بسته شده توسط')
                            ->relationship('closedBy', 'name')
                            ->searchable()
                            ->preload()
                            ->helperText('کاربری که تیکت را بسته است'),

                        Forms\Components\DateTimePicker::make('closed_at')
                            ->label('تاریخ بستن')
                            ->helperText('تاریخی که تیکت بسته شده است'),
                    ])
                    ->columns(2)
                    ->collapsible(),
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
                    ->copyMessage('شماره تیکت کپی شد!')
                    ->copyMessageDuration(1500),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('کاربر')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('vendor.shop_name')
                    ->label('فروشنده')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('department')
                    ->label('دپارتمان')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'support' => 'info',
                        'technical' => 'warning',
                        'financial' => 'success',
                        'complaint' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'support' => 'پشتیبانی',
                        'technical' => 'فنی',
                        'financial' => 'مالی',
                        'complaint' => 'شکایت',
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('subject')
                    ->label('موضوع')
                    ->searchable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('priority')
                    ->label('اولویت')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'low' => 'gray',
                        'medium' => 'info',
                        'high' => 'warning',
                        'urgent' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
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
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'info',
                        'in_progress' => 'warning',
                        'waiting_customer' => 'secondary',
                        'resolved' => 'success',
                        'closed' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'open' => 'باز',
                        'in_progress' => 'در حال پیگیری',
                        'waiting_customer' => 'در انتظار مشتری',
                        'resolved' => 'حل شده',
                        'closed' => 'بسته شده',
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('assignedTo.name')
                    ->label('تخصیص داده شده')
                    ->searchable()
                    ->limit(25),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('تاریخ ویرایش')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('department')
                    ->label('دپارتمان')
                    ->options([
                        'support' => 'پشتیبانی',
                        'technical' => 'فنی',
                        'financial' => 'مالی',
                        'complaint' => 'شکایت',
                    ]),

                Tables\Filters\SelectFilter::make('priority')
                    ->label('اولویت')
                    ->options([
                        'low' => 'کم',
                        'medium' => 'متوسط',
                        'high' => 'بالا',
                        'urgent' => 'فوری',
                    ]),

                Tables\Filters\SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'open' => 'باز',
                        'in_progress' => 'در حال پیگیری',
                        'waiting_customer' => 'در انتظار مشتری',
                        'resolved' => 'حل شده',
                        'closed' => 'بسته شده',
                    ]),

                Tables\Filters\SelectFilter::make('user')
                    ->label('کاربر')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('vendor')
                    ->label('فروشنده')
                    ->relationship('vendor', 'shop_name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Actions\ActionGroup::make([
                    Actions\ViewAction::make(),
                    Actions\EditAction::make(),
                    Actions\DeleteAction::make(),
                ])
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
            RelationManagers\TicketAttachmentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'view' => Pages\ViewTicket::route('/{record}'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }
}