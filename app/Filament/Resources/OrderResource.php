<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Filament\Support\Enums\FontWeight;

use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-shopping-cart';
    }

    protected static ?string $navigationLabel = 'سفارشات';

    protected static ?string $modelLabel = 'سفارش';

    protected static ?string $pluralModelLabel = 'سفارشات';

    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت فروشگاه';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                // ============================================
                // 8/4 GRID LAYOUT
                // ============================================
                Grid::make(12)
                    ->columnSpanFull()
                    ->schema([
                        // ========================================
                        // LEFT SECTION (8 COLUMNS) - MAIN CONTENT
                        // ========================================
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 8])
                            ->schema([
                                Section::make('اطلاعات سفارش')
                                    ->schema([
                                        Forms\Components\TextInput::make('order_number')
                                            ->label('شماره سفارش')
                                            ->unique(table: Order::class, ignoreRecord: true)
                                            ->maxLength(50)
                                            ->required()
                                            ->helperText('شماره سفارش به صورت خودکار تولید می‌شود')
                                            ->validationMessages([
                                                'required' => 'شماره سفارش الزامی است.',
                                                'unique' => 'شماره سفارش قبلاً ثبت شده است.',
                                                'max' => 'شماره سفارش نباید بیشتر از :max کاراکتر باشد.',
                                            ]),

                                        Forms\Components\Select::make('user_id')
                                            ->label('کاربر')
                                            ->relationship('user', 'email')
                                            ->searchable(['email', 'phone', 'username'])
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
                                            ->helperText('در صورت نیاز به فروشگاه خاص'),
                                    ])
                                    ->columns(2),

                                Section::make('مبالغ مالی')
                                    ->schema([
                                        Forms\Components\TextInput::make('subtotal')
                                            ->label('جمع فرعی')
                                            ->numeric()
                                            ->prefix('﷼')
                                            ->required()
                                            ->minValue(0)
                                            ->helperText('جمع فرعی سفارش')
                                            ->validationMessages([
                                                'required' => 'جمع فرعی الزامی است.',
                                                'numeric' => 'جمع فرعی باید عدد باشد.',
                                                'min' => 'جمع فرعی نمی‌تواند منفی باشد.',
                                            ]),

                                        Forms\Components\TextInput::make('discount_amount')
                                            ->label('مبلغ تخفیف')
                                            ->numeric()
                                            ->prefix('﷼')
                                            ->default(0)
                                            ->minValue(0)
                                            ->helperText('مبلغ تخفیف اعمال شده'),

                                        Forms\Components\TextInput::make('tax_amount')
                                            ->label('مبلغ مالیات')
                                            ->numeric()
                                            ->prefix('﷼')
                                            ->default(0)
                                            ->minValue(0)
                                            ->helperText('مبلغ مالیات'),

                                        Forms\Components\TextInput::make('shipping_cost')
                                            ->label('هزینه ارسال')
                                            ->numeric()
                                            ->prefix('﷼')
                                            ->default(0)
                                            ->minValue(0)
                                            ->helperText('هزینه ارسال'),

                                        Forms\Components\TextInput::make('total_amount')
                                            ->label('مبلغ کل')
                                            ->numeric()
                                            ->prefix('﷼')
                                            ->required()
                                            ->minValue(0)
                                            ->helperText('مبلغ کل سفارش بعد از تخفیف و مالیات')
                                            ->validationMessages([
                                                'required' => 'مبلغ کل الزامی است.',
                                                'numeric' => 'مبلغ کل باید عدد باشد.',
                                                'min' => 'مبلغ کل نمی‌تواند منفی باشد.',
                                            ]),
                                    ])
                                    ->columns(2)
                                    ->collapsible(),

                                Section::make('آدرس‌ها')
                                    ->schema([
                                        Forms\Components\Select::make('shipping_address_id')
                                            ->label('آدرس ارسال')
                                            ->relationship('shippingAddress', 'address')
                                            ->searchable()
                                            ->preload(),

                                        Forms\Components\Select::make('billing_address_id')
                                            ->label('آدرس صورتحساب')
                                            ->relationship('billingAddress', 'address')
                                            ->searchable()
                                            ->preload(),
                                    ])
                                    ->columns(2)
                                    ->collapsible(),

                                Section::make('اطلاعات تحویل و رهگیری')
                                    ->schema([
                                        Forms\Components\DateTimePicker::make('shipped_at')
                                            ->label('تاریخ ارسال')
                                            ->jalali(),

                                        Forms\Components\DateTimePicker::make('delivered_at')
                                            ->label('تاریخ تحویل')
                                            ->jalali(),

                                        Forms\Components\DateTimePicker::make('cancelled_at')
                                            ->label('تاریخ لغو')
                                            ->jalali(),

                                        Forms\Components\TextInput::make('cancellation_reason')
                                            ->label('دلیل لغو')
                                            ->maxLength(500)
                                            ->columnSpanFull()
                                            ->validationMessages([
                                                'max' => 'دلیل لغو نباید بیشتر از :max کاراکتر باشد.',
                                            ]),

                                        Forms\Components\TextInput::make('tracking_number')
                                            ->label('شماره پیگیری')
                                            ->maxLength(255),

                                        Forms\Components\TextInput::make('postal_barcode')
                                            ->label('بارکد پستی')
                                            ->maxLength(255),

                                        Forms\Components\Textarea::make('notes')
                                            ->label('یادداشت‌ها')
                                            ->maxLength(65535)
                                            ->columnSpanFull()
                                            ->rows(3),

                                        Forms\Components\Textarea::make('customer_notes')
                                            ->label('یادداشت مشتری')
                                            ->maxLength(65535)
                                            ->columnSpanFull()
                                            ->rows(3),

                                        Forms\Components\Textarea::make('admin_notes')
                                            ->label('یادداشت مدیر')
                                            ->maxLength(65535)
                                            ->columnSpanFull()
                                            ->rows(3),
                                    ])
                                    ->columns(2)
                                    ->collapsible(),
                            ]),

                        // ========================================
                        // RIGHT SIDEBAR (4 COLUMNS) - METADATA
                        // ========================================
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('وضعیت سفارش')
                                    ->schema([
                                        Forms\Components\Select::make('payment_method')
                                            ->label('روش پرداخت')
                                            ->options([
                                                'online' => 'آنلاین',
                                                'cash' => 'نقدی',
                                                'installment' => 'اقساط',
                                            ])
                                            ->native(false)
                                            ->required()
                                            ->validationMessages([
                                                'required' => 'انتخاب روش پرداخت الزامی است.',
                                            ]),

                                        Forms\Components\Select::make('payment_status')
                                            ->label('وضعیت پرداخت')
                                            ->options([
                                                'pending' => 'در انتظار',
                                                'paid' => 'پرداخت شده',
                                                'failed' => 'ناموفق',
                                                'refunded' => 'برگشت خورده',
                                                'partial' => 'پرداخت جزئی',
                                            ])
                                            ->default('pending')
                                            ->required()
                                            ->native(false)
                                            ->validationMessages([
                                                'required' => 'انتخاب وضعیت پرداخت الزامی است.',
                                            ]),

                                        Forms\Components\Select::make('order_status')
                                            ->label('وضعیت سفارش')
                                            ->options([
                                                'pending' => 'در انتظار',
                                                'processing' => 'در حال پردازش',
                                                'shipped' => 'ارسال شده',
                                                'delivered' => 'تحویل داده شده',
                                                'cancelled' => 'لغو شده',
                                                'returned' => 'مرجوع شده',
                                            ])
                                            ->default('pending')
                                            ->required()
                                            ->native(false)
                                            ->validationMessages([
                                                'required' => 'انتخاب وضعیت سفارش الزامی است.',
                                            ]),
                                    ]),

                                Section::make('اطلاعات سیستمی')
                                    ->schema([
                                        Forms\Components\TextInput::make('ip_address')
                                            ->label('آدرس IP')
                                            ->disabled()
                                            ->dehydrated(false),

                                        Forms\Components\TextInput::make('user_agent')
                                            ->label('User Agent')
                                            ->disabled()
                                            ->dehydrated(false)
                                            ->columnSpanFull(),
                                    ])
                                    ->collapsible()
                                    ->collapsed(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('شماره سفارش')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('شماره سفارش کپی شد!')
                    ->copyMessageDuration(1500)
                    ->weight(FontWeight::Bold),

                Tables\Columns\TextColumn::make('user.email')
                    ->label('کاربر')
                    ->searchable(['users.email', 'users.phone'])
                    ->sortable()
                    ->limit(30)
                    ->description(fn (Order $record): ?string => $record->user?->phone),

                Tables\Columns\TextColumn::make('vendor.shop_name')
                    ->label('فروشنده')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->placeholder('چند فروشنده')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('payment_status')
                    ->label('وضعیت پرداخت')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        'failed' => 'danger',
                        'refunded' => 'info',
                        'partial' => 'secondary',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'در انتظار',
                        'paid' => 'پرداخت شده',
                        'failed' => 'ناموفق',
                        'refunded' => 'برگشت خورده',
                        'partial' => 'پرداخت جزئی',
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('order_status')
                    ->label('وضعیت سفارش')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processing' => 'info',
                        'shipped' => 'primary',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                        'returned' => 'secondary',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'در انتظار',
                        'processing' => 'در حال پردازش',
                        'shipped' => 'ارسال شده',
                        'delivered' => 'تحویل داده شده',
                        'cancelled' => 'لغو شده',
                        'returned' => 'مرجوع شده',
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('مبلغ کل')
                    ->money('IRR')
                    ->sortable()
                    ->weight(FontWeight::Bold),

                Tables\Columns\TextColumn::make('items_count')
                    ->label('تعداد آیتم')
                    ->counts('items')
                    ->badge()
                    ->color('info')
                    ->sortable(),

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
                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('وضعیت پرداخت')
                    ->options([
                        'pending' => 'در انتظار',
                        'paid' => 'پرداخت شده',
                        'failed' => 'ناموفق',
                        'refunded' => 'برگشت خورده',
                        'partial' => 'پرداخت جزئی',
                    ])
                    ->multiple(),

                Tables\Filters\SelectFilter::make('order_status')
                    ->label('وضعیت سفارش')
                    ->options([
                        'pending' => 'در انتظار',
                        'processing' => 'در حال پردازش',
                        'shipped' => 'ارسال شده',
                        'delivered' => 'تحویل داده شده',
                        'cancelled' => 'لغو شده',
                        'returned' => 'مرجوع شده',
                    ])
                    ->multiple(),

                Tables\Filters\SelectFilter::make('payment_method')
                    ->label('روش پرداخت')
                    ->options([
                        'online' => 'آنلاین',
                        'cash' => 'نقدی',
                        'installment' => 'اقساط',
                    ]),

                Tables\Filters\SelectFilter::make('user')
                    ->label('کاربر')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('vendor')
                    ->label('فروشنده')
                    ->relationship('vendor', 'shop_name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\Filter::make('created_at')
                    ->schema([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('از تاریخ')
                            ->jalali(),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('تا تاریخ')
                            ->jalali(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),

                Tables\Filters\TernaryFilter::make('has_tracking')
                    ->label('دارای شماره رهگیری')
                    ->placeholder('همه')
                    ->trueLabel('دارد')
                    ->falseLabel('ندارد')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('tracking_number'),
                        false: fn (Builder $query) => $query->whereNull('tracking_number'),
                    ),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Schema $infolist): Schema
    {
        return $infolist
            ->schema([
                Group::make()
                    ->schema([
                        Section::make('اطلاعات سفارش')
                            ->schema([
                                Infolists\Components\TextEntry::make('order_number')
                                    ->label('شماره سفارش')
                                    ->copyable()
                                    ->weight(FontWeight::Bold),

                                Infolists\Components\TextEntry::make('user.email')
                                    ->label('کاربر')
                                    ->url(fn (Order $record): string => $record->user ? route('filament.admin.resources.users.view', $record->user) : '#'),

                                Infolists\Components\TextEntry::make('vendor.shop_name')
                                    ->label('فروشنده')
                                    ->placeholder('بدون فروشنده')
                                    ->url(fn (Order $record): ?string => $record->vendor ? route('filament.admin.resources.vendors.view', $record->vendor) : null),

                                Infolists\Components\TextEntry::make('payment_method')
                                    ->label('روش پرداخت')
                                    ->badge()
                                    ->formatStateUsing(fn (string $state): string => match ($state) {
                                        'online' => 'آنلاین',
                                        'cash' => 'نقدی',
                                        'installment' => 'اقساط',
                                        default => $state,
                                    }),

                                Infolists\Components\TextEntry::make('payment_status')
                                    ->label('وضعیت پرداخت')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'pending' => 'warning',
                                        'paid' => 'success',
                                        'failed' => 'danger',
                                        'refunded' => 'info',
                                        'partial' => 'secondary',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn (string $state): string => match ($state) {
                                        'pending' => 'در انتظار',
                                        'paid' => 'پرداخت شده',
                                        'failed' => 'ناموفق',
                                        'refunded' => 'برگشت خورده',
                                        'partial' => 'پرداخت جزئی',
                                        default => $state,
                                    }),

                                Infolists\Components\TextEntry::make('order_status')
                                    ->label('وضعیت سفارش')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'shipped' => 'primary',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger',
                                        'returned' => 'secondary',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn (string $state): string => match ($state) {
                                        'pending' => 'در انتظار',
                                        'processing' => 'در حال پردازش',
                                        'shipped' => 'ارسال شده',
                                        'delivered' => 'تحویل داده شده',
                                        'cancelled' => 'لغو شده',
                                        'returned' => 'مرجوع شده',
                                        default => $state,
                                    }),
                            ])
                            ->columns(3),

                        Section::make('جزئیات مالی')
                            ->schema([
                                Infolists\Components\TextEntry::make('subtotal')
                                    ->label('جمع فرعی')
                                    ->money('IRR'),

                                Infolists\Components\TextEntry::make('discount_amount')
                                    ->label('مبلغ تخفیف')
                                    ->money('IRR')
                                    ->color('danger'),

                                Infolists\Components\TextEntry::make('tax_amount')
                                    ->label('مبلغ مالیات')
                                    ->money('IRR'),

                                Infolists\Components\TextEntry::make('shipping_cost')
                                    ->label('هزینه ارسال')
                                    ->money('IRR'),

                                Infolists\Components\TextEntry::make('total_amount')
                                    ->label('مبلغ کل')
                                    ->money('IRR')
                                    ->weight(FontWeight::Bold)
                                    ->color('success'),
                            ])
                            ->columns(3),

                        Section::make('آدرس‌ها')
                            ->schema([
                                Infolists\Components\TextEntry::make('shippingAddress.address')
                                    ->label('آدرس ارسال')
                                    ->placeholder('ثبت نشده')
                                    ->columnSpanFull(),

                                Infolists\Components\TextEntry::make('billingAddress.address')
                                    ->label('آدرس صورتحساب')
                                    ->placeholder('ثبت نشده')
                                    ->columnSpanFull(),
                            ])
                            ->columns(1)
                            ->collapsible(),

                        Section::make('اطلاعات رهگیری')
                            ->schema([
                                Infolists\Components\TextEntry::make('tracking_number')
                                    ->label('شماره پیگیری')
                                    ->placeholder('ثبت نشده')
                                    ->copyable(),

                                Infolists\Components\TextEntry::make('postal_barcode')
                                    ->label('بارکد پستی')
                                    ->placeholder('ثبت نشده')
                                    ->copyable(),

                                Infolists\Components\TextEntry::make('shipped_at')
                                    ->label('تاریخ ارسال')
                                    ->dateTime('Y/m/d H:i')
                                    ->placeholder('ارسال نشده'),

                                Infolists\Components\TextEntry::make('delivered_at')
                                    ->label('تاریخ تحویل')
                                    ->dateTime('Y/m/d H:i')
                                    ->placeholder('تحویل داده نشده'),

                                Infolists\Components\TextEntry::make('cancelled_at')
                                    ->label('تاریخ لغو')
                                    ->dateTime('Y/m/d H:i')
                                    ->placeholder('لغو نشده'),

                                Infolists\Components\TextEntry::make('cancellation_reason')
                                    ->label('دلیل لغو')
                                    ->placeholder('ندارد')
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->collapsible(),

                       Section::make('یادداشت‌ها')
                            ->schema([
                                Infolists\Components\TextEntry::make('customer_notes')
                                    ->label('یادداشت مشتری')
                                    ->placeholder('ندارد')
                                    ->columnSpanFull(),

                                Infolists\Components\TextEntry::make('admin_notes')
                                    ->label('یادداشت مدیر')
                                    ->placeholder('ندارد')
                                    ->columnSpanFull(),

                                Infolists\Components\TextEntry::make('notes')
                                    ->label('یادداشت‌ها')
                                    ->placeholder('ندارد')
                                    ->columnSpanFull(),
                            ])
                            ->collapsible()
                            ->collapsed(),

                        Section::make('آیتم‌های سفارش')
                            ->schema([
                                Infolists\Components\RepeatableEntry::make('items')
                                    ->label('')
                                    ->schema([
                                        Infolists\Components\TextEntry::make('product.name')
                                            ->label('محصول'),

                                        Infolists\Components\TextEntry::make('quantity')
                                            ->label('تعداد')
                                            ->badge(),

                                        Infolists\Components\TextEntry::make('unit_price')
                                            ->label('قیمت واحد')
                                            ->money('IRR'),

                                        Infolists\Components\TextEntry::make('total_price')
                                            ->label('قیمت کل')
                                            ->money('IRR')
                                            ->weight(FontWeight::Bold),
                                    ])
                                    ->columns(4)
                                    ->columnSpanFull(),
                            ])
                            ->collapsible(),
                    ])
                    ->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('اطلاعات تاریخی')
                            ->schema([
                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('تاریخ ایجاد')
                                    ->dateTime('Y/m/d H:i'),

                                Infolists\Components\TextEntry::make('updated_at')
                                    ->label('آخرین ویرایش')
                                    ->dateTime('Y/m/d H:i')
                                    ->since(),
                            ]),

                        Section::make('آمار')
                            ->schema([
                                Infolists\Components\TextEntry::make('items_count')
                                    ->label('تعداد آیتم')
                                    ->state(fn (Order $record): int => $record->items()->count())
                                    ->badge()
                                    ->color('info'),

                                Infolists\Components\TextEntry::make('transactions_count')
                                    ->label('تعداد تراکنش‌ها')
                                    ->state(fn (Order $record): int => $record->transactions()->count())
                                    ->badge()
                                    ->color('warning'),

                                Infolists\Components\TextEntry::make('status_histories_count')
                                    ->label('تاریخچه وضعیت')
                                    ->state(fn (Order $record): int => $record->statusHistories()->count())
                                    ->badge(),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\UserRelationManager::class,
            RelationManagers\VendorRelationManager::class,
            RelationManagers\ShippingAddressRelationManager::class,
            RelationManagers\BillingAddressRelationManager::class,
            RelationManagers\ItemsRelationManager::class,
            RelationManagers\StatusHistoriesRelationManager::class,
            RelationManagers\ReturnsRelationManager::class,
            RelationManagers\FactorsRelationManager::class,
            RelationManagers\TransactionsRelationManager::class,
            RelationManagers\InstallmentOrdersRelationManager::class,
            RelationManagers\OfficialInvoicesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount(['items', 'transactions', 'statusHistories']);
    }

    public static function getModelLabel(): string
    {
        return __(static::$modelLabel);
    }

    public static function getPluralModelLabel(): string
    {
        return __(static::$pluralModelLabel);
    }
}
