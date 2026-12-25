<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin · Garden of Knowledge')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface text-text-primary antialiased">
    <header class="bg-brand text-white border-b border-brand">
        <div class="mx-auto flex h-[72px] w-full max-w-[1152px] items-center justify-between gap-4 px-6 xl:px-0">
            <x-logo :href="auth()->check() ? route('admin.dashboard') : route('home')" />

            @auth
                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="inline-flex h-11 items-center justify-center rounded-full border border-white/75 px-5 text-[14px] font-semibold leading-[20px] text-white transition-colors hover:bg-white/10"
                    >
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex h-11 cursor-pointer items-center justify-center rounded-full border border-white/75 px-5 text-[14px] font-semibold leading-[20px] text-white transition-colors hover:bg-white/10"
                        >
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <span class="text-[12px] font-semibold leading-[16px] tracking-wide uppercase text-white">
                    PANEL ADMIN
                </span>
            @endauth
        </div>
    </header>

    <main class="flex-1 w-full">
        @if (session('status'))
            <div class="mx-auto mt-6 w-full max-w-[1152px] px-6 xl:px-0">
                <div class="rounded-[12px] bg-brand-soft px-5 py-3.5 text-[14px] font-semibold text-brand border border-border-default">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
