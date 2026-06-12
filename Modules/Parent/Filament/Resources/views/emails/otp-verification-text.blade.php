Email Verification - {{ $appName }}

Hello {{ $user->name ?? 'there' }},

Thank you for registering with {{ $appName }}.
To complete your registration and activate your account, please use the OTP code below:

Your One-Time Password (OTP) is: {{ $otp }}

Note: This OTP will expire on {{ \Carbon\Carbon::createFromTimestamp($expiresAt)->format('F j, Y \a\t g:i A')  }}

Enter this code on the verification page to complete your registration.

If you didn't request this verification code, please ignore this email.

Best regards,
The {{ $appName }} Team

---
© {{ date('Y') }} {{ $appName }}. All rights reserved.
Privacy Policy: {{ $appUrl }}/privacy
Terms of Service: {{ $appUrl }}/terms
