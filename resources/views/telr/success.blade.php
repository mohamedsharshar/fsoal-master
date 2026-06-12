@extends('site::layouts.master')

@section('title')
{{ __('ms_lang.foasol') }}
@endsection

@section('content')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عملية الدفع ناجحة</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Include full CSS from your template here... */
    </style>
</head>
<body>
    <div class="container">
        <div class="header success">
            <div class="icon success">✔️</div>
            <h1>عملية الدفع ناجحة</h1>
        </div>

        <div class="content">
            <p class="message">شكرًا لك! تم معالجة دفعتك بنجاح.</p>

            <div class="details">
                <div class="detail-row">
                    <span class="detail-label">رقم الطلب</span>
                    <span class="detail-value">123456</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">رقم المرجع</span>
                    <span class="detail-value">TELR-7890</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">المبلغ</span>
                    <span class="detail-value">150.00 AED</span>
                </div>
            </div>

            <div class="buttons">
                <a href="{{ route('home') }}" class="btn btn-primary">العودة للرئيسية</a>
            </div>
        </div>
    </div>
</body>
</html>
@endsection
