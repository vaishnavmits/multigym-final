<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full bg-slate-50 text-slate-900 antialiased" x-data="{ sidebarOpen: false, dark: false }">
        @php
            $currentUser = auth()->user();
            $accessService = app(\App\Services\SubscriptionAccessService::class);
            $isDemoMode = session('demo_mode') || in_array(optional($currentUser)->email, ['demo-owner@example.com', 'demo-trainer@example.com', 'demo-member@example.com'], true);
            $role = optional($currentUser)->role ?? '';
            $canViewReports = $accessService->canUseFeature('reports');
            $canViewRevenue = $accessService->canUseFeature('analytics');
        @endphp

        <!-- @if($isDemoMode)
            <div class="fixed inset-x-0 top-0 z-[60] border-b border-cyan-400/20 bg-cyan-400/10 px-4 py-3 text-center text-sm font-medium text-cyan-50 backdrop-blur-xl sm:px-6">
                <div class="font-semibold">Demo Mode</div>
                <div>You are viewing sample data.</div>
                <div>Changes are disabled.</div>
            </div> -->
            <!-- <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const patterns = ['add', 'create', 'edit', 'delete', 'import', 'export', 'upload', 'settings save', 'subscription changes', 'subscription'];
                    const shouldHide = (value) => {
                        const text = (value || '').toLowerCase();
                        return patterns.some((pattern) => text.includes(pattern));
                    };

                    document.querySelectorAll('a, button, input[type="submit"], input[type="button"]').forEach((element) => {
                        const label = [element.textContent, element.value, element.getAttribute('title'), element.getAttribute('aria-label')].join(' ');
                        if (shouldHide(label)) {
                            element.style.display = 'none';
                            element.setAttribute('disabled', 'disabled');
                        }
                    });
                });
            </script>
        @endif -->

        <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(37,99,235,0.12),_transparent_32%),linear-gradient(135deg,_#f8fbff_0%,_#f8fafc_100%)]">
            <div class="flex min-h-screen">
                <aside class="hidden lg:flex lg:w-72 lg:flex-col lg:justify-between border-r border-slate-200/80 bg-slate-950 text-slate-100 shadow-2xl">
                    <div>
                        <div class="flex items-center gap-3 px-6 py-7 border-b border-white/10">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-400 text-lg font-semibold shadow-lg">M</div>
                            <div>
                                <p class="text-lg font-semibold">MultiGym</p>
                                <p class="text-sm text-slate-400">Admin Console</p>
                            </div>
                        </div>

                        <nav class="space-y-1 px-3 py-5">
                            @php $navItems = [
                                ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'home'],
                                ['label' => 'Gyms', 'route' => 'gyms.index', 'icon' => 'building'],
                                ['label' => 'Owners', 'route' => 'owners.index', 'icon' => 'users'],
                                ['label' => 'Trainers', 'route' => 'trainers.index', 'icon' => 'sparkles'],
                                ['label' => 'Members', 'route' => 'members.index', 'icon' => 'user-group'],
                                ['label' => 'Membership Plans', 'route' => 'memberships.index', 'icon' => 'credit-card'],
                                ['label' => 'Attendance', 'route' => 'attendances.index', 'icon' => 'calendar'],
                                ['label' => 'Payments', 'route' => 'payments.index', 'icon' => 'wallet'],
                                ['label' => 'Workout Plans', 'route' => 'workout-plans.index', 'icon' => 'dumbbell'],
                                ['label' => 'Reports', 'route' => 'reports.index', 'icon' => 'chart-bar'],
                                ['label' => 'Revenue', 'route' => 'revenue.index', 'icon' => 'trending-up'],
                                ['label' => 'Settings', 'route' => 'profile.edit', 'icon' => 'cog'],
                            ]; @endphp

                            @foreach($navItems as $item)
                                @php $isAdminOnly = in_array($item['label'], ['Gyms','Owners']); @endphp
                                @if((!$isAdminOnly || $role === 'admin') && ($item['label'] !== 'Reports' || $canViewReports) && ($item['label'] !== 'Revenue' || $canViewRevenue))
                                    <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-2xl px-3 py-2.5 text-sm font-medium transition hover:bg-white/10 {{ request()->routeIs($item['route']) ? 'bg-blue-600/80 text-white shadow-lg' : 'text-slate-300 hover:text-white' }}">
                                        @switch($item['icon'])
                                            @case('home')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11.5 12 4l9 7.5V20a1 1 0 0 1-1 1h-4v-6H8v6H4a1 1 0 0 1-1-1z"/></svg>@break
                                            @case('building')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 21V7l8-3 8 3v14M4 10h16M8 14h2m4 0h2"/></svg>@break
                                            @case('users')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 19a3 3 0 0 0-2.9-2H10.9A3 3 0 0 0 8 19m8 0v-1a3 3 0 0 0-3-3h-2a3 3 0 0 0-3 3v1m8 0h2m-2 0H6m8-10a3 3 0 1 0-6 0 3 3 0 0 0 6 0Zm6 5a2 2 0 1 0-4 0 2 2 0 0 0 4 0Z"/></svg>@break
                                            @case('sparkles')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m5 14 2.6-5.2a1 1 0 0 1 1.8 0L12 14l4.6-5.2a1 1 0 0 1 1.8 0L21 14l-4 2.8a1 1 0 0 1-1.4-.4L15 13l-2.3 3.4a1 1 0 0 1-1.7 0L9 13l-1.2 3.4a1 1 0 0 1-1.4 Tender shadow-lg.4L3 14Z"/></svg>@break
                                            @case('user-group')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 19a3 3 0 0 0-3-3h-2a3 3 0 0 0-3 3m8 0v-1a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v1m8 0h2m-2 0H6m8-10a3 3 0 1 0-6 0 3 3 0 0 0 6 0Z"/></svg>@break
                                            @case('credit-card')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5A2.5 2.5 0 0 1 5.5 5h13A2.5 2.5 0 0 1 21 7.5v9A2.5 2.5 0 0 1 18.5 19h-13A2.5 2.5 0 0 1 3 16.5zM3 10h18"/></svg>@break
                                            @case('calendar')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3v3M17 3v3M4 8h16M6 5h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/></svg>@break
                                            @case('wallet')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zM4 10h16"/></svg>@break
                                            @case('dumbbell')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 8h2v8H6zM16 8h2v8h-2zM8 10h8M8 14h8M5 6h2m10 0h2M5 18h2m10 0h2"/></svg>@break
                                            @case('chart-bar')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 19V10m7 9V5m7 14v-7"/></svg>@break
                                            @case('trending-up')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m3 16 4-4 4 2 6-8 4 4"/></svg>@break
                                            @case('cog')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m9 6a6 6 0 1 0 0-12 6 6 0 0 0 0 12Z"/></svg>@break
                                        @endswitch
                                        <span>{{ $item['label'] }}</span>
                                    </a>
                                @endif
                            @endforeach
                        </nav>
                    </div>

                    <div class="border-t border-white/10 p-5 text-sm text-slate-400">
                        <p class="font-medium text-slate-200">Signed in as</p>
                        <p class="mt-1 text-white">{{ optional($currentUser)->name ?? 'User' }}</p>
                        <form method="POST" action="{{ route('logout') }}" class="mt-3">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 rounded-xl border border-white/10 px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                                Log Out
                            </button>
                        </form>
                    </div>
                </aside>

                <div class="flex-1">
                    <!-- CHANGED HERE: Removed bg-white/85 and backdrop-blur-xl to use solid white bg -->
                    <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white">
                        <div class="flex items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                            <div class="flex items-center gap-3">
                                <button class="rounded-2xl border border-slate-200 bg-white p-2 text-slate-600 shadow-sm lg:hidden" @click="sidebarOpen = !sidebarOpen">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                                </button>
                                <div>
                                    <p class="text-sm font-medium text-blue-600">Premium fitness workspace</p>
                                    <h2 class="text-lg font-semibold text-slate-900">{{ ucfirst($role) }} Dashboard</h2>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <label class="hidden items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-500 sm:flex">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                                    <input class="bg-transparent outline-none" placeholder="Search" />
                                </label>
                                <button class="rounded-2xl border border-slate-200 bg-white p-2.5 text-slate-600 shadow-sm">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1"/></svg>
                                </button>
                                <button class="rounded-2xl border border-slate-200 bg-white p-2.5 text-slate-600 shadow-sm" @click="dark = !dark">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m9 6a6 6 0 1 0 0-12 6 6 0 0 0 0 12Z"/></svg>
                                </button>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-3 py-2 shadow-sm">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-cyan-400 font-semibold text-white">{{ strtoupper(substr(optional($currentUser)->name ?? 'U', 0, 1)) }}</div>
                                    <div class="hidden sm:block">
                                        <p class="text-sm font-semibold text-slate-800">{{ optional($currentUser)->name ?? 'User' }}</p>
                                        <p class="text-xs text-slate-500">{{ ucfirst($role) }}</p>
                                    </div>
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" title="Log out" class="rounded-2xl border border-slate-200 bg-white p-2.5 text-slate-600 shadow-sm transition hover:border-rose-200 hover:text-rose-600">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </header>

                    <main class="p-4 sm:p-6 lg:p-8">
                        @include('components.demo-mode-alert')
                        {{ $slot }}
                    </main>

                    <footer class="px-4 pb-6 pt-2 text-center text-sm text-slate-500 sm:px-6 lg:px-8">
                        © {{ date('Y') }} MultiGym. Built for modern fitness operations.
                    </footer>
                </div>
            </div>

            <div x-show="sidebarOpen" x-transition class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" @click="sidebarOpen = false"></div>
            <div x-show="sidebarOpen" x-transition class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-950 p-4 text-slate-100 lg:hidden">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-400 font-semibold">M</div>
                        <div>
                            <p class="font-semibold">MultiGym</p>
                            <p class="text-sm text-slate-400">Admin Console</p>
                        </div>
                    </div>
                    <button @click="sidebarOpen = false" class="rounded-xl p-2 text-slate-300 hover:bg-white/10">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <nav class="mt-5 space-y-1">
                    @foreach([
                        ['label' => 'Dashboard', 'route' => 'dashboard'],
                        ['label' => 'Gyms', 'route' => 'gyms.index'],
                        ['label' => 'Owners', 'route' => 'owners.index'],
                        ['label' => 'Trainers', 'route' => 'trainers.index'],
                        ['label' => 'Members', 'route' => 'members.index'],
                        ['label' => 'Membership Plans', 'route' => 'memberships.index'],
                        ['label' => 'Attendance', 'route' => 'attendances.index'],
                        ['label' => 'Payments', 'route' => 'payments.index'],
                        ['label' => 'Workout Plans', 'route' => 'workout-plans.index'],
                        ['label' => 'Reports', 'route' => 'reports.index'],
                        ['label' => 'Revenue', 'route' => 'revenue.index'],
                    ] as $item)
                        @if(($role === 'admin' || !in_array($item['label'], ['Gyms','Owners'])) && ($item['label'] !== 'Reports' || $canViewReports) && ($item['label'] !== 'Revenue' || $canViewRevenue))
                            <a href="{{ route($item['route']) }}" class="flex items-center rounded-2xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs($item['route']) ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">{{ $item['label'] }}</a>
                        @endif
                    @endforeach
                </nav>
                <form method="POST" action="{{ route('logout') }}" class="mt-4 border-t border-white/10 pt-4">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 rounded-2xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </body>
</html>