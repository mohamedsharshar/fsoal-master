<!DOCTYPE html>
<html lang="{{ App::getLocale() }}" dir="{{ App::isLocale('ar') ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <title>
        @yield('title')
    </title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    {!! seo() !!}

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
