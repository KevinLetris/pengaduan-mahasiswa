<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Pengaduan Mahasiswa') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --gryph-dark: #171923;
                --gryph-blue: #5367e8;
                --gryph-purple: #7772ed;
                --gryph-bg: #f1f2f7;
                --gryph-text: #252938;
            }

            * {
                box-sizing: border-box;
            }

            body {
                font-family: 'Inter', sans-serif;
                background: var(--gryph-bg);
                color: var(--gryph-text);
                -webkit-font-smoothing: antialiased;
            }

            .min-h-screen {
                background:
                    radial-gradient(circle at 90% 5%, rgba(119, 114, 237, .08), transparent 25%),
                    var(--gryph-bg) !important;
            }

            main {
                min-height: calc(100vh - 80px);
            }

            button, a {
                transition: all .2s ease;
            }

            ::selection {
                background: var(--gryph-purple);
                color: white;
            }
        </style>
    </head>

    <body class="font-sans antialiased">
        <div class="min-h-screen">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white shadow-sm border-b border-gray-200">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
