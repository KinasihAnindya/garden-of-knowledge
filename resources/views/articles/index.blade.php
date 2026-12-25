@extends('layouts.public')

@section('title', 'Artikel · Garden of Knowledge')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-8 px-6 py-8 pb-16 xl:px-0">
        <section class="flex flex-col gap-2">
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                Artikel
            </h1>
            <p class="text-[16px] font-normal leading-[24px] text-text-secondary">
                Gagasan, cerita, dan inspirasi dari komunitas.
            </p>
        </section>

        <form method="GET" action="{{ route('articles.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="flex flex-col gap-1.5 md:col-span-9">
                <label for="article-search" class="text-[14px] font-semibold leading-[20px] text-text-primary">
                    Cari kata kunci
                </label>
                <input
                    id="article-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Masukkan kata kunci"
                    class="h-[48px] w-full rounded-[8px] border border-border-strong bg-surface px-4 text-[16px] font-normal text-text-primary placeholder:text-text-secondary focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                >
            </div>

            <div class="flex flex-col gap-1.5 md:col-span-3">
                <label for="article-topic" class="text-[14px] font-semibold leading-[20px] text-text-primary">
                    Topik artikel
                </label>
                <select
                    id="article-topic"
                    name="topik"
                    onchange="this.form.submit()"
                    class="h-[48px] w-full rounded-[8px] border border-border-strong bg-surface pl-4 pr-11 text-[16px] font-normal text-text-primary focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                >
                    <option value="">Semua topik</option>
                    @foreach ($topics as $topic)
                        <option value="{{ $topic }}" @selected($selectedTopic === $topic)>
                            {{ $topic }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        @if ($articles->isEmpty())
            <div class="flex flex-col items-center justify-center gap-3 rounded-[12px] bg-brand-soft px-6 py-16 text-center">
                <p class="text-[20px] font-semibold leading-[28px] text-brand">
                    Artikel belum ditemukan
                </p>
                <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                    Coba kata kunci atau topik lain.
                </p>
                @if ($search !== '' || $selectedTopic !== '')
                    <a
                        href="{{ route('articles.index') }}"
                        class="mt-2 inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong bg-surface px-6 text-[14px] font-semibold leading-[20px] text-brand hover:bg-white"
                    >
                        Tampilkan Semua Artikel
                    </a>
                @endif
            </div>
        @else
            <section class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($articles as $article)
                    <article class="flex flex-col gap-4 rounded-[12px] border border-border-default bg-surface p-4">
                        <a
                            href="{{ route('articles.show', $article) }}"
                            class="flex h-[156px] w-full items-center justify-center overflow-hidden rounded-[10px] {{ $article->coverBgClass() }}"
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

                        <div class="flex flex-1 flex-col gap-2">
                            <h2 class="text-[20px] font-semibold leading-[28px] text-brand">
                                <a href="{{ route('articles.show', $article) }}" class="hover:underline">
                                    {{ $article->title }}
                                </a>
                            </h2>
                            <p class="text-[12px] font-semibold leading-[16px] text-text-secondary">
                                {{ $article->topic }} · {{ $article->reading_time_minutes }} menit baca
                            </p>
                            <a
                                href="{{ route('articles.show', $article) }}"
                                class="mt-auto inline-flex w-fit items-center text-[14px] font-semibold leading-[20px] text-warm hover:underline"
                            >
                                Baca selengkapnya →
                            </a>
                        </div>
                    </article>
                @endforeach
            </section>

            @if ($articles->hasPages())
                <div class="pt-2">
                    {{ $articles->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
