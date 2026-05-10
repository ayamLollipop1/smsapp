@extends('layouts.frontend')

@section('title', 'Contact | Lollitech SMS')

@section('content')
    <section class="bg-gradient-to-b from-blue-50 to-white py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Contact</p>
                <h1 class="mt-3 text-4xl font-semibold tracking-normal text-slate-950 sm:text-5xl">Bring modern assessment management to your school.</h1>
                <p class="mt-5 text-lg leading-8 text-slate-600">Tell us about your school and we will help you choose the right setup.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-10 px-6 py-20 lg:grid-cols-[0.9fr_1.1fr] lg:px-8">
        <div class="rounded-lg bg-slate-950 p-8 text-white">
            <h2 class="text-2xl font-semibold">Start with a demo</h2>
            <p class="mt-4 text-sm leading-6 text-slate-300">We will walk through school setup, headteacher access, teacher assignments, assessment entry, report cards, fees, and promotion workflows.</p>
            <div class="mt-8 grid gap-4 text-sm">
                <div class="rounded-lg bg-white/5 p-4">Email: hello@lollitech-sms.local</div>
                <div class="rounded-lg bg-white/5 p-4">Panels: Owner, Headteacher, Teacher</div>
                <div class="rounded-lg bg-white/5 p-4">Best for: Basic schools and multi-school owners</div>
            </div>
        </div>

        <form class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="grid gap-2 text-sm font-medium text-slate-700">
                    Name
                    <input type="text" class="rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100">
                </label>
                <label class="grid gap-2 text-sm font-medium text-slate-700">
                    Email
                    <input type="email" class="rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100">
                </label>
                <label class="grid gap-2 text-sm font-medium text-slate-700 sm:col-span-2">
                    School name
                    <input type="text" class="rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100">
                </label>
                <label class="grid gap-2 text-sm font-medium text-slate-700 sm:col-span-2">
                    Message
                    <textarea rows="5" class="rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100"></textarea>
                </label>
            </div>
            <button type="button" class="mt-6 rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Request demo</button>
        </form>
    </section>
@endsection
