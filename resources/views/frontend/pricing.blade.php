@extends('layouts.frontend')

@section('title', 'Pricing | Lollitech SMS')

@section('content')
    <section class="bg-gradient-to-b from-emerald-50 to-white py-20">
        <div class="mx-auto max-w-7xl px-6 text-center lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Pricing</p>
            <h1 class="mx-auto mt-3 max-w-3xl text-4xl font-semibold tracking-normal text-slate-950 sm:text-5xl">Simple plans for growing schools.</h1>
            <p class="mx-auto mt-5 max-w-2xl text-lg leading-8 text-slate-600">Choose the support level that fits your school network. Every plan includes core assessment and report card workflows.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
        <div class="grid gap-5 lg:grid-cols-3">
            @foreach ([
                ['Starter', 'For a single school getting organized.', 'Contact us', ['Student records', 'Assessments', 'Report cards', 'Basic fee tracking']],
                ['Growth', 'For schools with deeper academic operations.', 'Most popular', ['Teacher assignments', 'Promotion workflow', 'Subject level controls', 'Priority onboarding']],
                ['Network', 'For owners managing multiple schools.', 'Custom', ['Multi-school management', 'Owner admin panel', 'Advanced reporting support', 'Dedicated setup help']],
            ] as [$name, $summary, $badge, $items])
                <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="text-xl font-semibold">{{ $name }}</h2>
                        <span class="rounded-lg bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">{{ $badge }}</span>
                    </div>
                    <p class="mt-4 min-h-12 text-sm leading-6 text-slate-600">{{ $summary }}</p>
                    <div class="mt-8 text-3xl font-semibold">Custom quote</div>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex w-full justify-center rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Talk to us</a>
                    <ul class="mt-6 grid gap-3 text-sm text-slate-700">
                        @foreach ($items as $item)
                            <li class="flex gap-3">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </section>
@endsection
