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
    <body class="min-h-screen bg-[#08111F] font-sans text-slate-100 antialiased">
        @include('layouts.site-header')

        <div class="relative min-h-screen overflow-hidden bg-[#08111F] px-4 py-10 sm:px-6 lg:px-8">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-72 bg-[radial-gradient(circle_at_top_left,_rgba(14,165,233,0.14),_transparent_35%)] blur-3xl"></div>
            <div class="pointer-events-none absolute left-1/2 top-24 h-72 w-72 -translate-x-1/2 rounded-full bg-cyan-500/15 blur-3xl"></div>
            <div class="pointer-events-none absolute right-0 top-32 h-60 w-60 rounded-full bg-sky-500/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-10 left-0 h-80 w-80 rounded-full bg-blue-500/10 blur-3xl"></div>

            <main class="relative mx-auto flex min-h-[calc(100vh-88px)] max-w-7xl items-center">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
