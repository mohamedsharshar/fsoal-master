<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email Address</title>
    <style>
        /* Basic Reset & Body Styles */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', Arial, sans-serif; /* Using Inter as per instructions, with fallbacks */
            line-height: 1.6;
            color: #333333;
            background-color: #f4f4f4;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        /* Container Styles */
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* Header Styles */
        .header {
            background-color: #6366f1; /* Tailwind indigo-500 */
            padding: 20px;
            text-align: center;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }
        .header img {
            max-width: 150px;
            height: auto;
            border-radius: 8px; /* Rounded corners for the logo */
        }

        /* Content Area Styles */
        .content {
            padding: 30px;
            text-align: left;
        }
        .content h1 {
            color: #1a202c; /* Tailwind gray-900 */
            font-size: 28px;
            margin-top: 0;
            margin-bottom: 20px;
            text-align: center;
        }
        .content p {
            font-size: 16px;
            margin-bottom: 15px;
            color: #4a5568; /* Tailwind gray-700 */
        }

        /* Call to Action Button */
        .button-container {
            text-align: center;
            margin-top: 25px;
            margin-bottom: 25px;
        }
        .button {
            display: inline-block;
            background-color: #4f46e5; /* Tailwind indigo-600 */
            color: #ffffff;
            padding: 12px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 17px;
            transition: background-color 0.3s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .button:hover {
            background-color: #4338ca; /* Darker indigo on hover */
        }

        /* Footer Styles */
        .footer {
            background-color: #e2e8f0; /* Tailwind gray-200 */
            padding: 20px;
            text-align: center;
            font-size: 13px;
            color: #718096; /* Tailwind gray-500 */
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
        }
        .footer a {
            color: #718096;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }

        /* Responsive Styles */
        @media only screen and (max-width: 620px) {
            .email-container {
                margin: 0;
                border-radius: 0;
            }
            .content {
                padding: 20px;
            }
            .content h1 {
                font-size: 24px;
            }
            .button {
                padding: 10px 20px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
  
 <div class="email-container">
        <table role="presentation" cellspacing="0" cellpadding="0" width="100%" class="header">
            <tr>
                <td style="text-align: center; padding: 20px;">
                    <img src="{{ asset('uploads/logo.png') }}" alt="Company Logo" style="max-width: 150px; height: auto; display: block; margin: 0 auto; border-radius: 8px;">
                </td>
            </tr>
        </table>
        <table role="presentation" cellspacing="0" cellpadding="0" width="100%" class="content">
            <tr>
                <td style="padding: 30px; text-align: left;">
                    <h1 style="color: #1a202c; font-size: 28px; margin-top: 0; margin-bottom: 20px; text-align: center;">إعادة تعيين كلمة المرور الخاصة بك</h1>
                    <p style="font-size: 16px; margin-bottom: 15px; color: #4a5568;">
                      @php
                        $user = \App\Models\User::where('email', $verificationData->email)->first();

                      @endphp
                        مرحباً <strong>{{$user->name ?? 'هناك' }}</strong>،
                    </p>
                    <p style="font-size: 16px; margin-bottom: 15px; color: #4a5568;">
                        لقد تلقينا طلبًا لإعادة تعيين كلمة المرور لحسابك.
                        لإعادة تعيين كلمة المرور الخاصة بك، يرجى النقر على الزر أدناه:
                    </p>

                    <div class="button-container">
                        <a href="{{ env('APP_URL').'/verify-password-callback/'.$verificationData->token}}" class="button" style="display: inline-block; background-color: #4f46e5; color: #ffffff; padding: 12px 25px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 17px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);">
                            إعادة تعيين كلمة المرور
                        </a>
                    </div>

                    <p style="font-size: 16px; margin-bottom: 15px; color: #4a5568;">
                        إذا لم يعمل الزر أعلاه، يمكنك أيضاً نسخ الرابط التالي ولصقه في متصفح الويب الخاص بك:
                    </p>
                    <p style="font-size: 14px; word-break: break-all; color: #666666;">
                        <a href="{{ env('APP_URL').'/verify-password-callback/'.$verificationData->token}}" style="color: #4f46e5; text-decoration: underline;">{{ env('APP_URL').'/verify-password-callback/'.$verificationData->token.'/'.$verificationData->email}}</a>
                    </p>
                    <p style="font-size: 16px; margin-bottom: 15px; color: #4a5568;">
                        إذا لم تطلب إعادة تعيين كلمة المرور، يرجى تجاهل هذا البريد الإلكتروني.
                    </p>
                    <p style="font-size: 16px; margin-bottom: 0; color: #4a5568;">
                        مع خالص التقدير،<br>
                        فريق {{ env('APP_NAME')}}
                    </p>
                </td>
            </tr>
        </table>

        <table role="presentation" cellspacing="0" cellpadding="0" width="100%" class="footer">
            <tr>
                <td style="padding: 20px; text-align: center; font-size: 13px; color: #718096;">
                    &copy; {{ date('Y') }} {{env('APP_NAME')}}. All rights reserved.<br>
                    <a href="{{ env('APP_URL').'/privacy' }}">Privacy Policy</a> | 
                    <a href="{{ env('APP_URL').'/terms'}}">Terms of Service</a>
                </td>
            </tr>
        </table>
    </div>


</body>
</html>
