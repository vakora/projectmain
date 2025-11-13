<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ورود به پنل مدیریت' }}</title>

    @filamentStyles
    @livewireStyles

    <link rel="stylesheet" href="{{ asset('backend/css/font.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Vazirmatn', 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .fi-input{
            font-family: 'Vazirmatn', 'Segoe UI', Tahoma, sans-serif;
        }

        .login-container {
            width: 100%;
            max-width: 900px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            min-height: 600px;
        }

        .left-panel {
            background: linear-gradient(135deg, #00d4aa 0%, #00b894 100%);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            width: 300%;
            height: 300%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: rotate 15s linear infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .logo-container {
            position: relative;
            z-index: 10;
            text-align: center;
        }

        .logo-text {
            font-size: 3rem;
            font-weight: 800;
            color: white;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .logo-subtitle {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .logo-description {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
        }

        .illustration {
            position: relative;
            z-index: 10;
            width: 280px;
            height: auto;
            margin-top: 2rem;
        }

        .right-panel {
            padding: 3rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .welcome-text {
            margin-bottom: 2rem;
        }

        .welcome-text h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 0.5rem;
        }

        .welcome-text p {
            color: #718096;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .method-buttons {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        button {
            font-family: "Vazirmatn";
            font-weight: 400;
        }

        .method-button {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .method-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .method-button-otp {
            background: linear-gradient(135deg, #00d4aa 0%, #00b894 100%);
            color: white;
        }

        .method-button-otp:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 212, 170, 0.3);
        }

        .method-button-password {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .method-button-password:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .submit-button {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #00d4aa 0%, #00b894 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 212, 170, 0.3);
        }

        .back-button {
            width: 100%;
            padding: 0.75rem;
            background: transparent;
            color: #718096;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.75rem;
        }

        .back-button:hover {
            border-color: #cbd5e0;
            color: #4a5568;
        }

        .otp-notice {
            margin-top: 1rem;
            padding: 1rem;
            background: #ebf8ff;
            border: 2px solid #bee3f8;
            border-radius: 12px;
            font-size: 0.875rem;
            color: #2c5282;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-links {
            margin-top: 2rem;
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e2e8f0;
        }

        .footer-links a {
            color: #718096;
            font-size: 0.875rem;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #00d4aa;
        }

        /* 🎨 استایل‌های سفارشی Checkbox - هماهنگ با طراحی */
        .fi-fo-field-wrp.remember-field {
            margin-bottom: 1rem !important;
            margin-top: 1.5rem !important;
        }

        .fi-fo-field-label {
            display: flex;
            align-items: center;
            cursor: pointer;
            margin: 0;
            user-select: none;
            transition: all 0.2s ease;
        }

        .fi-fo-field-label:hover {
            opacity: 0.9;
        }

        /* مخفی کردن checkbox پیش‌فرض و استایل سفارشی */
        .fi-checkbox-input {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            width: 22px;
            height: 22px;
            border: 2px solid #cbd5e0;
            border-radius: 6px;
            outline: none;
            cursor: pointer;
            position: relative;
            transition: all 0.3s ease;
            background-color: #f7fafc;
            margin-left: 10px;
            flex-shrink: 0;
        }

        .fi-checkbox-input:hover {
            border-color: #00d4aa;
            background-color: rgba(0, 212, 170, 0.05);
        }

        .fi-checkbox-input:checked {
            background: linear-gradient(135deg, #00d4aa 0%, #00b894 100%);
            border-color: #00b894;
            box-shadow: 0 4px 12px rgba(0, 212, 170, 0.3);
        }

        /* علامت تیک سفارشی */
        .fi-checkbox-input:checked::after {
            content: '';
            position: absolute;
            top: 3px;
            left: 7px;
            width: 5px;
            height: 10px;
            border: solid white;
            border-width: 0 2.5px 2.5px 0;
            transform: rotate(45deg);
            opacity: 1;
            animation: checkmark-appear 0.3s ease;
        }

        @keyframes checkmark-appear {
            0% {
                opacity: 0;
                transform: rotate(45deg) scale(0);
            }

            100% {
                opacity: 1;
                transform: rotate(45deg) scale(1);
            }
        }

        /* استایل برای label text */
        .fi-fo-field-label-content {
            font-size: 0.9rem;
            color: #4a5568;
            font-weight: 500;
            cursor: pointer;
            transition: color 0.2s ease;
            font-family: 'Vazirmatn', sans-serif;
        }

        .fi-fo-field-label:hover .fi-fo-field-label-content {
            color: #00b894;
        }

        /* حالت disabled */
        .fi-checkbox-input:disabled {
            cursor: not-allowed;
            opacity: 0.5;
            background-color: #e2e8f0;
            border-color: #cbd5e0;
        }

        .fi-checkbox-input:disabled+.fi-fo-field-label-content {
            cursor: not-allowed;
            opacity: 0.5;
            color: #a0aec0;
        }

        /* حالت focus برای accessibility */
        .fi-checkbox-input:focus-visible {
            outline: 3px solid rgba(0, 212, 170, 0.3);
            outline-offset: 2px;
        }

        /* انیمیشن کلیک */
        .fi-checkbox-input:active {
            transform: scale(0.95);
        }

        /* Override Filament Form Styles */
        .fi-fo-field-wrp {
            margin-bottom: 1rem !important;
        }

        .fi-fo-field-wrp-label {
            font-size: 0.875rem !important;
            font-weight: 500 !important;
            color: #4a5568 !important;
            margin-bottom: 0.5rem !important;
        }

        .fi-input-wrp {
            background: #f7fafc !important;
            border-radius: 12px !important;
        }

        .fi-input {
            border: 2px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 0.875rem 1rem !important;
            font-size: 0.95rem !important;
            background: #f7fafc !important;
            transition: all 0.3s ease !important;
            width: 100%;
        }

        .fi-input:focus {
            border-color: #00d4aa !important;
            background: white !important;
            box-shadow: 0 0 0 3px rgba(0, 212, 170, 0.1) !important;
            outline: none !important;
        }

        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .left-panel {
                min-height: 200px;
                padding: 2rem;
            }

            .illustration {
                width: 180px;
            }

            .right-panel {
                padding: 2rem 1.5rem;
            }

            .method-buttons {
                flex-direction: column;
            }
            .fi-fo-field-label-col{
                margin:  20px 0 !important;
            }
            /* Checkbox responsive */
            .fi-checkbox-input {
                width: 20px;
                height: 20px;
            }

            .fi-fo-field-label-content {
                font-size: 0.85rem;
            }
        }
    </style>
</head>

<body>
    {{ $slot }}

    @filamentScripts
    @livewireScripts
</body>

</html>
