<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MultiGym Platform</title>
    <meta name="description" content="MultiGym Platform administration interface." />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="min-h-screen bg-slate-950">
        <header class="border-b border-white/10 bg-slate-950/90">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
                <div>
                    <p class="text-xs uppercase tracking-[0.35em] text-cyan-300">Platform module</p>
                    <h1 class="text-lg font-semibold text-white">MultiGym Platform</h1>
                </div>
                <a href="{{ route('platform.login') }}" class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm text-slate-100 transition hover:bg-white/10">Login</a>
            </div>
        </header>

        <main class="mx-auto max-w-7xl p-6 lg:p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>
