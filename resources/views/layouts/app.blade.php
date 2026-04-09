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
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&display=swap" rel="stylesheet">
<style>
    h1, h2, h3, .font-bloodmoon, nav span {
        font-family: 'Cinzel', serif !important;
    }
</style>
</head>
 <body class="font-bloodmoon antialiased text-white">
        <div class="min-h-screen bg-gradient-to-br from-[#121212] via-[#2a0505] to-[#121212]">
            @include('layouts.navigation')

            <!-- Page Heading -->
    @isset($header)
    <header class="bg-[#1a1a1a]/50 border-b border-sun-gold/10 shadow-2xl">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-sun-gold font-bloodmoon uppercase tracking-widest text-2xl">
            {{ $header }}
        </div>
    </header>
@endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
