<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') · @endif GameVerse Admin</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans text-ink antialiased">
    <a href="#main"
        class="sr-only rounded-lg bg-white px-4 py-2 focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50">Skip
        to content</a>

    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
            <a href="{{ route('games.index') }}"
                class="flex items-center gap-2.5 rounded-lg focus-visible:outline-2 focus-visible:outline-primary">
                <span
                    class="grid size-8 place-items-center rounded-lg bg-accent font-display text-sm font-bold text-ink"
                    aria-hidden="true">GV</span>
                <span class="font-display text-lg font-semibold whitespace-nowrap">GameVerse <span
                        class="hidden font-normal text-slate-500 sm:inline">Admin</span></span>
            </a>
            <nav aria-label="Main">
                <a href="{{ route('games.create') }}" class="btn-primary whitespace-nowrap">
                    <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path
                            d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                    </svg>
                    Add game
                </a>
            </nav>
        </div>
    </header>

    <main id="main" class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @session('success')
            <div role="status"
                class="mb-6 flex items-start gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M16.7 5.3a1 1 0 0 1 0 1.4l-8 8a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.4L8 12.58l7.3-7.3a1 1 0 0 1 1.4 0Z"
                        clip-rule="evenodd" />
                </svg>
                <p>{{ $value }}</p>
            </div>
        @endsession

        @yield('content')
    </main>

    <footer class="mx-auto max-w-6xl px-4 pb-8 text-sm text-slate-500 sm:px-6">
        GameVerse Admin · Catalog back office for the GameVerse store
    </footer>
</body>

</html>
