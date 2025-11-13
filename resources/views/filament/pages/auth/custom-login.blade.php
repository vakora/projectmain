<div class="login-container">
    <!-- Left Panel: Logo & Illustration -->
    <div class="left-panel">
        <div class="logo-container">
            <div class="logo-text">{{ config('app.name') }} </div>
            <h2 class="logo-subtitle">پنل مدیریت فروشنده</h2>
            <p class="logo-description">به پنل فروش خود خوش آمدید</p>
        </div>

        <!-- Illustration SVG -->
        <svg class="illustration" viewBox="0 0 400 300" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Character Circle Background -->
            <circle cx="200" cy="120" r="80" fill="rgba(255,255,255,0.2)"/>

            <!-- Character Head -->
            <circle cx="200" cy="100" r="35" fill="#FFD700"/>

            <!-- Character Body -->
            <ellipse cx="200" cy="165" rx="40" ry="50" fill="#FFD700"/>

            <!-- Mobile Phone -->
            <rect x="170" y="140" width="30" height="50" rx="5" fill="white"/>
            <rect x="173" y="143" width="24" height="40" rx="2" fill="#00d4aa"/>
            <circle cx="185" cy="188" r="2" fill="white"/>

            <!-- Email Icon -->
            <rect x="240" y="160" width="40" height="30" rx="5" fill="white" opacity="0.8"/>
            <path d="M 245 165 L 260 175 L 275 165" stroke="#00d4aa" stroke-width="2" fill="none"/>

            <!-- Decorative Dots -->
            <circle cx="100" cy="80" r="4" fill="rgba(255,255,255,0.5)"/>
            <circle cx="300" cy="100" r="6" fill="rgba(255,255,255,0.5)"/>
            <circle cx="120" cy="200" r="5" fill="rgba(255,255,255,0.5)"/>
            <circle cx="280" cy="220" r="4" fill="rgba(255,255,255,0.5)"/>
        </svg>
    </div>

    <!-- Right Panel: Form -->
    <div class="right-panel">
        <div class="welcome-text">
            <h1>ورود به حساب</h1>
        </div>

        <form wire:submit="authenticate" id="authenticate">
            {{ $this->form }}

            @if($loginMethod === 'identifier')
                <div class="method-buttons">
                    <button
                        wire:click.prevent="selectOtpMethod"
                        type="button"
                        class="method-button method-button-otp"
                    >
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                        </svg>
                        ورود با کد یکبار مصرف
                    </button>

                    <button
                        wire:click.prevent="selectPasswordMethod"
                        type="button"
                        class="method-button method-button-password"
                    >
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                        ورود با رمز عبور
                    </button>
                </div>
            @else
                <button type="submit" class="submit-button">
                    ورود
                </button>

                <button
                    wire:click.prevent="backToIdentifier"
                    type="button"
                    class="back-button"
                >
                    ← بازگشت
                </button>
            @endif

            @if($loginMethod === 'otp')
                <div class="otp-notice">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                    </svg>
                    کد یکبار مصرف به شماره موبایل و ایمیل شما ارسال شد.
                </div>
            @endif
        </form>

        <div class="footer-links">
            <a href="#">راهنمای ثبت‌نام</a>
            <a href="#">تماس با پشتیبانی</a>
        </div>
    </div>
</div>
