@extends('layouts.frontend')

@section('title', 'Lollitech SMS | Multi-School Assessment System')
@section('description', 'A modern Laravel school assessment platform for enrollments, assessments, report cards, fees, and promotions.')

@section('content')
    <section class="relative isolate overflow-hidden">
        <div class="absolute inset-0 -z-10">
            <img src="https://www.austockphoto.com.au/imgcache/uploads/photos/compressed/three-public-school-kids-walking-to-school-crossing-the-road-at-a-pedestrian-crossing-austockphoto-000147643.jpg?auto=format&fit=crop&w=1800&q=80" alt="Students walking on a school campus" class="h-full w-full object-cover">
            <div class="absolute inset-0 bg-slate-950/70"></div>
            <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-white to-transparent"></div>
        </div>

        <div class="mx-auto max-w-7xl px-6 pb-24 pt-24 sm:pt-32 lg:px-8 lg:pb-32">
            <div class="max-w-3xl text-white">
                <p class="inline-flex rounded-lg bg-white/10 px-4 py-2 text-sm font-semibold ring-1 ring-white/20 backdrop-blur">Built for multi-school academic operations</p>
                <h1 class="mt-6 max-w-3xl text-5xl font-semibold leading-tight tracking-normal sm:text-6xl">Assessment, report cards, and fees in one calm school workspace.</h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-200">Lollitech SMS helps school owners, headteachers, and teachers manage enrollments, subject scores, report cards, promotions, and payments without losing academic history.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="rounded-lg bg-emerald-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-950/20 transition hover:bg-emerald-400">Book a demo</a>
                    <a href="{{ route('features') }}" class="rounded-lg bg-white px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-slate-100">Explore features</a>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto -mt-16 max-w-7xl px-6 lg:px-8">
        <div class="grid gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-xl shadow-slate-950/10 md:grid-cols-3">
            @foreach ([['Multi-school ready', 'Separate every school with clean role access.'], ['Term-aware records', 'Track student, class, year, and term together.'], ['Report cards faster', 'Summarize assessments into printable term reports.']] as [$title, $text])
                <div class="rounded-lg bg-slate-50 p-6">
                    <div class="mb-4 grid h-10 w-10 place-items-center rounded-lg bg-blue-600 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h2 class="font-semibold">{{ $title }}</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-10 px-6 py-24 lg:grid-cols-2 lg:items-center lg:px-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Live academic clarity</p>
            <h2 class="mt-3 text-3xl font-semibold tracking-normal text-slate-950 sm:text-4xl">A workspace that follows the real school year.</h2>
            <p class="mt-5 text-base leading-7 text-slate-600">Students are enrolled by class, academic year, and term, so old records stay intact while new terms and promotions move forward cleanly.</p>
            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                @foreach ([['30/70 scoring', 'Class and exam score controls.'], ['Teacher assignments', 'Class teacher and subject teacher flows.'], ['Fees tracking', 'Paid, partial, and outstanding balances.'], ['Promotion history', 'Term 3 promotions create fresh enrollments.']] as [$title, $text])
                    <div class="rounded-lg border border-slate-200 p-5">
                        <h3 class="font-semibold">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="rounded-lg border border-slate-200 bg-gradient-to-br from-blue-50 via-white to-emerald-50 p-4 shadow-xl shadow-slate-950/10">
            <div class="rounded-lg bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                    <div>
                        <p class="text-sm font-semibold">Term 2 Performance</p>
                        <p class="text-xs text-slate-500">Basic 6 · 42 students</p>
                    </div>
                    <span class="rounded-lg bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Ready</span>
                </div>
                <div class="mt-5 grid gap-3">
                    @foreach ([['English Language', '84%', 'A'], ['Mathematics', '78%', 'B+'], ['Science', '91%', 'A+'], ['Social Studies', '73%', 'B']] as [$subject, $score, $grade])
                        <div class="grid grid-cols-[1fr_auto_auto] items-center gap-4 rounded-lg bg-slate-50 px-4 py-3 text-sm">
                            <span class="font-medium">{{ $subject }}</span>
                            <span class="text-slate-600">{{ $score }}</span>
                            <span class="rounded-lg bg-blue-600 px-2 py-1 text-xs font-semibold text-white">{{ $grade }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-950 py-20 text-white">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="grid gap-8 md:grid-cols-4">
                @foreach ([['3', 'term movement flow'], ['100%', 'school-scoped records'], ['30/70', 'assessment scoring'], ['1', 'source of report truth']] as [$stat, $label])
                    <div class="rounded-lg border border-white/10 bg-white/5 p-6">
                        <div class="text-4xl font-semibold">{{ $stat }}</div>
                        <div class="mt-2 text-sm text-slate-300">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
