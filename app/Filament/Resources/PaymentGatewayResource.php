<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentGatewayResource\Pages;
use App\Models\PaymentGateway;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

use Filament\Actions;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;

class PaymentGatewayResource extends Resource
{
    protected static ?string $model = PaymentGateway::class;


    protected static ?string $navigationLabel = 'درگاه‌های پرداخت';

    protected static ?string $modelLabel = 'درگاه پرداخت';

    protected static ?string $pluralModelLabel = 'درگاه‌های پرداخت';


    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت فروشگاه';
    }

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-credit-card';
    }

    protected static ?int $navigationSort = 10;

    public static function form(Schema $form): Schema
    {
          return $form
        ->schema([
            Group::make()
                ->columnSpanFull()
                ->schema([
                    // ========================================
                    // MAIN SECTION (8 columns)
                    // ========================================
                    Group::make()
                        ->schema([
                            Section::make('اطلاعات اصلی')
                                ->schema([
                                    Forms\Components\TextInput::make('name')
                                        ->label('نام درگاه')
                                        ->required()
                                        ->maxLength(255)
                                        ->placeholder('مثال: درگاه پرداخت زرین‌پال')
                                        ->validationMessages([
                                            'required' => 'نام درگاه الزامی است.',
                                            'max' => 'نام درگاه نباید بیشتر از :max کاراکتر باشد.',
                                        ]),

                                    Forms\Components\Select::make('provider')
                                        ->label('سرویس دهنده پرداخت')
                                        ->required()
                                        ->options(fn () => \App\Models\PaymentGateway::getAvailableProviders())
                                        ->searchable()
                                        ->live()
                                        ->afterStateUpdated(function ($state, callable $set, $get) {
                                            // Auto-fill name if empty and not manually changed
                                            if ($state && !$get('name')) {
                                                $providers = \App\Models\PaymentGateway::getAvailableProviders();
                                                $set('name', $providers[$state] ?? '');
                                            }
                                        })
                                        ->helperText('سرویس‌های موجود از پوشه app/Services/Payment بارگذاری می‌شوند')
                                        ->validationMessages([
                                            'required' => 'انتخاب سرویس دهنده الزامی است.',
                                        ]),

                                    Forms\Components\TextInput::make('sort_order')
                                        ->label('ترتیب نمایش')
                                        ->numeric()
                                        ->default(0)
                                        ->minValue(0)
                                        ->helperText('عدد کوچکتر = اولویت بالاتر')
                                        ->validationMessages([
                                            'numeric' => 'ترتیب نمایش باید عدد باشد.',
                                            'min' => 'ترتیب نمایش نمی‌تواند منفی باشد.',
                                        ]),
                                ])
                                ->columns(2),

                            Section::make('تنظیمات اختصاصی درگاه')
                                ->schema(function (Get $get) {
                                    $provider = $get('provider');

                                    if (!$provider) {
                                        return [
                                            TextEntry::make('select_provider_first')
                                                ->label('')
                                                ->columnSpanFull()
                                                ->state(new HtmlString('
                                                    <div class="text-center py-12 text-gray-500 dark:text-gray-400" style="width:80px;">
                                                        <svg class="mx-auto h-16 w-16 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        <p class="mt-4 text-sm font-medium">ابتدا سرویس دهنده پرداخت را از بالا انتخاب کنید</p>
                                                        <p class="mt-1 text-xs text-gray-400">پس از انتخاب، فیلدهای مربوط به تنظیمات نمایش داده می‌شوند</p>
                                                    </div>
                                                ')),
                                        ];
                                    }

                                    try {
                                        $service = app('payment.factory')->make($provider, []);
                                        $requiredConfig = $service->getRequiredConfig();

                                        if (empty($requiredConfig)) {
                                            return [
                                                TextEntry::make('no_config_needed')
                                                    ->label('')
                                                    ->columnSpanFull()
                                                    ->state(new HtmlString('
                                                        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                                            <svg class="mx-auto h-12 w-12 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                            </svg>
                                                            <p class="mt-4 text-sm">این سرویس نیاز به تنظیمات اضافی ندارد</p>
                                                        </div>
                                                    ')),
                                            ];
                                        }

                                        $fields = [];

                                        foreach ($requiredConfig as $key => $config) {
                                            $field = match($config['type'] ?? 'text') {
                                                'password' => Forms\Components\TextInput::make("config.{$key}")
                                                    ->label($config['label'])
                                                    ->password()
                                                    ->revealable(),
                                                'number' => Forms\Components\TextInput::make("config.{$key}")
                                                    ->label($config['label'])
                                                    ->numeric()
                                                    ->minValue($config['min'] ?? null)
                                                    ->maxValue($config['max'] ?? null)
                                                    ->default($config['default'] ?? null)
                                                    ->step($config['step'] ?? 1),
                                                'textarea' => Forms\Components\Textarea::make("config.{$key}")
                                                    ->label($config['label'])
                                                    ->rows(3)
                                                    ->autosize(),
                                                'select' => Forms\Components\Select::make("config.{$key}")
                                                    ->label($config['label'])
                                                    ->options($config['options'] ?? [])
                                                    ->searchable($config['searchable'] ?? false),
                                                default => Forms\Components\TextInput::make("config.{$key}")
                                                    ->label($config['label']),
                                            };

                                            if ($config['required'] ?? false) {
                                                $field->required()
                                                    ->validationMessages([
                                                        'required' => ($config['label'] ?? 'این فیلد') . ' الزامی است.',
                                                    ]);
                                            }

                                            if (isset($config['placeholder'])) {
                                                $field->placeholder($config['placeholder']);
                                            }

                                            if (isset($config['helperText'])) {
                                                $field->helperText($config['helperText']);
                                            }

                                            if (isset($config['hint'])) {
                                                $field->hint($config['hint']);
                                            }

                                            $fields[] = $field;
                                        }

                                        return $fields;

                                    } catch (\Exception $e) {
                                        return [
                                            TextEntry::make('error')
                                                ->label('')
                                                ->state(new HtmlString('
                                                    <div class="rounded-lg bg-red-50 dark:bg-red-900/20 p-4">
                                                        <div class="flex">
                                                            <div class="flex-shrink-0">
                                                                <svg class="h-5 w-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                            </div>
                                                            <div class="mr-3">
                                                                <h3 class="text-sm font-medium text-red-800 dark:text-red-200">خطا در بارگذاری تنظیمات</h3>
                                                                <p class="mt-2 text-sm text-red-700 dark:text-red-300">' . e($e->getMessage()) . '</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                ')),
                                        ];
                                    }
                                })
                                ->columns(2)
                                ->collapsible()
                                ->persistCollapsed()
                                ->id('gateway-config-section'),

                            Section::make('تصویر و توضیحات')
                                ->schema([
                                    Forms\Components\FileUpload::make('logo')
                                        ->label('لوگوی درگاه')
                                        ->directory('payment_gateway_attachments')
                                        ->image()
                                        ->maxSize(1024)
                                        ->imageEditor()
                                        ->imageEditorAspectRatios([
                                            '1:1',
                                            '16:9',
                                            '4:3',
                                        ])
                                        ->imageCropAspectRatio('1:1')
                                        ->imageResizeTargetWidth('400')
                                        ->imageResizeTargetHeight('400')
                                        ->helperText('حداکثر حجم: 1 مگابایت | ابعاد پیشنهادی: 400x400 پیکسل')
                                        ->validationMessages([
                                            'max' => 'حجم فایل نباید بیشتر از 1 مگابایت باشد.',
                                            'image' => 'فایل باید تصویر باشد.',
                                        ])
                                        ->columnSpanFull(),

                                    Forms\Components\Textarea::make('description')
                                        ->label('توضیحات')
                                        ->rows(4)
                                        ->autosize()
                                        ->maxLength(1000)
                                        ->placeholder('توضیحات اضافی درباره این درگاه پرداخت...')
                                        ->helperText('حداکثر 1000 کاراکتر')
                                        ->columnSpanFull(),
                                ])
                                ->collapsible()
                                ->collapsed()
                                ->persistCollapsed(),
                        ])
                        ->columnSpan([
                            'sm' => 12,
                            'lg' => 8,
                        ]),

                    // ========================================
                    // SIDEBAR SECTION (4 columns)
                    // ========================================
                    Group::make()
                        ->schema([
                            Section::make('وضعیت و تنظیمات')
                                ->schema([
                                    Forms\Components\Toggle::make('is_active')
                                        ->label('فعال بودن درگاه')
                                        ->default(true)
                                        ->inline(false)
                                        ->helperText('درگاه‌های غیرفعال در لیست پرداخت نمایش داده نمی‌شوند')
                                        ->columnSpanFull(),

                                    Forms\Components\Toggle::make('is_default')
                                        ->label('درگاه پیش‌فرض')
                                        ->default(false)
                                        ->inline(false)
                                        ->helperText('فقط یک درگاه می‌تواند پیش‌فرض باشد')
                                        ->columnSpanFull(),
                                    Forms\Components\Toggle::make('is_installment')
                                        ->label('درگاه اقساطی')
                                        ->default(false)
                                        ->inline(false)
                                        ->helperText('این درگاه برای پرداخت‌های اقساطی استفاده می‌شود')
                                        ->columnSpanFull(),
                                ]),

                            Section::make('اطلاعات تکمیلی')
                                ->schema([
                                    TextEntry::make('created_at')
                                        ->label('تاریخ ایجاد')
                                        ->state(fn ($record): string => $record?->created_at?->format('Y/m/d H:i') ?? '-')
                                        ->hidden(fn ($record) => $record === null),

                                    TextEntry::make('updated_at')
                                        ->label('آخرین بروزرسانی')
                                        ->state(fn ($record): string => $record?->updated_at?->format('Y/m/d H:i') ?? '-')
                                        ->hidden(fn ($record) => $record === null),

                                    TextEntry::make('transactions_count')
                                        ->label('تعداد تراکنش‌ها')
                                        ->state(fn ($record): string => $record ? number_format($record->transactions()->count()) : '-')
                                        ->hidden(fn ($record) => $record === null),
                                ])
                                ->hidden(fn ($record) => $record === null),

                            Section::make('راهنما')
                                ->schema([
                                    TextEntry::make('help')
                                        ->label('')
                                        ->state(new HtmlString('
                                            <div class="text-xs space-y-2 text-gray-600 dark:text-gray-400" >
                                                <div class="flex gap-2">
                                                    <svg style="width:40px;" class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <p>هر سرویس دهنده پرداخت تنظیمات خاص خود را دارد</p>
                                                </div>
                                                <div class="flex gap-2">
                                                    <svg style="width:40px;" class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <p>اطلاعات API را از پنل سرویس دهنده دریافت کنید</p>
                                                </div>
                                                <div class="flex gap-2">
                                                    <svg  style="width:40px;" class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <p>تنظیم درگاه پیش‌فرض سایر درگاه‌ها را غیرفعال می‌کند</p>
                                                </div>
                                                <div class="flex gap-2">
                                                    <svg  style="width:40px;" class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <p>برای افزودن سرویس جدید، کلاس آن را در <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-800 rounded">app/Services/Payment</code> قرار دهید</p>
                                                </div>
                                            </div>
                                        ')),
                                ])
                                ->collapsible()
                                ->collapsed(),
                        ])
                        ->columnSpan([
                            'sm' => 12,
                            'lg' => 4,
                        ]),
                ])
                ->columns(12),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('شناسه')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\ImageColumn::make('logo')
                    ->label('لوگو')
                    ->circular()
                    ->defaultImageUrl(url('/images/placeholder-gateway.png')),

                Tables\Columns\TextColumn::make('name')
                    ->label('نام درگاه')
                    ->sortable()
                    ->searchable()
                    ->weight('bold')
                    ->description(fn ($record) => $record->provider_name),

                Tables\Columns\TextColumn::make('provider')
                    ->label('سرویس دهنده')
                    ->badge()
                    ->color(fn ($record) => $record->is_installment ? 'warning' : 'primary')
                    ->formatStateUsing(fn ($record) => $record->provider_name)
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('فعال')
                    ->boolean()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_default')
                    ->label('پیش‌فرض')
                    ->boolean()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('transactions_count')
                    ->label('تعداد تراکنش‌ها')
                    ->counts('transactions')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('ترتیب')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('وضعیت')
                    ->placeholder('همه')
                    ->trueLabel('فعال')
                    ->falseLabel('غیرفعال'),

                Tables\Filters\TernaryFilter::make('is_default')
                    ->label('درگاه پیش‌فرض')
                    ->placeholder('همه')
                    ->trueLabel('پیش‌فرض')
                    ->falseLabel('عادی'),

                Tables\Filters\SelectFilter::make('provider')
                    ->label('سرویس دهنده')
                    ->options(fn () => PaymentGateway::getAvailableProviders())
                    ->searchable(),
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
            ->defaultSort('sort_order', 'asc')
            ->reorderable('sort_order');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaymentGateways::route('/'),
            'create' => Pages\CreatePaymentGateway::route('/create'),
            'edit' => Pages\EditPaymentGateway::route('/{record}/edit'),
        ];
    }
}
