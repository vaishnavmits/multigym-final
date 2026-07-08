<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MultiGym  | Gym Management for Operators</title>
    <meta name="description" content="MultiGym is a gym management platform with tenant-aware gym operations, memberships, trainers, attendance, payments and subscription plans." />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 antialiased">
    <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(34,211,238,0.18),_transparent_25%),radial-gradient(circle_at_top_right,_rgba(99,102,241,0.16),_transparent_22%),linear-gradient(180deg,_#020617_0%,_#060b18_55%,_#050812_100%)]">
        <x-navbar />
        <x-hero :dashboard-metrics="$dashboardMetrics" :modules="$features" />
        <x-feature-section :features="$features" />
        <x-why-choose-section />
        <x-trust-section />
        <x-pricing-section :plans="$plans" />
        <x-about-section :modules="$features" />
        <x-footer />
    </div>
</body>
</html>
