<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Pengaduan') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            background: #171923;
        }

        .guest-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            background:
                radial-gradient(circle at 15% 20%, rgba(83, 103, 232, .17), transparent 35%),
                radial-gradient(circle at 85% 80%, rgba(119, 114, 237, .13), transparent 35%),
                #171923;
        }

        .guest-brand {
            margin-bottom: 28px;
            text-align: center;
        }

        .guest-brand a {
            color: #ffffff;
            text-decoration: none;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .guest-brand span {
            color: #8580ff;
        }

        .guest-brand p {
            margin-top: 8px;
            color: #9298aa;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2.5px;
        }

        .guest-card {
            width: 100%;
            max-width: 450px;
            padding: 35px;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
        }

        @media (max-width: 480px) {
            .guest-card {
                padding: 25px 20px;
            }

            .guest-brand a {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>
    <div class="guest-wrapper">

        <div class="guest-brand">
            <a href="/">
                PENGADUAN<span>.</span>
            </a>
            <p>STUDENT COMPLAINT MANAGEMENT SYSTEM</p>
        </div>

        <div class="guest-card">
            {{ $slot }}
        </div>

    </div>
</body>
</html>
