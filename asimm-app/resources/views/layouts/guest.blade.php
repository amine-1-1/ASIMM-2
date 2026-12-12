<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>ASIMM</title>

        <link href="{{ url('assets/img/tabimg.png') }}" rel="icon">

        <!-- Polices du site public (Roboto, Raleway, Montserrat) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Raleway:wght@500;600;700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-asimm-text antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-asimm-light">
            <div>
                <a href="{{ url('index.html') }}" aria-label="Retour au site ASIMM">
                    <x-application-logo class="h-16 w-auto" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white shadow-md overflow-hidden sm:rounded-lg border-t-4 border-asimm-500">
                {{ $slot }}
            </div>

            <p class="mt-6 text-sm">
                <a href="{{ url('index.html') }}" class="text-asimm-text hover:text-asimm-500 underline underline-offset-2">Retour au site</a>
            </p>
        </div>
    </body>
</html>
