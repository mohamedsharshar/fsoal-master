<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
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
        .button {
            background-color: #4f46e5;
            color: #ffffff !important;
            padding: 14px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 2px 6px rgba(79,70,229,0.4);
        }
        .button:hover {
            background-color: #4338ca;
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
        .link {
            font-size: 14px;
            color: #2563eb;
            word-break: break-all;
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
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('uploads/logo.png') }}" alt="TalamizArena Logo">
        </div>

        <!-- Content -->
        <div class="content">
            <h1>Verify Your Email Address</h1>
            <p>Hello <strong>{{ $user->name ?? 'there' }}</strong>,</p>
            <p>Thank you for registering with <strong>TalamizArena</strong> 🎉<br>
               To complete your registration and activate your account, please verify your email address:</p>

          @if($verificationData && $verificationData->type == 'teacher')
            <div class="button-container">
                <a href="{{ config('app.url') .'/register/' . $verificationData->type.'/'.$verificationData->token}}" class="button">Continue Registration</a>
            </div>
          @endif
            <p>Your verification code is:</p>
            <div class="verification-code">{{ $verificationData->code }}</div>

          @if($verificationData && $verificationData->type == 'teacher')  
            <p>If the button above doesn’t work, copy and paste this link into your browser:</p>
            <p class="link">{{ config('app.url') .'/register/' . $verificationData->type.'/'.$verificationData->token}}</p>
          @endif
            <p>If you didn’t register, you can safely ignore this email.</p>
            <p>Best regards,<br>The <strong>TalamizArena</strong> Team</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            &copy; {{ date('Y') }} {{env('APP_NAME')}}. All rights reserved.<br>
                    <a href="{{ config('app.url').'/privacy' }}">Privacy Policy</a> | 
                    <a href="{{ config('app.url').'/terms'}}">Terms of Service</a>
        </div>
    </div>
</body>
</html>
