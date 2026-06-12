<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share on Social Media</title>
    <!-- Font Awesome for icons -->
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .share-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        .share-text {
            color: #374151;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .share-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: center;
        }

        .share-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .share-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .whatsapp {
            background-color: #22c55e;
        }

        .whatsapp:hover {
            background-color: #16a34a;
        }

        .facebook {
            background-color: #2563eb;
        }

        .facebook:hover {
            background-color: #1d4ed8;
        }

        .email {
            background-color: #eab308;
        }

        .email:hover {
            background-color: #ca8a04;
        }

        .copy-link {
            background-color: #374151;
            border: none;
            cursor: pointer;
        }

        .copy-link:hover {
            background-color: #1f2937;
        }

        .tooltip {
            position: relative;
        }

        .tooltip-text {
            visibility: hidden;
            width: 120px;
            background-color: #555;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            margin-left: -60px;
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 0.8rem;
        }

        .tooltip:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }
    </style>
</head>

<body>
    <div class="share-container">
        <p class="share-text">
            @lang('ms_lang.choose platform to share')
        </p>

        <div class="share-buttons">
            <!-- WhatsApp -->
            <a href="https://wa.me/?text=Join me on this platform! Check out this link: {{ $link }}"
                target="_blank" class="share-button whatsapp tooltip">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" fill="white">
                    <path
                        d="M240 363.3L240 576L356 576L356 363.3L442.5 363.3L460.5 265.5L356 265.5L356 230.9C356 179.2 376.3 159.4 428.7 159.4C445 159.4 458.1 159.8 465.7 160.6L465.7 71.9C451.4 68 416.4 64 396.2 64C289.3 64 240 114.5 240 223.4L240 265.5L174 265.5L174 363.3L240 363.3z" />
                </svg>
                <span class="tooltip-text">@lang('ms_lang.share_on_whatsapp')</span>
            </a>

            <!-- Facebook -->
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $link }}" target="_blank"
                class="share-button facebook tooltip">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" fill="white">
                    <path
                        d="M240 363.3L240 576L356 576L356 363.3L442.5 363.3L460.5 265.5L356 265.5L356 230.9C356 179.2 376.3 159.4 428.7 159.4C445 159.4 458.1 159.8 465.7 160.6L465.7 71.9C451.4 68 416.4 64 396.2 64C289.3 64 240 114.5 240 223.4L240 265.5L174 265.5L174 363.3L240 363.3z" />
                </svg>
                <span class="tooltip-text">@lang('ms_lang.share_on_facebook')</span>
            </a>

            <!-- Email -->
            <a href="mailto:?subject=Join me!&body=Join me on this platform! Check out this link: {{ $link }}"
                class="share-button email tooltip">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" fill="white">
                    <path
                        d="M240 363.3L240 576L356 576L356 363.3L442.5 363.3L460.5 265.5L356 265.5L356 230.9C356 179.2 376.3 159.4 428.7 159.4C445 159.4 458.1 159.8 465.7 160.6L465.7 71.9C451.4 68 416.4 64 396.2 64C289.3 64 240 114.5 240 223.4L240 265.5L174 265.5L174 363.3L240 363.3z" />
                </svg>
                <span class="tooltip-text">@lang('ms_lang.share_via_email')</span>
            </a>

            <!-- Copy Link -->
            <button x-data-link="{{ $link }}" class="share-button copy-link tooltip" id="copy-link">
                <i class="far fa-copy"></i>
                <span class="tooltip-text">@lang('ms_lang.copy_link')</span>
            </button>
        </div>
    </div>


    <script>
        document.getElementById('copy-link').addEventListener('click', function() {
            const link = this.getAttribute('x-data-link');

            navigator.clipboard.writeText(link)
            alert('Link copied to clipboard!');
        });
    </script>

</body>

</html>
