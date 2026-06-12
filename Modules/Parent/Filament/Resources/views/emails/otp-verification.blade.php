<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <style>
        
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('uploads/logo.png') }}" alt="{{ $appName }} Logo">
        </div>

        <!-- Content -->
        <div class="content">
            <h1>Verify Your Email Address</h1>
            <p>Hello <strong>{{ $user->name ?? 'there' }}</strong>,</p>
            <p>Thank you for registering with <strong>{{ $appName }}</strong> 🎉<br>
               To complete your registration and activate your account, please use the OTP code below:</p>

            <p>Your One-Time Password (OTP) is:</p>
            <div class="verification-code">{{ $otp }}</div>

            <div class="expiry-notice">
                <strong>Note:</strong> This OTP will expire on {{ \Carbon\Carbon::createFromTimestamp($expiresAt)->format('F j, Y \a\t g:i A') }}
            </div>

            <p>Enter this code on the verification page to complete your registration.</p>

            <p>If you didn't request this verification code, please ignore this email.</p>

            <p>Best regards,<br>The <strong>{{ $appName }}</strong> Team</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            &copy; {{ date('Y') }} {{ $appName }}. All rights reserved.<br>
            <a href="{{ $appUrl }}/privacy">Privacy Policy</a> |
            <a href="{{ $appUrl }}/terms">Terms of Service</a>
        </div>
    </div>
</body>
</html>
