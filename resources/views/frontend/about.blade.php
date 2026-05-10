@extends('layouts.frontend')

@section('title', 'About | Lollitech SMS')

@section('content')
    <section class="bg-slate-950 py-20 text-white">
        <div class="mx-auto grid max-w-7xl gap-12 px-6 lg:grid-cols-2 lg:items-center lg:px-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-emerald-300">About</p>
                <h1 class="mt-3 text-4xl font-semibold tracking-normal sm:text-5xl">Built around how schools actually move through the year.</h1>
                <p class="mt-6 text-lg leading-8 text-slate-300">Lollitech SMS is designed for school leaders who need accurate academic records, clear teacher workflows, and report cards that reflect each term without overwriting the past.</p>
            </div>
            <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80" alt="Teacher helping students in a classroom" class="aspect-[4/3] w-full rounded-lg object-cover shadow-2xl shadow-black/20">
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
        <div class="grid gap-8 md:grid-cols-3">
            @foreach ([['Accuracy', 'Records are tied to student, school, class, academic year, and term.'], ['Continuity', 'Promotion creates new enrollments while old records remain available.'], ['Clarity', 'Each panel gives users the tools they need without exposing unrelated school data.']] as [$title, $text])
                <div class="rounded-lg border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-semibold">{{ $title }}</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection
