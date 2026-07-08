@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-6xl px-6 py-20 lg:px-8">
    <div class="text-center">
        <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Frequently asked questions</p>
        <h1 class="mt-4 text-4xl font-semibold text-white sm:text-5xl">Answers to the questions gym operators ask most.</h1>
        <p class="mt-4 text-base leading-8 text-slate-400">Get clarity on subscriptions, security, branches, and platform setup.</p>
    </div>

    <div class="mt-16 space-y-4">
        @php
            $faqs = [
                ['question'=>'How does the platform work?','answer'=>'MultiGym is delivered via the cloud. You manage gyms and members without hosting software locally, and your data stays secure in the platform.'],
                ['question'=>'Can I upgrade later?','answer'=>'Yes. Start with a smaller plan and scale as your gym grows. Upgrades are designed for seamless transitions.'],
                ['question'=>'Can I manage multiple branches?','answer'=>'Absolutely. MultiGym supports branch-level management so you can run one or many locations from a single platform.'],
                ['question'=>'How secure is my data?','answer'=>'The platform is designed with tenant isolation and secure role-based access, so each gym’s data is separated and protected.'],
                ['question'=>'Can I use my own domain?','answer'=>'Yes. The platform supports custom domain configuration as part of future tenant provisioning and branding.'],
            ];
        @endphp

        @foreach($faqs as $faq)
            <details class="group rounded-[2rem] border border-white/10 bg-slate-950/90 p-6 shadow-2xl shadow-slate-950/40">
                <summary class="flex cursor-pointer items-center justify-between gap-4 text-lg font-semibold text-white">{{ $faq['question'] }}<span class="text-slate-400 transition group-open:rotate-180">+</span></summary>
                <p class="mt-4 text-sm leading-7 text-slate-300">{{ $faq['answer'] }}</p>
            </details>
        @endforeach
    </div>
</div>
@endsection
