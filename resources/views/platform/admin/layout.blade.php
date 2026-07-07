<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MultiGym Platform Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
<div class="flex min-h-screen">
    <aside class="hidden w-72 flex-col border-r border-white/10 bg-slate-950/95 lg:flex">
        <div class="border-b border-white/10 px-6 py-6">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400 via-sky-500 to-blue-600 text-lg font-bold text-slate-950">M</div>
                <div>
                    <div class="text-lg font-semibold text-white">MultiGym</div>
                    <div class="text-sm text-slate-400">Platform Admin</div>
                </div>
            </div>
        </div>
        <nav class="flex-1 space-y-2 px-4 py-6">
            @php($items = [
                ['label' => 'Dashboard', 'route' => 'platform.dashboard'],
                ['label' => 'Gyms', 'route' => 'platform.gyms'],
                ['label' => 'Plans', 'route' => 'platform.plans'],
                ['label' => 'Subscriptions', 'route' => 'platform.subscriptions'],
                ['label' => 'Users', 'route' => 'platform.users'],
                ['label' => 'Reports', 'route' => 'platform.reports'],
                ['label' => 'Settings', 'route' => 'platform.settings'],
            ])
            @foreach($items as $item)
                <a href="{{ route($item['route']) }}" class="flex items-center rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs($item['route']) ? 'bg-cyan-500/15 text-cyan-200' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">{{ $item['label'] }}</a>
            @endforeach
        </nav>
        <div class="border-t border-white/10 p-4 space-y-2">
            <a href="{{ route('profile.edit') }}" class="flex items-center justify-center rounded-2xl border border-white/10 px-4 py-3 text-sm font-medium text-slate-300 hover:bg-slate-900 hover:text-white">Profile</a>
            <a href="{{ route('platform.logout') }}" class="flex items-center justify-center rounded-2xl border border-white/10 px-4 py-3 text-sm font-medium text-slate-300 hover:bg-slate-900 hover:text-white">Logout</a>
        </div>
    </aside>

    <div class="flex-1">
        <header class="border-b border-white/10 bg-slate-950/70 backdrop-blur">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <div class="text-sm uppercase tracking-[0.3em] text-cyan-300">Platform</div>
                    <div class="text-xl font-semibold text-white">{{ config('app.name', 'MultiGym') }}</div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="rounded-full border border-white/10 bg-white/5 px-3 py-2 text-sm text-slate-300">Notifications</div>
                    <div class="rounded-full border border-white/10 bg-white/5 px-3 py-2 text-sm text-slate-300">{{ auth()->user()->name }}</div>
                </div>
            </div>
        </header>
        <main class="p-6 lg:p-8">
            @if(session('success'))
                <div class="mb-4 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-2xl border border-rose-500/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
