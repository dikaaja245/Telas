<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TELAS Sekolah') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        <meta name="theme-color" content="#2F4156">
        <link rel="manifest" href="{{ asset('manifest.json') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-192.png') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js').catch(() => {});
                });
            }
        </script>

        <style>
            body.login-body {
                font-family: 'Manrope', sans-serif;
                margin: 0;
            }

            @keyframes login-float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-9px); }
            }

            .login-float {
                animation: login-float 5.5s ease-in-out infinite;
            }

            @keyframes login-drift {
                0%, 100% { transform: translateX(0); }
                50% { transform: translateX(18px); }
            }

            .login-cloud {
                animation: login-drift 18s ease-in-out infinite;
            }

            .login-cloud-delayed {
                animation: login-drift 22s ease-in-out infinite reverse;
            }
        </style>
    </head>
    <body class="login-body antialiased">
        {{ $slot }}
    </body>
</html>
