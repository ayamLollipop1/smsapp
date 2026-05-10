@extends('layouts.frontend')

@section('title', 'Features | Lollitech SMS')

@section('content')
    <section class="bg-gradient-to-b from-blue-50 to-white py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Features</p>
                <h1 class="mt-3 text-4xl font-semibold tracking-normal text-slate-950 sm:text-5xl">Everything schools need to manage assessment records with confidence.</h1>
                <p class="mt-5 text-lg leading-8 text-slate-600">From school setup to term reports, Lollitech SMS keeps academic operations structured around the real student journey.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['School roles', 'Owner, headteacher, and teacher panels keep access clean and focused.'],
                ['Student enrollments', 'Class, academic year, and term records stay historical and accurate.'],
                ['Assessment entry', 'Capture class scores, exam scores, grades, and remarks per subject.'],
                ['Report cards', 'Generate report cards from assessment data with attendance and remarks.'],
                ['Teacher assignments', 'Support class teachers for primary and subject teachers for JHS.'],
                ['Fees and payments', 'Track expected fees, paid amounts, balances, and payment references.'],
                ['Promotion flow', 'Promote only after Term 3 without rewriting old academic records.'],
                ['Subject levels', 'Set subjects as primary-only, JHS-only, or available to both.'],
                ['Multi-school structure', 'Every school-owned record is scoped to the correct school.'],
            ] as [$title, $text])
                <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-5 grid h-11 w-11 place-items-center rounded-lg bg-indigo-50 text-indigo-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 6v12m6-6H6"/></svg>
                    </div>
                    <h2 class="text-lg font-semibold">{{ $title }}</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
