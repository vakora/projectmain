<?php

namespace App\Filament\Pages;

use App\Models\Role;
use App\Models\Setting;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Filament\Support\Exceptions\Halt;
use Illuminate\Support\Facades\Log;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationLabel = 'تنظیمات سامانه';
    protected static ?string $title = 'مدیریت تنظیمات سامانه';
    protected string $view = 'filament.pages.manage-settings';
    protected static ?int $navigationSort = 9950;

    public ?array $data = [];

    public static function getNavigationGroup(): ?string
    {
        return 'تنظیمات سامانه';
    }

    public function mount(): void
    {
        $this->loadSettings();
    }

    protected function loadSettings(): void
    {
        try {
            $settings = Setting::getAllSettings();

            // اگر تنظیمات خالی است، مقادیر پیش‌فرض را بارگذاری کن
            if (empty($settings)) {
                $settings = $this->getDefaultSettings();
            }

            $this->form->fill($settings);
        } catch (\Exception $e) {
            Log::error('Error loading settings: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            // بارگذاری مقادیر پیش‌فرض در صورت خطا
            $this->form->fill($this->getDefaultSettings());

            Notification::make()
                ->title('خطا در بارگذاری تنظیمات')
                ->body('مقادیر پیش‌فرض بارگذاری شدند. خطا: ' . $e->getMessage())
                ->warning()
                ->send();
        }
    }

    protected function getDefaultSettings(): array
    {
        return [
            'site_name' => config('app.name', 'آوانید'),
            'site_description' => '',
            'contact_email' => '',
            'contact_phone' => '',
            'contact_fax' => '',
            'contact_mobile' => '',
            'contact_postal_code' => '',
            'contact_po_box' => '',
            'contact_address' => '',
            'working_hours' => '8 صبح تا 4 بعدازظهر',

            // Ticket defaults
            'ticket_departments' => [
                [
                    'name' => 'پشتیبانی فنی',
                    'description' => 'مسائل فنی و مشکلات سیستم',
                    'email' => 'support@example.com',
                    'is_active' => true,
                    'color' => '#3b82f6',
                ],
                [
                    'name' => 'فروش',
                    'description' => 'سوالات مربوط به خرید و فروش',
                    'email' => 'sales@example.com',
                    'is_active' => true,
                    'color' => '#10b981',
                ],
            ],
        ];
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Tabs::make('settings_tabs')
                    ->tabs([
                        Tabs\Tab::make('تنظیمات عمومی')
                            ->icon('heroicon-m-cog-6-tooth')
                            ->schema([
                                Section::make('اطلاعات سایت')
                                    ->description('اطلاعات عمومی وب‌سایت')
                                    ->schema([
                                        TextInput::make('site_name')
                                            ->label('نام سایت')
                                            ->placeholder('نام وب‌سایت خود را وارد کنید')
                                            ->maxLength(255)
                                            ->required()
                                            ->default('آوانید'),

                                        Textarea::make('site_description')
                                            ->label('توضیحات سایت')
                                            ->placeholder('توضیح کوتاهی درباره وب‌سایت')
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->helperText('این متن در نتایج جستجو نمایش داده می‌شود'),
                                    ])
                                    ->columns(1),

                                Section::make('تنظیمات تماس')
                                    ->description('اطلاعات تماس')
                                    ->schema([
                                        TextInput::make('contact_email')
                                            ->label('ایمیل تماس')
                                            ->email()
                                            ->placeholder('info@example.com')
                                            ->suffixIcon('heroicon-m-envelope')
                                            ->validationMessages([
                                                'email' => 'لطفاً یک آدرس ایمیل معتبر وارد کنید',
                                            ]),

                                        TextInput::make('contact_phone')
                                            ->label('شماره تلفن')
                                            ->tel()
                                            ->placeholder('021-12345678')
                                            ->suffixIcon('heroicon-m-phone')
                                            ->helperText('شماره تلفن ثابت'),

                                        TextInput::make('contact_fax')
                                            ->label('شماره فکس')
                                            ->tel()
                                            ->placeholder('021-87654321')
                                            ->suffixIcon('heroicon-m-printer')
                                            ->helperText('شماره فکس (در صورت وجود)'),

                                        TextInput::make('contact_mobile')
                                            ->label('تلفن همراه')
                                            ->tel()
                                            ->placeholder('0912-3456789')
                                            ->suffixIcon('heroicon-m-device-phone-mobile')
                                            ->helperText('شماره موبایل پشتیبانی'),

                                        TextInput::make('contact_postal_code')
                                            ->label('کد پستی')
                                            ->placeholder('1234567890')
                                            ->maxLength(10)
                                            ->suffixIcon('heroicon-m-map-pin')
                                            ->helperText('کد پستی 10 رقمی (بدون خط تیره)')
                                            ->numeric()
                                            ->rules(['digits:10'])
                                            ->validationMessages([
                                                'digits' => 'کد پستی باید دقیقاً 10 رقم باشد',
                                            ]),

                                        TextInput::make('contact_po_box')
                                            ->label('صندوق پستی')
                                            ->placeholder('مثال: 12345-678')
                                            ->maxLength(50)
                                            ->helperText('صندوق پستی (اختیاری)'),

                                        Textarea::make('contact_address')
                                            ->label('آدرس')
                                            ->placeholder('آدرس کامل شرکت')
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->columnSpanFull(),

                                        TextInput::make('working_hours')
                                            ->label('ساعات کاری')
                                            ->placeholder('مثال: 8 صبح تا 4 بعدازظهر')
                                            ->maxLength(255)
                                            ->helperText('ساعات کاری سازمان')
                                            ->default('8 صبح تا 4 بعدازظهر'),
                                    ])
                                    ->columns(2),
                            ]),

                        Tabs\Tab::make('تنظیمات تیکت')
                            ->icon('heroicon-m-ticket')
                            ->schema([
                                Fieldset::make('دپارتمان‌های تیکت')
                                    ->schema([
                                        Repeater::make('ticket_departments')
                                            ->label('لیست دپارتمان‌ها')
                                            ->schema([
                                                TextInput::make('name')
                                                    ->label('نام دپارتمان')
                                                    ->placeholder('مثال: پشتیبانی فنی')
                                                    ->required()
                                                    ->unique(ignoreRecord: true),

                                                Textarea::make('description')
                                                    ->label('توضیحات')
                                                    ->placeholder('توضیحات مربوط به دپارتمان')
                                                    ->rows(2),

                                                TextInput::make('email')
                                                    ->label('ایمیل دپارتمان')
                                                    ->email()
                                                    ->placeholder('support@example.com'),

                                                ColorPicker::make('color')
                                                    ->label('رنگ')
                                                    ->default('#6B7280'),

                                                Toggle::make('is_active')
                                                    ->label('فعال')
                                                    ->default(true)
                                                    ->inline(false),
                                            ])
                                            ->columns(2)
                                            ->reorderable()
                                            ->collapsible()
                                            ->collapsed(true)
                                            ->cloneable()
                                            ->itemLabel(fn(array $state): ?string => $state['name'] ?? 'دپارتمان جدید')
                                            ->addActionLabel('افزودن دپارتمان')
                                            ->defaultItems(1)
                                            ->rules([
                                                function () {
                                                    return function (string $attribute, $value, \Closure $fail) {
                                                        $activeDepts = collect($value)->filter(fn($dept) => $dept['is_active'] ?? false);
                                                        if ($activeDepts->isEmpty()) {
                                                            $fail('حداقل یک دپارتمان باید فعال باشد.');
                                                        }

                                                        $names = collect($value)->pluck('name')->filter();
                                                        if ($names->count() !== $names->unique()->count()) {
                                                            $fail('نام دپارتمان‌ها نباید تکراری باشد.');
                                                        }
                                                    };
                                                },
                                            ]),
                                    ]),

                                Fieldset::make('تخصیص تیکت')
                                    ->schema([
                                        CheckboxList::make('ticket_assignable_roles')
                                            ->label('نقش‌های مجاز برای تخصیص تیکت')
                                            ->helperText('کاربران با این نقش‌ها می‌توانند تیکت‌ها را مدیریت کنند')
                                            ->options(function () {
                                                return Role::whereNotIn('slug', ['customer', 'vendor'])
                                                    ->pluck('name', 'slug')
                                                    ->toArray();
                                            })
                                            ->columns(3)
                                            ->gridDirection('row')
                                            ->required()
                                            ->validationMessages([
                                                'required' => 'حداقل یک نقش را انتخاب کنید.',
                                            ]),
                                    ]),

                                Fieldset::make('تنظیمات پیشرفته')
                                    ->schema([
                                        Toggle::make('ticket_auto_assignment')
                                            ->label('تخصیص خودکار تیکت')
                                            ->helperText('تیکت‌ها به صورت خودکار به اپراتورها تخصیص داده شوند')
                                            ->inline(false)
                                            ->default(false),

                                        TextInput::make('ticket_response_time')
                                            ->label('زمان پاسخگویی (ساعت)')
                                            ->numeric()
                                            ->default(24)
                                            ->suffix('ساعت')
                                            ->helperText('حداکثر زمان مجاز برای پاسخ به تیکت'),

                                        Toggle::make('ticket_email_notification')
                                            ->label('اعلان ایمیل')
                                            ->helperText('ارسال ایمیل برای وضعیت‌های جدید تیکت')
                                            ->inline(false)
                                            ->default(true),

                                        Toggle::make('ticket_sms_notification')
                                            ->label('اعلان پیامکی')
                                            ->helperText('ارسال پیامک برای وضعیت‌های جدید تیکت')
                                            ->inline(false)
                                            ->default(false),
                                    ])
                                    ->columns(2),
                            ]),
                    ])
                    ->columnSpanFull()
                    ->persistTabInQueryString(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();

            // اعتبارسنجی دپارتمان‌ها
            if (isset($data['ticket_departments'])) {
                $activeDepartments = collect($data['ticket_departments'])
                    ->filter(fn($dept) => $dept['is_active'] ?? false);

                if ($activeDepartments->isEmpty()) {
                    Notification::make()
                        ->title('خطا در ذخیره تنظیمات')
                        ->body('حداقل یک دپارتمان فعال باید وجود داشته باشد')
                        ->danger()
                        ->send();
                    return;
                }

                // بررسی تکراری نبودن نام‌ها
                $names = collect($data['ticket_departments'])->pluck('name');
                if ($names->count() !== $names->unique()->count()) {
                    Notification::make()
                        ->title('خطا در ذخیره تنظیمات')
                        ->body('نام دپارتمان‌ها نباید تکراری باشد')
                        ->danger()
                        ->send();
                    return;
                }
            }

            // ذخیره تنظیمات در دیتابیس
            Setting::setMany($data, 'general');

            // پاک کردن کش
            Setting::clearCache();

            Notification::make()
                ->title('تنظیمات با موفقیت ذخیره شد')
                ->body('تمام تنظیمات با موفقیت ذخیره شدند')
                ->success()
                ->send();
        } catch (Halt $exception) {
            return;
        } catch (\Exception $e) {
            Log::error('Error saving settings: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            Notification::make()
                ->title('خطا در ذخیره تنظیمات')
                ->body('خطا: ' . $e->getMessage())
                ->danger()
                ->send();
        }
    }

    protected function getFormActions(): array
    {
        return [
            \Filament\Actions\Action::make('save')
                ->label('ذخیره تنظیمات')
                ->submit('save')
                ->color('primary')
                ->icon('heroicon-m-check'),
        ];
    }

    public static function canAccess(): bool
    {
        return true;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }
}
