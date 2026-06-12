<!DOCTYPE html>
<html lang="{{ App::getLocale() }}" dir="{{ App::isLocale('ar') ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <link rel="icon" href="{{ asset('uploads/logo-icon-square.png') }}">

    <title>
        @yield('title')
    </title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    {!! seo() !!}

    <!-- Meta Pixel Code -->
    <script>
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return; n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = []; t = b.createElement(e); t.async = !0;
            t.src = v; s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '1132184275657498');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=1132184275657498&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->

    <livewire:site::site.layouts.styles />
    @livewireStyles
    @stack('styles')

    <style>
        #loader {
            position: fixed;
            inset: 0;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 1;
            transition: opacity 0.6s ease;
        }

        #loader img {
            width: calc(100vw / 9);
            max-width: 150px;
            min-width: 60px;
            height: auto;
            animation: rotate 2s linear infinite;
            transition: all 1.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Logo moving to final position */
        #loader.moving img {
            transform: translate(calc(40vw), calc(-40vh)) scale(0.4);
            opacity: 0.3;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* Site wrapper hidden until ready */
        #slot-wrapper {
            opacity: 0;
            transition: opacity 0.8s ease;
        }

        #slot-wrapper.show {
            opacity: 1;
        }
    </style>

</head>




<body class="just-in-home">



    <!-- Loader -->
    <div id="loader" class="col-12">
        <img src="{{ asset('uploads/logo.png') }}" alt="Loading..." />
    </div>


    @if(Auth::check() && Auth::user()->role_id == 3)

        @php
            $prices = \App\Models\TeacherSubjectPrice::where('teacher_id', Auth::id())
                ->get();

            $price = 0;
            if (count($prices) > 0) {
                $max = $prices->max('hourly_rate');
                $min = $prices->min('hourly_rate');

                if ($max === $min) {
                    $price = $max;
                }

                $price = $max;

            } else {
                $price = 0;
        }@endphp

        @if($price < 1)
            <div class="alert alert-danger p-0 m-0 text-center">
                <a href="{{ url('/teacher/teacher-prices') }}" class="col-12">
                    {{ __('ms_lang.complete_your_pricing_info') }}
                </a>
            </div>
        @endif

    @endif


    <!-- Content Slot -->
    <main id="slot-wrapper">
        <livewire:site::site.layouts.navbar />
        {{ $slot ?? '' }}
    </main>

    <livewire:site::site.layouts.footer />
    <livewire:site::site.layouts.scripts />

    @livewireScripts


    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const loader = document.getElementById("loader");
            const slot = document.getElementById("slot-wrapper");


            window.addEventListener("load", () => {
                if (loader) {

                    setTimeout(() => {
                        loader.style.opacity = "0";
                    }, 800);


                    setTimeout(() => {
                        loader.style.display = "none";
                        if (slot) {
                            slot.classList.add("show");
                        }
                    }, 400);
                }
            });
        });
    </script>


    @stack('scripts')
    @stack('js')






</body>

</html>