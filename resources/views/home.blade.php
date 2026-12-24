@extends('layouts.public')

@section('title', 'Garden of Knowledge · Belajar, bertumbuh, dan berbagi bersama.')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-8 px-6 py-8 xl:px-0">
        {{-- Hero Section --}}
        <section class="relative flex min-h-[380px] md:min-h-[405px] w-full items-center justify-center overflow-hidden rounded-[12px]">
            <img
                src="{{ asset('images/hero-garden.png') }}"
                alt="Garden of Knowledge library facade"
                class="absolute inset-0 h-full w-full object-cover object-center"
            >
            <div class="absolute inset-0 bg-[#1a2218]/65"></div>

            <div class="relative z-10 flex max-w-[760px] flex-col items-center gap-3 px-6 py-12 text-center">
                <p class="text-[12px] font-semibold uppercase leading-[16px] tracking-[0.06em] text-white/95">
                    COMMUNITY GARDEN LIBRARY
                </p>
                <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-white">
                    Belajar, bertumbuh, dan berbagi bersama.
                </h1>
                <p class="text-[15px] sm:text-[16px] font-normal leading-[24px] text-white/95">
                    Ruang literasi yang hangat untuk anak, keluarga, dan komunitas.
                </p>
                <div class="mt-2 flex flex-wrap items-center justify-center gap-3">
                    <a
                        href="{{ route('programs.index') }}"
                        class="inline-flex h-[48px] items-center justify-center rounded-full bg-accent px-6 text-[14px] font-semibold leading-[20px] text-text-primary transition-colors hover:bg-accent-hover"
                    >
                        Daftar English Club
                    </a>
                    <a
                        href="{{ route('books.index') }}"
                        class="inline-flex h-[48px] items-center justify-center rounded-full bg-white px-6 text-[14px] font-semibold leading-[20px] text-brand transition-colors hover:bg-brand-soft"
                    >
                        Lihat Koleksi Buku
                    </a>
                </div>
            </div>
        </section>

        {{-- Jadwal Kelas English Club --}}
        <section class="flex flex-col gap-3">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-[20px] font-semibold leading-[28px] text-brand">
                    Jadwal Kelas English Club
                </h2>
                <a
                    href="{{ route('programs.index') }}"
                    class="whitespace-nowrap text-[14px] font-semibold leading-[20px] text-text-primary transition-colors hover:text-brand"
                >
                    Lihat Semua Program &gt;
                </a>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @forelse ($featuredPrograms as $program)
                    <article class="flex flex-col justify-between gap-4 rounded-[12px] bg-brand p-6 sm:flex-row sm:items-center">
                        <div class="flex flex-col gap-1">
                            <h3 class="text-[20px] font-semibold leading-[28px] text-white">
                                {{ $program->name }}
                            </h3>
                            <p class="text-[14px] font-normal leading-[22px] text-white/90">
                                {{ $program->schedule_label ?: 'Jadwal menyesuaikan' }}
                                @if ($program->quota_confirmed && $program->quota_label)
                                    &nbsp;·&nbsp; Kuota: {{ $program->quota_label }}
                                @endif
                            </p>
                        </div>

                        <a
                            href="{{ route('programs.show', $program) }}"
                            class="inline-flex h-[48px] shrink-0 items-center justify-center rounded-full bg-white px-6 text-[14px] font-semibold leading-[20px] text-brand transition-colors hover:bg-brand-soft"
                        >
                            Lihat Detail
                        </a>
                    </article>
                @empty
                    <div class="md:col-span-2 rounded-[12px] bg-brand-soft px-6 py-8 text-center">
                        <p class="text-[14px] text-text-secondary">
                            Jadwal kelas belum tersedia.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Artikel Terbaru --}}
        <section class="flex flex-col gap-3">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-[20px] font-semibold leading-[28px] text-brand">
                    Artikel terbaru
                </h2>
                <a
                    href="{{ route('articles.index') }}"
                    class="whitespace-nowrap text-[14px] font-semibold leading-[20px] text-text-primary transition-colors hover:text-brand"
                >
                    Lihat Semua Artikel &gt;
                </a>
            </div>

            <div class="flex flex-col gap-4">
                @forelse ($latestArticles as $article)
                    <article class="flex flex-col gap-4 sm:flex-row sm:items-center sm:gap-6">
                        <a
                            href="{{ route('articles.show', $article) }}"
                            class="flex h-[108px] w-full shrink-0 items-center justify-center overflow-hidden rounded-[12px] sm:w-[240px] {{ $article->coverBgClass() }}"
                        >
                            @if ($article->cover_image_url)
                                <img
                                    src="{{ $article->cover_image_url }}"
                                    alt="{{ $article->title }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <span class="text-[12px] font-semibold leading-[16px] text-brand">
                                    Artikel
                                </span>
                            @endif
                        </a>

                        <div class="flex flex-col gap-1.5">
                            <h3 class="text-[20px] font-semibold leading-[28px] text-brand">
                                <a href="{{ route('articles.show', $article) }}" class="hover:underline">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                                {{ $article->topic }} · {{ $article->reading_time_minutes }} menit baca
                            </p>
                            <a
                                href="{{ route('articles.show', $article) }}"
                                class="inline-flex w-fit items-center text-[14px] font-semibold leading-[20px] text-warm hover:underline"
                            >
                                Baca artikel →
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-[12px] bg-brand-soft px-6 py-10 text-center">
                        <p class="text-[14px] text-text-secondary">Belum ada artikel yang diterbitkan.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
