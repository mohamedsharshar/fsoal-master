<div>
        <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png" />
        <link rel="stylesheet" href="{{ asset('site/assets/css/plugins/fontawesome-6.css') }}" />
        <link rel="stylesheet" href="{{ asset('site/assets/css/plugins/swiper.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('site/assets/css/vendor/magnific-popup.css') }}" />

        <link rel="stylesheet" href="{{ asset('site/assets/css/b88d7245eb646b598606e1403596ad.css') }}" />
        <link rel="stylesheet" href="https://onlinetutoring.yo-coach.com/cache/10/cfadc38845165d5592255dde17c389.css" />
        <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />

        <link rel="stylesheet" href="{{ asset('site/assets/css/vendor/bootstrap.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('site/assets/css/vendor/jquery-ui.css') }}" />
        <link rel="stylesheet" href="{{ asset('site/assets/css/intlTelInput.css') }}" />
        <link rel="stylesheet" href="{{ asset('site/assets/css/icomoon.css') }}" />
        <link rel="stylesheet" href="{{ asset('site/assets/css/owl.css') }}" />
        <link rel="stylesheet" href="{{ asset('site/assets/css/chosen.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('site/assets/css/select2.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('site/assets/css/jquery.fancybox.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('site/assets/css/vendor/metismenu.css') }}" />
        <link rel="stylesheet" href="{{ asset('site/assets/css/style.css') }}" />

        <link rel="stylesheet" href="https://edublink.html.devsblink.com/assets/css/vendor/swiper-bundle.min.css" />

        <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css"
            rel="stylesheet" />

        <link rel="stylesheet" href="https://onlinetutoring.yo-coach.com/cache/10/cfadc38845165d5592255dde17c389.css" />
        <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />

        <link rel="stylesheet" href="{{ asset('site/assets/css/icomoon.css') }}" />
      
      
        @yield('styles')
        <style>
            .invalid-feedback {
                font-size: 12px;
                color: #dc3545;
                margin-top: 5px;
                display: none;
            }

            /* .is-invalid ~ .invalid-feedback {
                display: block !important;
            } */

            label.is-invalid {
                font-size: 12px;
                color: #dc3545;
                margin-top: 5px;
                display: block;
            }

            .error-message {
                font-size: 12px;
                color: #dc3545;
                margin-top: 5px;
                display: block;
            }

            .is-valid {
                border-color: #28a745 !important;
                background-color: #f8fff9;
            }

            .alert {
                border-radius: 8px;
                padding: 12px;
            }

            /* .error-message {
                color: #dc3545;
                font-size: 12px;
                margin-top: 5px;
                display: none;
            } */

            .error-message.show {
                display: block;
            }

            .single-input-wrapper input.error,
            .single-input-wrapper select.error {
                border-color: #dc3545;
            }

            .single-input-wrapper input.success,
            .single-input-wrapper select.success {
                border-color: #28a745;
            }

            .password-requirements {
                color: #6c757d;
                font-size: 11px;
                margin-top: 5px;
                display: block;
            }

            .age-warning .alert {
                background-color: #fff3cd;
                border: 1px solid #ffeaa7;
                color: #856404;
                padding: 12px;
                border-radius: 5px;
                margin-top: 10px;
            }

            .age-warning .alert i {
                margin-right: 8px;
            }

            .text-danger {
                color: #dc3545;
            }

            .text-blue {
                color: #007bff;
            }

            .rts-btn:disabled {
                opacity: 0.6;
                cursor: not-allowed;
            }

            .single-input-wrapper select {
                width: 100%;
                padding: 12px 15px;
                border: 1px solid #e0e0e0;
                border-radius: 5px;
                background-color: #fff;
                font-size: 14px;
                color: #333;
            }

            .single-input-wrapper select:focus {
                outline: none;
                border-color: #007bff;
                box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
            }

            .single-input-wrapper input[type="date"] {
                width: 100%;
                padding: 12px 15px;
                border: 1px solid #e0e0e0;
                border-radius: 5px;
                background-color: #fff;
                font-size: 14px;
                color: #333;
            }

            .single-input-wrapper input[type="date"]:focus {
                outline: none;
                border-color: #007bff;
                box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
            }

            .otpp-title {
            text-align: center;
            padding: 20px 0;
        }

        .otpp-title h2 {
            color: #333;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 24px;
        }

        .otpp-title h4 {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .otpp-title p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .otpp-input-group {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 30px 0;
            direction: ltr;
        }

        .otpp-input {
            width: 50px !important;
            height: 50px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            transition: all 0.3s ease;
            outline: none;
        }

        .otpp-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .otpp-input.is-valid {
            border-color: #28a745;
            background-color: #f8fff9;
        }

        .otpp-input.is-invalid {
            border-color: #dc3545;
            background-color: #fff5f5;
        }

        .resend-text {
            text-align: center;
            margin: 20px 0;
            font-size: 14px;
            color: #666;
        }

        .resend-link {
            color: #667eea;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
        }

        .resend-link:hover {
            text-decoration: underline;
        }

        .resend-link.disabled {
            color: #ccc;
            cursor: not-allowed;
            pointer-events: none;
        }

        #timer {
            color: #28a745;
            font-weight: 600;
        }

        #timer.expired {
            color: #dc3545;
        }

        .alert {
            border-radius: 10px;
            border: none;
            margin: 15px 0;
        }

        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }

        @media (max-width: 576px) {
            .otp-input-group {
                gap: 5px;
            }

            .otp-input {
                width: 40px !important;
                height: 40px;
                font-size: 16px;
            }
        }
        </style>
</div>
