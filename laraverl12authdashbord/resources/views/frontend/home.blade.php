<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ProductHub') }} | Simple product management</title>
    <meta name="description" content="A simple, organized place to manage your products.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-8" aria-label="Main navigation">
            <a href="{{ url('/') }}" class="flex items-center gap-3 text-xl font-bold tracking-tight text-slate-900">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-lg text-white">P</span>
                ProductHub
            </a>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Go to dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-semibold text-slate-600 transition hover:text-indigo-600">
                        Sign in
                    </a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Get started
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 lg:grid-cols-2 lg:px-8 lg:py-28">
            <div>
                <p class="mb-5 inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1.5 text-sm font-semibold text-indigo-700">
                    <span class="h-2 w-2 rounded-full bg-indigo-600"></span>
                    Product management, made simple
                </p>
                <h1 class="max-w-2xl text-4xl font-bold leading-tight tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                    Keep your products
                    <span class="text-indigo-600">organized.</span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                    Add, update, and keep track of your product information from one clear, easy-to-use dashboard.
                </p>
                <div class="mt-9 flex flex-wrap items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                            Open your dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                            Create your account
                        </a>
                        <a href="{{ route('login') }}" class="rounded-lg border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-indigo-300 hover:text-indigo-700">
                            Sign in
                        </a>
                    @endauth
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60 sm:p-8">
                <div class="flex items-center justify-between border-b border-slate-100 pb-5">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Your workspace</p>
                        <h2 class="mt-1 text-xl font-bold text-slate-900">Product overview</h2>
                    </div>
                    <span class="rounded-lg bg-indigo-50 p-3 text-indigo-600" aria-hidden="true">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </span>
                </div>
                <div class="mt-6 space-y-4">
                    <div class="flex items-center justify-between rounded-xl bg-slate-50 p-4">
                        <div class="flex items-center gap-4">
                            <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-amber-100 text-amber-700" aria-hidden="true">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3zm0 9l8-4.5M12 12v9m0-9L4 7.5" />
                                </svg>
                            </span>
                            <div>
                                <p class="font-semibold text-slate-900">Your product catalog</p>
                                <p class="mt-1 text-sm text-slate-500">Everything in one place</p>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-emerald-600">Organized</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-slate-50 p-4">
                        <div class="flex items-center gap-4">
                            <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700" aria-hidden="true">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12M8 12h12M8 17h12M4 7h.01M4 12h.01M4 17h.01" />
                                </svg>
                            </span>
                            <div>
                                <p class="font-semibold text-slate-900">Simple product updates</p>
                                <p class="mt-1 text-sm text-slate-500">Make changes in a few clicks</p>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-slate-500">Easy</span>
                    </div>
                </div>
                <p class="mt-6 rounded-lg border border-indigo-100 bg-indigo-50/70 px-4 py-3 text-sm leading-6 text-indigo-800">
                    A focused workspace to help you stay on top of the details that matter.
                </p>
            </div>
        </section>

        <section class="border-y border-slate-200 bg-white">
            <div class="mx-auto grid max-w-7xl gap-8 px-6 py-12 sm:grid-cols-3 lg:px-8">
                <div>
                    <h2 class="font-semibold text-slate-900">Stay organized</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Keep all your product details together and easy to find.</p>
                </div>
                <div>
                    <h2 class="font-semibold text-slate-900">Work with confidence</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">A clear dashboard makes everyday product tasks straightforward.</p>
                </div>
                <div>
                    <h2 class="font-semibold text-slate-900">Get started quickly</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Create an account and manage your catalog in one place.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="mx-auto flex max-w-7xl flex-col gap-2 px-6 py-7 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between lg:px-8">
        <p>&copy; {{ date('Y') }} ProductHub. All rights reserved.</p>
        <p>Simple tools for a more organized workflow.</p>
    </footer>
</body>
</html>