<div>


    <title>
        @if(app()->getLocale() == 'ar')
        الصفحة غير موجودة
        @else
        Page Not Found
        @endif
    </title>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc; /* Tailwind gray-50 */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }
        .container {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        .icon {
            font-size: 80px;
            margin-bottom: 20px;
            color: #ef4444; /* Tailwind red-500 */
        }
        h1 {
            font-size: 48px;
            font-weight: 700;
            color: #1f2937; /* Tailwind gray-900 */
            margin-bottom: 15px;
        }
        p {
            font-size: 18px;
            color: #4b5563; /* Tailwind gray-700 */
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .button {
            display: inline-block;
            background-color: #4f46e5; /* Tailwind indigo-600 */
            color: #ffffff;
            padding: 14px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 18px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .button:hover {
            background-color: #4338ca; /* Darker indigo on hover */
            transform: translateY(-2px);
        }
        .button:active {
            transform: translateY(0);
        }
    </style>
    <div class="container">
        <!-- Icon or Illustration -->
        <div class="icon">
            &#128549; <!-- Sad Face Emoji -->
        </div>

        <!-- Main Heading -->
        <h1>
            @if(app()->getLocale() == 'ar')
            الصفحة غير موجودة - 404
            @else
            404 - Page Not Found
            @endif
        </h1>


        <!-- Message -->
        @if($meettingNOTfound)
        <p style="text-align: justify;">

            @if(app()->getLocale() == 'ar')
            يبدو أن الاجتماع الذي تبحث عنه غير موجود، لم يبدأ بعد، أو انتهى بالفعل.
            يرجى التحقق من رابطك وحاول مرة أخرى.
            @else
            It seems that the meeting you are looking for does not exist, has not started yet, or has already finished.
            Please check your link and try again.
            @endif
        </p>

        @elseif($userNotEnrolled)
        <p style="text-align: justify">
            @if(app()->getLocale() == 'ar')
            عذراً! لا يمكنك الدخول إلى هذه الصفحة. يجب عليك التسجيل في الاجتماع أولاً.
            @else
            Sorry! You cannot access this page. You must enroll in the meeting first.
            @endif
        </p>


        @elseif($userExistINMeeting)
        <p style="text-align: justify">
            @if(app()->getLocale() == 'ar')
            هذا المستخدم موجود بالفعل فى الاجتماع
            @else
            This user already exists in the meeting.
            @endif
        </p>

        @elseif($maxStudents)
            <p style="text-align: justify;">
                @if (app()->getLocale() == 'ar')
                    تم تحديد العدد الأقصى للطلاب في هذه الجلسة.
                @else
                    The maximum number of students for this session has been reached.
                @endif
            </p>

         @else

        <p style="text-align: justify;">
            @if(app()->getLocale() == 'ar')
            عذراً! يبدو أن الصفحة التي تبحث عنها غير موجودة.
            ربما تم نقلها أو حذفها.
            @else
            Oops! It looks like the page you're looking for doesn't exist.
            It might have been moved or deleted.
            @endif
        </p>

        @endif
        <!-- Call to Action Button -->
        <a href="/" class="button">
            @if(app()->getLocale() == 'ar')
            العودة إلى الصفحة الرئيسية
            @else
            Go to Homepage
            @endif
        </a>
    </div>



</div>
