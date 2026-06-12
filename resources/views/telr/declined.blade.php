<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فشلت عملية الدفع</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Include full CSS from your template here... */
    </style>
</head>
<body>
    <div class="container">
        <div class="header declined">
            <div class="icon declined">❌</div>
            <h1>فشلت عملية الدفع</h1>
        </div>

        <div class="content">
            <p class="message">نأسف! لم يتم قبول دفعتك. يرجى المحاولة مرة أخرى أو استخدام وسيلة دفع مختلفة.</p>

            <div class="buttons">
                <a href="{{ route('home') }}" class="btn btn-secondary">العودة للرئيسية</a>
                <a href="{{ url()->previous() }}" class="btn btn-primary">إعادة المحاولة</a>
            </div>
        </div>
    </div>
</body>
</html>
