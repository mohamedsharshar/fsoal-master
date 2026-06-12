<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ms_lang.email_verification_code') }}</title>
    <style>
        /* Reset & Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            background-color: #f9fafb;
            color: #374151;
            line-height: 1.6;
            padding: 20px;
        }

        /* RTL Support */
        [dir="rtl"] {
            font-family: 'Cairo', 'Inter', Arial, sans-serif;
        }

        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            padding: 30px 25px;
            text-align: center;
        }

        .header img {
            max-width: 140px;
            height: auto;
            border-radius: 10px;
        }

        /* Content */
        .content {
            padding: 40px 35px;
        }

        .content h1 {
            font-size: 26px;
            color: #111827;
            text-align: center;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .greeting {
            font-size: 16px;
            color: #374151;
            margin-bottom: 20px;
        }

        .content p {
            font-size: 15px;
            color: #4b5563;
            margin-bottom: 16px;
            line-height: 1.7;
        }

        /* OTP Box */
        .otp-box {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 2px solid #3b82f6;
            padding: 25px 20px;
            border-radius: 12px;
            margin: 30px 0;
            text-align: center;
        }

        .otp-label {
            font-size: 14px;
            color: #1e40af;
            font-weight: 600;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .otp-code {
            font-size: 36px;
            font-weight: 800;
            color: #1e3a8a;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
            margin: 10px 0;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .otp-validity {
            font-size: 13px;
            color: #6b7280;
            margin-top: 12px;
            font-style: italic;
        }

        /* Info Box */
        .info-box {
            background: #f3f4f6;
            padding: 18px 20px;
            border-radius: 8px;
            margin: 25px 0;
            font-size: 15px;
            color: #374151;
        }

        .info-box strong {
            color: #111827;
            font-weight: 600;
        }

        /* Warning Box */
        .warning {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px 18px;
            margin: 25px 0;
            font-size: 14px;
            color: #78350f;
            border-radius: 6px;
        }

        [dir="rtl"] .warning {
            border-left: none;
            border-right: 4px solid #f59e0b;
        }

        .warning strong {
            color: #92400e;
            display: block;
            margin-bottom: 5px;
        }

        /* Support Box */
        .support-contact {
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 15px 18px;
            margin: 25px 0;
            font-size: 14px;
            color: #1e40af;
            border-radius: 6px;
        }

        [dir="rtl"] .support-contact {
            border-left: none;
            border-right: 4px solid #3b82f6;
        }

        .support-email {
            color: #1d4ed8;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            margin-top: 5px;
        }

        .support-email:hover {
            text-decoration: underline;
        }

        /* Security Tips */
        .security-tips {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
        }

        .security-tips h3 {
            font-size: 16px;
            color: #111827;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .security-tips ul {
            list-style: none;
            padding: 0;
        }

        .security-tips li {
            font-size: 14px;
            color: #4b5563;
            padding: 6px 0;
            padding-left: 20px;
            position: relative;
        }

        [dir="rtl"] .security-tips li {
            padding-left: 0;
            padding-right: 20px;
        }

        .security-tips li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #10b981;
            font-weight: bold;
        }

        [dir="rtl"] .security-tips li:before {
            left: auto;
            right: 0;
        }

        /* Signature */
        .signature {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 15px;
            color: #374151;
        }

        /* Footer */
        .footer {
            background: #f3f4f6;
            padding: 25px 20px;
            font-size: 13px;
            color: #6b7280;
            text-align: center;
            line-height: 1.8;
        }

        .footer a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 500;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .footer-links {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #d1d5db;
        }

        /* Responsive */
        @media only screen and (max-width: 600px) {
            body {
                padding: 10px;
            }

            .email-container {
                margin: 15px auto;
            }

            .content {
                padding: 30px 20px;
            }

            .content h1 {
                font-size: 22px;
            }

            .otp-code {
                font-size: 28px;
                letter-spacing: 6px;
            }

            .header {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('uploads/logo.png') }}" alt="TalamizArena Logo">
        </div>

        <!-- Content -->
        <div class="content">
            <h1>{{ __('ms_lang.email_verification_code') }}</h1>

            <p class="greeting">
                {{ __('ms_lang.hello_person', ['name' => $user->name ?? __('ms_lang.valued_user')]) }},
            </p>

            <p>
                {{ __('ms_lang.verification_code_request_message') }}
            </p>

            <p>
                {{ __('ms_lang.use_code_below_to_verify') }}
            </p>

            <!-- OTP Code Box -->
            <div class="otp-box">
                <div class="otp-label">
                    {{ __('ms_lang.your_verification_code') }}
                </div>
                <div class="otp-code">
                    {{ $verificationData->code }}
                </div>
                <div class="otp-validity">
                    {{ __('ms_lang.code_valid_for_minutes', ['minutes' => 60]) }}
                </div>
            </div>

            <!-- Email Info -->
            <div class="info-box">
                {{ __('ms_lang.this_code_sent_to') }}: <strong>{{ $user->email }}</strong>
            </div>

            <!-- Security Warning -->
            <div class="warning">
                <strong>⚠️ {{ __('ms_lang.security_warning') }}</strong>
                {{ __('ms_lang.never_share_verification_code') }}
            </div>

            <!-- Security Tips -->
            <div class="security-tips">
                <h3>🔒 {{ __('ms_lang.security_tips') }}</h3>
                <ul>
                    <li>{{ __('ms_lang.tip_dont_share_code') }}</li>
                    <li>{{ __('ms_lang.tip_verify_request') }}</li>
                    <li>{{ __('ms_lang.tip_check_url') }}</li>
                    <li>{{ __('ms_lang.tip_contact_support_if_suspicious') }}</li>
                </ul>
            </div>

            <!-- Support Contact -->
            <div class="support-contact">
                {{ __('ms_lang.didnt_request_this') }}
                <br>
                {{ __('ms_lang.contact_support_immediately') }}
                <a href="mailto:{{ __('ms_lang.support_email') }}" class="support-email">
                    {{ __('ms_lang.support_email') }}
                </a>
            </div>

            <!-- Signature -->
            <div class="signature">
                <p>
                    {{ __('ms_lang.best_regards') }},<br>
                    <strong>{{ __('ms_lang.the_talamizarena_team') }}</strong>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div>
                &copy; {{ date('Y') }} TalamizArena. {{ __('ms_lang.all_rights_reserved') }}
            </div>
            <div class="footer-links">
                <a href="{{ env('APP_URL').'/privacy' }}">{{ __('ms_lang.privacy_policy') }}</a> |
                <a href="{{ env('APP_URL').'/terms'}}">{{ __('ms_lang.terms_of_service') }}</a> |
                <a href="mailto:{{ __('ms_lang.support_email') }}">{{ __('ms_lang.contact_support') }}</a>
            </div>
            <div style="margin-top: 15px; font-size: 12px; color: #9ca3af;">
                {{ __('ms_lang.email_automated_message') }}
            </div>
        </div>
    </div>
</body>
</html>
