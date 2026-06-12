<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Cancellation Notice</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f4f4f4;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .header {
            background-color: #e53e3e;
            padding: 20px;
            text-align: center;
        }
        .header img {
            max-width: 150px;
            height: auto;
            border-radius: 8px;
        }
        .content {
            padding: 30px;
            text-align: left;
        }
        .content h1 {
            color: #1a202c;
            font-size: 26px;
            margin-top: 0;
            margin-bottom: 20px;
            text-align: center;
        }
        .content p {
            font-size: 16px;
            margin-bottom: 15px;
            color: #4a5568;
        }
        .notice-box {
            background-color: #fed7d7;
            border-left: 4px solid #e53e3e;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .class-details {
            background-color: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
        }
        .class-details h3 {
            margin-top: 0;
            color: #2d3748;
        }
        .button-container {
            text-align: center;
            margin: 25px 0;
        }
        .button {
            display: inline-block;
            background-color: #4f46e5;
            color: #ffffff;
            padding: 12px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 17px;
            transition: background-color 0.3s ease;
        }
        .button:hover {
            background-color: #4338ca;
        }
        .footer {
            background-color: #e2e8f0;
            padding: 20px;
            text-align: center;
            font-size: 13px;
            color: #718096;
        }
        .footer a {
            color: #718096;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        @media only screen and (max-width: 620px) {
            .content {
                padding: 20px;
            }
            .content h1 {
                font-size: 22px;
            }
            .button {
                padding: 10px 20px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <table role="presentation" cellspacing="0" cellpadding="0" width="100%" class="header">
            <tr>
                <td>
                    <img src="{{ asset('uploads/logo.png') }}" alt="TalamizArena Logo">
                </td>
            </tr>
        </table>

        <!-- Content -->
        <table role="presentation" cellspacing="0" cellpadding="0" width="100%" class="content">
            <tr>
                <td>
                    <h1>Your wallet has been topped up</h1>
                    <p>Hello <strong>{{ $user->name ?? 'there' }}</strong>,</p>

                    <div class="notice-box">
                        <p><strong>Important:</strong> Your wallet has been topped up successfully on {{ now()->format('F j, Y') }}!</p>
                    </div>

                    <div class="class-details">
                        <h3>Your wallet :</h3>
                        <p><strong>Amount added:</strong>{{ $amount }} @lang('ms_lang.sar')</p>
                        <p><strong>Bonus Amount added:</strong>{{ $bonus }} @lang('ms_lang.sar')</p>
                        <p><strong>Your current balance:</strong>{{ $total }} @lang('ms_lang.sar') ({{ "$details[0] + $details[1]" }})</p>
                    </div>
                </td>
            </tr>
        </table>

        <table role="presentation" cellspacing="0" cellpadding="0" width="100%" class="footer">
            <tr>
                <td>
                    &copy; {{ date('Y') }} {{env('APP_NAME')}}. All rights reserved.<br>
                    <a href="{{ env('APP_URL').'/privacy' }}">Privacy Policy</a> |
                    <a href="{{ env('APP_URL').'/terms'}}">Terms of Service</a>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
