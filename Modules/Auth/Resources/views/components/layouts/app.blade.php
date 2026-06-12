<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>




<!-- CSS -->

  <!-- Bootstrap CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">

<!-- Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css" rel="stylesheet" />








        <link rel="shortcut icon" type="image/x-icon" href="{{asset('auth/assets/images/favicon.png')}}" />
        <link rel="stylesheet" href="{{ asset('auth/assets/css/plugins/fontawesome-6.css') }}" />
        <link rel="stylesheet" href="{{ asset('auth/assets/css/plugins/swiper.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('auth/assets/css/vendor/magnific-popup.css') }}" />

        <link rel="stylesheet" href="{{ asset('auth/assets/css/b88d7245eb646b598606e1403596ad.css') }}" />
        <link rel="stylesheet" href="https://onlinetutoring.yo-coach.com/cache/10/cfadc38845165d5592255dde17c389.css" />
        <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />

        <link rel="stylesheet" href="{{ asset('auth/assets/css/vendor/bootstrap.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('auth/assets/css/vendor/jquery-ui.css') }}" />
        <link rel="stylesheet" href="{{ asset('auth/assets/css/intlTelInput.css') }}"/>
        <link rel="stylesheet" href="{{ asset('auth/assets/css/icomoon.css') }}" />
        <link rel="stylesheet" href="{{ asset('auth/assets/css/owl.css') }}" />
        <link rel="stylesheet" href="{{ asset('auth/assets/css/chosen.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('auth/assets/css/select2.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('auth/assets/css/jquery.fancybox.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('auth/assets/css/vendor/metismenu.css') }}" />
        <link rel="stylesheet" href="{{ asset('auth/assets/css/style.css') }}" />

        <link rel="stylesheet" href="https://edublink.html.devsblink.com/assets/css/vendor/swiper-bundle.min.css" />

        <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" rel="stylesheet" />



    <!-- Fonts -->
    {{-- <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/css/intlTelInput.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> --}}

    {{-- <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
    </style> --}}

    @livewireStyles
</head>
<body>
    <div class="container p-0 p-0">
        {{-- @yield('content')  ماتغيرهاش سيب كل حاجه زى ماهى --}} 
        {{$slot}}
    </div>

    <!-- Bootstrap JS -->
    @livewireScripts





    <script src="{{ asset('auth/assets/js/vendor/jquery.min.js') }}"></script>

    <script src="{{ asset('auth/assets/js/vendor/jquery-ui.js') }}"></script>

    <script src="{{ asset('auth/assets/js/vendor/metismenu.js') }}"></script>

    <script src="{{ asset('auth/assets/js/vendor/magnifying-popup.js') }}"></script>

    <script src="{{ asset('auth/assets/js/plugins/swiper.js') }}"></script>

    <script src="{{ asset('auth/assets/js/plugins/counterup.js') }}"></script>

    <script src="{{ asset('auth/assets/js/vendor/waypoint.js') }}"></script>

    <script src="{{ asset('auth/assets/js/vendor/waw.js') }}"></script>

    <script src="{{ asset('auth/assets/js/plugins/isotop.js') }}"></script>

    <script src="{{ asset('auth/assets/js/plugins/imagesloaded.pkgd.min.js') }}"></script>

    <script src="{{ asset('auth/assets/js/plugins/resizer-sensor.js') }}"></script>

    <script src="{{ asset('auth/assets/js/plugins/sticky-sidebar.js') }}"></script>

    <script src="{{ asset('auth/assets/js/plugins/twinmax.js') }}"></script>

    <script src="{{ asset('auth/assets/js/vendor/chroma.min.js') }}"></script>


    <script src="{{ asset('auth/assets/js/plugins/bootstrap.min.js') }}"></script>

    <script src="{{ asset('auth/assets/js/plugins/contact.form.js') }}"></script>

    <script src="{{ asset('auth/assets/js/plugins/calender.js') }}"></script>

    <script src="{{ asset('auth/assets/js/uploadimage.js') }}"></script>

    <script src="{{ asset('auth/assets/js/intlTelInput.js') }}"></script>
    <script src="{{ asset('auth/assets/js/chosen.jquery.min.js') }}"></script>
    <script src="{{ asset('auth/assets/js/select2.min.js') }}"></script>
    <script src="{{ asset('auth/assets/js/jquery.fancybox.js') }}"></script>

    <script src="{{ asset('auth/assets/js/owl.js') }}"></script>

    <script src="{{ asset('auth/assets/js/dark.js') }}"></script>
    <script src="{{ asset('auth/assets/js/deznav-init.js') }}"></script>
    <script src="{{ asset('auth/assets/js/main.js') }}"></script>
    <script src="{{ asset('auth/assets/js/newmain.js') }}"></script>

    <script src="https://edublink.html.devsblink.com/assets/js/vendor/sal.min.js"></script>

    <script src="https://edublink.html.devsblink.com/assets/js/vendor/easypie.js"></script>
    <script src="https://edublink.html.devsblink.com/assets/js/vendor/imageloaded.min.js"></script>
    <script src="https://edublink.html.devsblink.com/assets/js/vendor/lightbox.min.js"></script>

    <script src="https://onlinetutoring.yo-coach.com/js/aos.js"></script>

    <script src="{{ asset('auth/assets/js/74f.js') }}"></script>
    <script src="{{ asset('auth/assets/js/main2.js') }}"></script>

    <script src="{{ asset('auth/assets/js/paralax.min.js') }}"></script>
    <script src="{{ asset('auth/assets/js/paralax-scroll.min.js') }}"></script>

    <script src="{{ asset('auth/assets/js/plugins/swiper.js') }}"></script>
    <!-- auth Scripts -->
    <script src="{{ asset('auth/assets/js/app.js') }}"></script>





    
  <!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    @stack('scripts')


    {{-- <script>
        var input = document.querySelector("#phone");
        window.intlTelInput(input, {

            separateDialCode: true,
            utilsScript: "js/utils.js",
        });
    </script> --}}


    {{-- @yield('js') --}}



    {{-- <script>
    function togglePasswordVisibility() {
        const input = document.getElementById('password');
        const icon = document.getElementById('passwordToggleIcon');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script> --}}
</body>
</html>
