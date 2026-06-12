<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ session('error_title', 'Error') }}</title>
    <style>
        /* Reset & base */
        * {
            box-sizing: border-box;
        }
        body, html {
            margin: 0; padding: 0; height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f0f4f8, #d9e2ec);
            color: #334155;
        }
        .container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            text-align: center;
        }
        img.logo {
            max-width: 180px;
            margin-bottom: 30px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }
        h1 {
            font-size: 2.8rem;
            color: #ef4444; /* Tailwind red-500 */
            margin-bottom: 20px;
            letter-spacing: 1px;
        }
        p {
            font-size: 1.2rem;
            line-height: 1.6;
            margin-bottom: 40px;
            max-width: 480px;
            color: #475569; /* Slate-600 */
        }
        a.btn-back {
            text-decoration: none;
            background: #3b82f6; /* Tailwind blue-500 */
            color: white;
            padding: 14px 36px;
            border-radius: 9999px; /* pill shape */
            font-weight: 600;
            box-shadow: 0 4px 14px rgb(59 130 246 / 0.5);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }
        a.btn-back:hover {
            background: #2563eb; /* blue-600 */
            box-shadow: 0 6px 20px rgb(37 99 235 / 0.7);
        }
        @media (max-width: 480px) {
            h1 {
                font-size: 2rem;
            }
            p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

  
    <div class="container">
        <img src="{{ asset('uploads/logo.png') }}" alt="Site Logo" class="logo" />

        <h1>{{ session('error_title', __('ms_lang.error')) }}</h1>

        <p>{{ session('error_body', __('ms_lang.unknown_error')) }}</p>

        <a href="{{ url()->previous() }}" class="btn-back" aria-label="Go back to previous page">Go Back</a>
    </div>
</body>
</html>
