<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isNewEmail ? __('ms_lang.email_change_confirmation') : __('ms_lang.email_change_notification') }}</title>
    <style>
        /* Reset & Base Styles */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', Arial, sans-serif;
            background-color: #f9fafb;
            color: #374151;
            line-height: 1.6;
        }
        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .header {
            background: linear-gradient(90deg, #4f46e5, #6366f1);
            padding: 25px;
            text-align: center;
        }
        .header img {
            max-width: 120px;
            border-radius: 10px;
        }
        .content {
            padding: 35px 30px;
        }
        .content h1 {
            font-size: 24px;
            color: #111827;
            text-align: center;
            margin-bottom: 20px;
        }
        .content p {
            font-size: 15px;
            color: #4b5563;
            margin-bottom: 15px;
        }
        .info-box {
            background: #f3f4f6;
            padding: 15px 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
            font-size: 16px;
        }
        .info-box strong {
            color: #111827;
        }
        .footer {
            background: #f3f4f6;
            padding: 20px;
            font-size: 13px;
            color: #6b7280;
            text-align: center;
        }
        .footer a {
            color: #6b7280;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        .warning {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 12px 15px;
            margin: 20px 0;
            font-size: 14px;
        }
        .support-contact {
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 12px 15px;
            margin: 20px 0;
            font-size: 14px;
        }
        .support-email {
            color: #1d4ed8;
            font-weight: bold;
            text-decoration: none;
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
            <h1>{{ $isNewEmail ? __('ms_lang.email_change_confirmation') : __('ms_lang.email_change_notification') }}</h1>

            @if($isNewEmail)
                <p>{{ __('ms_lang.hello_there') }},</p>
                <p>{{ __('ms_lang.email_change_confirmation_message') }}</p>
                <div class="info-box">
                    {{ __('ms_lang.your_new_email_address_is') }}: <strong>{{ $newEmail }}</strong>
                </div>
            @else
                <p>{{ __('ms_lang.hello_there') }},</p>
                <p>{{ __('ms_lang.email_change_notification_message') }}</p>
                <div class="info-box">
                    {{ __('ms_lang.your_email_was_changed_to') }}: <strong>{{ $newEmail }}</strong>
                </div>

                <div class="warning">
                    {{ __('ms_lang.if_you_didnt_make_this_change') }}
                </div>
            @endif

            <div class="support-contact">
                {{ __('ms_lang.contact_support_at') }}
                <a href="mailto:{{ __('ms_lang.support_email') }}" class="support-email">
                    {{ __('ms_lang.support_email') }}
                </a>
            </div>

            <p>{{ __('ms_lang.best_regards') }},<br>{{ __('ms_lang.the_talamizarena_team') }}</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            &copy; {{ date('Y') }} TalamizArena. {{ __('ms_lang.all_rights_reserved') }}<br>
            <a href="https://talamizarena.com/privacy">{{ __('ms_lang.privacy_policy') }}</a> |
            <a href="https://talamizarena.com/terms">{{ __('ms_lang.terms_of_service') }}</a> |
            <a href="mailto:{{ __('ms_lang.support_email') }}">{{ __('ms_lang.contact_support') }}</a>
        </div>
    </div>
</body>
</html>
