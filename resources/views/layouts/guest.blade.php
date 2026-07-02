<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 font-sans text-slate-900 antialiased">
        <style>.hero-section{display:none}</style>
        @include('layouts.site-header')

        <div class="flex min-h-screen items-center justify-center bg-[radial-gradient(circle_at_top_left,_rgba(59,130,246,0.18),_transparent_35%),linear-gradient(135deg,_#f8fbff_0%,_#eef4ff_45%,_#f8fafc_100%)] px-4 py-12 sm:px-6 lg:px-8">
            <div class="w-full max-w-md overflow-hidden rounded-[32px] border border-white/70 bg-white/80 p-8 shadow-[0_25px_90px_rgba(15,23,42,0.12)] backdrop-blur">
                <div class="mb-8 flex justify-center">
                    <a href="/" class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-900 text-white shadow-lg shadow-slate-900/20">
                        <x-application-logo class="h-8 w-8 fill-current" />
                    </a>
                </div>
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
