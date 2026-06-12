<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ms_lang.email_change_verification') }}</title>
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
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        .verification-code {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            background: #f3f4f6;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 20px 0;
            color: #111827;
            letter-spacing: 2px;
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
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <img src="{{ asset('uploads/logo.png') }}" alt="TalamizArena Logo">
        </div>

        <div class="content">
            <h1>{{ __('ms_lang.email_change_verification') }}</h1>
            <p>{{ __('ms_lang.hello_there') }},</p>
            <p>{{ __('ms_lang.email_change_verification_message') }}</p>

            <p>{{ __('ms_lang.your_verification_code_is') }}:</p>
            <div class="verification-code">{{ $otp }}</div>

            <p>{{ __('ms_lang.if_you_didnt_request_email_change') }}</p>
            <p>{{ __('ms_lang.best_regards') }},<br>{{ __('ms_lang.the_talamizarena_team') }}</p>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} TalamizArena. {{ __('ms_lang.all_rights_reserved') }}<br>
            <a href="https://talamizarena.com/privacy">{{ __('ms_lang.privacy_policy') }}</a> |
            <a href="https://talamizarena.com/terms">{{ __('ms_lang.terms_of_service') }}</a>
        </div>
    </div>
</body>
</html>
