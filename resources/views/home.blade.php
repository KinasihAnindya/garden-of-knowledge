@extends('layouts.public')

@section('title', 'Garden of Knowledge · Belajar, bertumbuh, dan berbagi bersama.')

@push('head')
    <link rel="preload" as="image" href="{{ asset('images/hero-garden.webp') }}" fetchpriority="high">
@endpush

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-8 px-6 py-8 xl:px-0">
        {{-- Hero Section --}}
        <section class="relative flex min-h-[380px] md:min-h-[405px] w-full items-center justify-center overflow-hidden rounded-[12px]">
            <img
                src="{{ asset('images/hero-garden.webp') }}"
                alt="Garden of Knowledge library facade"
                width="960"
                height="720"
                fetchpriority="high"
                decoding="async"
                class="absolute inset-0 h-full w-full object-cover object-center"
            >
            <div class="absolute inset-0 bg-[#1a2218]/65"></div>

            <div class="relative z-10 flex max-w-[760px] flex-col items-center gap-3 px-6 py-12 text-center">
                <p class="text-[12px] font-semibold uppercase leading-[16px] tracking-[0.06em] text-white/95">
                    GARDEN LIBRARY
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
                        Daftar Program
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

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                @forelse ($featuredPrograms as $program)
                    @php
                        $coverImageUrl = $program->image_url ?: $program->galleryItems->firstWhere('image_url', '!=', null)?->image_url;
                        $shortSummary = $program->summary ?: \Illuminate\Support\Str::limit((string) $program->description, 120);
                    @endphp
                    <article class="flex flex-col gap-4 rounded-[12px] p-5 {{ $program->cardBgClass() }}">
                        <div class="flex h-[180px] w-full items-center justify-center overflow-hidden rounded-[10px] bg-surface">
                            @if ($coverImageUrl)
                                <img
                                    src="{{ $coverImageUrl }}"
                                    alt="{{ $program->name }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <span class="text-[13px] font-semibold text-text-secondary">
                                    Foto program
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col gap-2.5">
                            @if ($program->age_range || $program->schedule_label || ($program->quota_confirmed && $program->quota_label))
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($program->age_range)
                                        <span class="inline-flex items-center rounded-full bg-surface/85 px-3 py-1 text-[12px] font-semibold text-brand">
                                            Usia {{ $program->age_range }}
                                        </span>
                                    @endif
                                    @if ($program->schedule_label)
                                        <span class="inline-flex items-center rounded-full bg-surface/85 px-3 py-1 text-[12px] font-semibold text-text-secondary">
                                            {{ $program->schedule_label }}
                                        </span>
                                    @endif
                                    @if ($program->quota_confirmed && $program->quota_label)
                                        <span class="inline-flex items-center rounded-full bg-surface/85 px-3 py-1 text-[12px] font-semibold text-text-secondary">
                                            Kuota: {{ $program->quota_label }}
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <h3 class="text-[20px] font-semibold leading-[28px] text-brand">
                                {{ $program->name }}
                            </h3>

                            @if ($shortSummary)
                                <p class="text-[14px] font-normal leading-[22px] text-text-secondary line-clamp-2">
                                    {{ $shortSummary }}
                                </p>
                            @endif

                            <div class="pt-1 mt-auto">
                                <a
                                    href="{{ route('programs.index').'#program-'.$program->slug }}"
                                    class="inline-flex h-[44px] items-center justify-center rounded-full bg-brand px-6 text-[14px] font-semibold leading-[20px] text-white transition-colors hover:bg-brand-hover"
                                >
                                    Lihat Program
                                </a>
                            </div>
                        </div>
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
                                    loading="lazy"
                                    decoding="async"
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
