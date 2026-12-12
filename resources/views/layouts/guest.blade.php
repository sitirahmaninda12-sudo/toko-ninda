<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Toko Rajut Ninda') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .tk-bg { background: linear-gradient(135deg, #fde4ee 0%, #dcecfb 100%); }
            .tk-card { background: #ffffff; border-radius: 16px; box-shadow: 0 6px 20px rgba(111, 150, 200, .25); }
            .tk-brand { font-size: 1.8rem; font-weight: 800; color: #a63b6c; text-decoration: none; }
            .tk-brand small { display: block; text-align: center; font-size: .7rem; letter-spacing: 1.6px; text-transform: uppercase; color: #3f6fa8; }
            .bg-gray-800 { background-color: #3f6fa8 !important; }
            .bg-gray-800:hover, .hover\:bg-gray-700:hover { background-color: #2f5a8c !important; }
            a.underline { color: #3f6fa8; }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 tk-bg">
            <div>
                <a href="/" class="tk-brand">Toko Rajut Ninda<small>Rajutan Handmade</small></a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 tk-card overflow-hidden">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>