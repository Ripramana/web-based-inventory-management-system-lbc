<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>LITAM - @yield('title', 'Luna IT Asset Management')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen w-full flex flex-col sm:justify-center items-center bg-cover bg-center bg-no-repeat" 
            style="background-image: url('{{ asset('images/luna_loginbg.png') }}'); background-attachment: fixed;">
    
            <div class="absolute inset-0 bg-black/50 backdrop-blur-[1px]"></div>

            <div class="z-10 w-full sm:max-w-md px-8 py-8 bg-white shadow-2xl overflow-hidden sm:rounded-[2.5rem]">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
