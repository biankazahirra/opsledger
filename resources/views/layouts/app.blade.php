<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-app text-ink antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-surface focus:px-4 focus:py-2 focus:text-sm focus:font-medium">
        Lewati ke konten
    </a>

    <div class="min-h-full">
        <aside class="fixed inset-y-0 left-0 hidden w-60 overflow-y-auto border-r border-line bg-surface lg:block">
            <div class="flex h-16 items-center border-b border-line px-5">
                <x-brand />
            </div>
            @include('layouts._navigation')
        </aside>

        <div class="lg:pl-60">
            <header class="flex h-16 items-center justify-between gap-2 border-b border-line bg-surface px-4 sm:px-5">
                <div class="flex min-w-0 items-center gap-3">
                    <details data-menu class="relative shrink-0 lg:hidden">
                        <summary class="btn btn-secondary cursor-pointer list-none"><span aria-hidden="true">☰</span> Menu</summary>
                        <div class="absolute top-full left-0 z-30 mt-2 max-h-[75dvh] w-64 max-w-[calc(100vw-2rem)] overflow-y-auto rounded-xl border border-line bg-surface shadow-lg">
                            @include('layouts._navigation')
                        </div>
                    </details>
                    <h1 class="truncate text-lg font-semibold tracking-tight sm:text-2xl">@yield('title', 'Dashboard')</h1>
                </div>
                <div class="flex shrink-0 items-center gap-3">
                    <span aria-hidden="true" class="hidden size-9 place-items-center rounded-full bg-blue-100 text-sm font-semibold text-primary-hover sm:grid">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="hidden max-w-48 truncate text-sm font-medium sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="btn btn-secondary">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main id="main" class="mx-auto max-w-7xl px-4 py-6 sm:px-6 xl:px-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
