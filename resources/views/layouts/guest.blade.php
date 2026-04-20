<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-cover bg-center relative"
         style="background-image: url('{{ asset('images/background-dishub.jpg') }}');">

        <div class="absolute inset-0 bg-blue-900/80 z-0"></div>

        <div class="relative z-10 mb-6 text-center">
            <a href="/" class="flex flex-col items-center group">
                <div class="p-3 bg-white/10 backdrop-blur-sm rounded-full mb-3 group-hover:bg-white/20 transition duration-300">
                    <img src="{{ asset('images/logo-dishub.png') }}" alt="Logo Dishub" class="w-20 h-20 drop-shadow-md">
                </div>
                <h2 class="text-3xl font-bold text-white tracking-wide">SIPERPOS</h2>
                <p class="text-blue-200 text-sm font-medium tracking-wider">DINAS PERHUBUNGAN SURAKARTA</p>
            </a>
        </div>

        <div class="relative z-10 w-full sm:max-w-md mt-2 px-8 py-8 bg-white shadow-2xl overflow-hidden sm:rounded-xl border border-gray-100">
            {{ $slot }}
        </div>

        <div class="relative z-10 mt-8 text-blue-200 text-xs">
            &copy; {{ date('Y') }} Dinas Perhubungan Kota Surakarta
        </div>
    </div>
</body>
</html>
