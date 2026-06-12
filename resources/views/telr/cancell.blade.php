<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تم إلغاء الدفع</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Include full CSS from your template here... */
    </style>
</head>
<body>
    <div class="container">
        <div class="header cancelled">
            <div class="icon cancelled">⚠️</div>
            <h1>تم إلغاء الدفع</h1>
        </div>

        <div class="content">
            <p class="message">لقد قمت بإلغاء عملية الدفع. لم يتم خصم أي مبلغ.</p>

            <div class="buttons">
                <a href="{{ route('home') }}" class="btn btn-secondary">العودة للرئيسية</a>
                <a href="{{ url()->previous() }}" class="btn btn-primary">إعادة المحاولة</a>
            </div>
        </div>
    </div>
</body>
</html>
