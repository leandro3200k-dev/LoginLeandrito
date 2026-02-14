<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
       <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-cover bg-center bg-no-repeat"
     style="background-image: url('banderascz.png');"> <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white/20 backdrop-blur-lg border border-white/30 shadow-2xl overflow-hidden sm:rounded-2xl">

        <div class="flex flex-col items-center justify-center mb-6">
    <a href="/">
        <x-application-logo class="w-20 h-20 shadow-lg" />
    </a>

    <h1 class="mt-4 text-2xl font-bold text-white tracking-wide text-center uppercase">
        Clínica Santa Cruz
    </h1>

    <div class="w-16 h-1 bg-green-500 mt-2 rounded-full"></div>
</div>

        <div class="text-white">
            {{ $slot }}
        </div>
    </div>
</div>
    </body>
</html>
