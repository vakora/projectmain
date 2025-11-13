<?php

namespace App\Filament\Pages\Auth;

use Filament\Schemas\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Notifications\Notification;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Illuminate\Support\Facades\Log;

class CustomLogin extends Login
{
    protected string $view = 'filament.pages.auth.custom-login';

    protected static string $layout = 'layouts.auth';
    public ?string $identifier = null;
    public ?string $password = null;
    public ?string $otp = null;
    public string $loginMethod = 'identifier'; // identifier | password | otp

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                $this->getIdentifierFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getOtpFormComponent(),
                $this->getRememberFormComponent(),
            ])
            ->statePath('data');
    }

    protected function getIdentifierFormComponent(): Component
    {
        return TextInput::make('identifier')
            ->label('شماره موبایل یا ایمیل')
            ->placeholder('09123456789 یا email@example.com')
            ->required()
            ->autocomplete()
            ->autofocus()
            ->extraInputAttributes(['tabindex' => 1])
            ->visible(fn () => $this->loginMethod === 'identifier');
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label("رمز عبور")
            ->password()
            ->required()
            ->visible(fn () => $this->loginMethod === 'password');
    }

    protected function getOtpFormComponent(): Component
    {
        return TextInput::make('otp')
            ->label('کد یکبار مصرف')
            ->placeholder('کد ۶ رقمی را وارد کنید')
            ->required()
            ->length(6)
            ->visible(fn () => $this->loginMethod === 'otp');
    }

    public function selectPasswordMethod(): void
    {
        try {
            $this->validate([
                'data.identifier' => 'required|string',
            ]);

            $user = $this->findUserByIdentifier($this->data['identifier']);

            if (!$user) {
                throw ValidationException::withMessages([
                    'data.identifier' => 'کاربری با این مشخصات یافت نشد.',
                ]);
            }

            $this->loginMethod = 'password';

            Notification::make()
                ->info()
                ->title('لطفاً رمز عبور خود را وارد کنید')
                ->send();

        } catch (ValidationException $e) {
            Notification::make()
                ->danger()
                ->title('خطا')
                ->body($e->getMessage())
                ->send();
            throw $e;
        }
    }

    public function selectOtpMethod(): void
    {
        try {
            $this->validate([
                'data.identifier' => 'required|string',
            ]);

            $user = $this->findUserByIdentifier($this->data['identifier']);

            if (!$user) {
                throw ValidationException::withMessages([
                    'data.identifier' => 'کاربری با این مشخصات یافت نشد.',
                ]);
            }

            // ارسال کد OTP
            $this->sendOtpCode($user);

            $this->loginMethod = 'otp';

            $this->dispatch('otp-sent');

            Notification::make()
                ->success()
                ->title('کد یکبار مصرف ارسال شد')
                ->body('کد ۶ رقمی به شماره موبایل و ایمیل شما ارسال شد.')
                ->send();

        } catch (ValidationException $e) {
            Notification::make()
                ->danger()
                ->title('خطا')
                ->body($e->getMessage())
                ->send();
            throw $e;
        } catch (\Exception $e) {
            Notification::make()
                ->danger()
                ->title('خطا در ارسال کد')
                ->body('لطفاً دوباره تلاش کنید.')
                ->send();
            Log::error('OTP send error: ' . $e->getMessage());
        }
    }

    public function backToIdentifier(): void
    {
        $this->loginMethod = 'identifier';
        $this->data['password'] = null;
        $this->data['otp'] = null;
    }

    protected function findUserByIdentifier(string $identifier): ?User
    {
        // بررسی اینکه آیا ایمیل است یا شماره موبایل
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            return User::where('email', $identifier)->first();
        }

        // حذف کاراکترهای غیرعددی از شماره موبایل
        $phone = preg_replace('/[^0-9]/', '', $identifier);

        return User::where('phone', $phone)->first();
    }

    protected function sendOtpCode(User $user): void
    {
        $code = random_int(100000, 999999);

        // ذخیره کد در کش (معتبر برای 5 دقیقه)
        cache()->put(
            'otp_' . $user->id,
            $code,
            now()->addMinutes(5)
        );

        // ارسال به موبایل (باید سرویس SMS خود را اینجا فراخوانی کنید)
        // SMS::send($user->phone, "کد ورود شما: {$code}");

        // ارسال به ایمیل
        if ($user->email) {
            try {
                \Illuminate\Support\Facades\Mail::raw(
                    "کد ورود شما: {$code}",
                    function ($message) use ($user) {
                        $message->to($user->email)
                            ->subject('کد ورود یکبار مصرف');
                    }
                );
            } catch (\Exception $e) {
                Log::error('Email send error: ' . $e->getMessage());
            }
        }

        // برای تست در محیط development
        if (app()->environment('local')) {
            logger()->info("OTP Code for {$user->email}: {$code}");
        }
    }

    /**
     * Authenticate user with password or OTP
     *
     * @return LoginResponse|null
     */
    public function authenticate(): ?LoginResponse
    {
        try {
            // اگر هنوز در مرحله انتخاب identifier هستیم
            if ($this->loginMethod === 'identifier') {
                Notification::make()
                    ->warning()
                    ->title('لطفاً روش ورود را انتخاب کنید')
                    ->body('یکی از گزینه‌های "ورود با کد یکبار مصرف" یا "ورود با رمز عبور" را انتخاب کنید.')
                    ->send();
                return null;
            }

            $data = $this->form->getState();

            if ($this->loginMethod === 'password') {
                return $this->authenticateWithPassword($data);
            } elseif ($this->loginMethod === 'otp') {
                return $this->authenticateWithOtp($data);
            }

            return null;

        } catch (ValidationException $e) {
            Notification::make()
                ->danger()
                ->title('خطا در احراز هویت')
                ->body($e->getMessage())
                ->send();
            throw $e;
        } catch (\Exception $e) {
            Notification::make()
                ->danger()
                ->title('خطایی رخ داده است')
                ->body('لطفاً دوباره تلاش کنید.')
                ->send();
            Log::error('Authentication error: ' . $e->getMessage());
            return null;
        }
    }

    protected function authenticateWithPassword(array $data): ?LoginResponse
    {
        $user = $this->findUserByIdentifier($data['identifier']);

        if (!$user) {
            throw ValidationException::withMessages([
                'data.identifier' => 'کاربری با این مشخصات یافت نشد.',
            ]);
        }

        if (!Auth::attempt([
            'email' => $user->email,
            'password' => $data['password']
        ], $data['remember'] ?? false)) {
            throw ValidationException::withMessages([
                'data.password' => 'رمز عبور اشتباه است.',
            ]);
        }

        $user->update(['last_login_at' => now()]);

        session()->regenerate();

        Notification::make()
            ->success()
            ->title('ورود موفق')
            ->body('خوش آمدید!')
            ->send();

        return app(LoginResponse::class);
    }

    protected function authenticateWithOtp(array $data): ?LoginResponse
    {
        $user = $this->findUserByIdentifier($data['identifier']);

        if (!$user) {
            throw ValidationException::withMessages([
                'data.identifier' => 'کاربر یافت نشد.',
            ]);
        }

        $cachedOtp = cache()->get('otp_' . $user->id);

        if (!$cachedOtp) {
            throw ValidationException::withMessages([
                'data.otp' => 'کد منقضی شده است. لطفاً دوباره درخواست کنید.',
            ]);
        }

        if ($data['otp'] !== (string)$cachedOtp) {
            throw ValidationException::withMessages([
                'data.otp' => 'کد وارد شده نامعتبر است.',
            ]);
        }

        // حذف کد از کش
        cache()->forget('otp_' . $user->id);

        Auth::login($user, $data['remember'] ?? false);

        $user->update(['last_login_at' => now()]);

        session()->regenerate();

        Notification::make()
            ->success()
            ->title('ورود موفق')
            ->body('خوش آمدید!')
            ->send();

        return app(LoginResponse::class);
    }
}
