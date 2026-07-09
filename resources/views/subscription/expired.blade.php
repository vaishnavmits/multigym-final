<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Expired</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-white">
    <div class="mx-auto flex min-h-screen max-w-5xl items-center justify-center px-6 py-16">
        <div class="w-full rounded-3xl border border-white/10 bg-slate-900/80 p-8 shadow-2xl">
            <div class="inline-flex rounded-full bg-amber-500/15 px-3 py-1 text-sm font-semibold text-amber-300">Subscription required</div>
            <h1 class="mt-6 text-3xl font-semibold">Your subscription is no longer active.</h1>
            <p class="mt-3 max-w-2xl text-slate-400">Please renew or upgrade your plan to resume full access to your gym workspace.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('subscription.upgrade') }}" class="rounded-2xl bg-cyan-500 px-5 py-3 font-semibold text-slate-950">Renew or upgrade</a>
                <a href="{{ route('profile.edit') }}" class="rounded-2xl border border-white/10 px-5 py-3 font-semibold text-slate-200">Profile</a>
            </div>
        </div>
    </div>
</body>
</html>
