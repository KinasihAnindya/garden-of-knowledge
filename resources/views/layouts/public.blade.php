<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Garden of Knowledge')</title>
    <meta name="description" content="@yield('meta_description', 'Ruang literasi yang hangat untuk anak, keluarga, dan komunitas di Kabupaten Jember.')">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface text-text-primary antialiased">
    @php
        $navItems = [
            ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
            ['label' => 'Tentang Kami', 'route' => 'about', 'active' => request()->routeIs('about')],
            ['label' => 'Program', 'route' => 'programs.index', 'active' => request()->routeIs('programs.*')],
            ['label' => 'Perpustakaan', 'route' => 'books.index', 'active' => request()->routeIs('books.*') || request()->routeIs('visit.info')],
            ['label' => 'Artikel', 'route' => 'articles.index', 'active' => request()->routeIs('articles.*')],
            ['label' => 'Kontributor', 'route' => 'contributors', 'active' => request()->routeIs('contributors') || request()->routeIs('donations')],
        ];
    @endphp

    <header class="bg-brand text-white">
        <div class="mx-auto flex h-[72px] w-full max-w-[1152px] items-center justify-between gap-8 px-6 xl:px-0">
            <x-logo :href="route('home')" />

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-8 text-[14px] font-semibold leading-[20px]">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="whitespace-nowrap transition-opacity hover:opacity-85 {{ $item['active'] ? 'underline underline-offset-[6px] decoration-2' : '' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <button
                type="button"
                id="mobile-menu-toggle"
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="Buka menu navigasi"
                class="md:hidden inline-flex h-10 w-10 items-center justify-center rounded-lg border border-white/30 text-white hover:bg-white/10"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <nav id="mobile-menu" aria-label="Navigasi seluler" class="hidden md:hidden border-t border-white/15 bg-brand px-6 py-4">
            <div class="flex flex-col gap-3 text-[14px] font-semibold">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="py-1.5 {{ $item['active'] ? 'underline underline-offset-4 decoration-2' : 'opacity-90' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <main class="flex-1 w-full">
        @yield('content')
    </main>

    <footer class="bg-brand text-white mt-auto">
        <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-6 px-6 py-8 md:min-h-[136px] md:flex-row md:items-center md:justify-between md:py-5 xl:px-0">
            <div class="flex flex-col gap-2 max-w-[440px]">
                <p class="text-[20px] font-semibold leading-[28px]">Garden of Knowledge</p>
                <p class="text-[14px] font-normal leading-[22px] text-white/90">Perum Rengganis 2, Blok N-18, Kabupaten Jember</p>
            </div>

            <div class="flex flex-col gap-2.5 md:w-[348px] md:px-4 md:py-2 text-[14px] font-normal leading-[22px]">
                <a href="https://wa.me/6281212467029" target="_blank" rel="noopener noreferrer" class="underline underline-offset-4 hover:opacity-85">
                    WhatsApp: +62 812-1246-7029
                </a>
                <a href="https://instagram.com/gardenof.knowledge" target="_blank" rel="noopener noreferrer" class="underline underline-offset-4 hover:opacity-85">
                    Instagram: @gardenof.knowledge
                </a>
            </div>
        </div>
    </footer>

    <script>
        const toggleButton = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        if (toggleButton && mobileMenu) {
            toggleButton.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                toggleButton.setAttribute('aria-expanded', String(!isHidden));
            });
        }
    </script>
</body>
</html>
