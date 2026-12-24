@extends('layouts.public')

@section('title', $article->title.' · Garden of Knowledge')

@section('content')
    <article class="mx-auto flex w-full max-w-[820px] flex-col gap-5 px-6 py-8 pb-16">
        <a
            href="{{ route('articles.index') }}"
            class="inline-flex w-fit items-center text-[14px] font-semibold leading-[20px] text-brand hover:underline"
        >
            ← Kembali
        </a>

        <header class="flex flex-col gap-2">
            <p class="text-[12px] font-semibold uppercase leading-[16px] tracking-wide text-brand">
                ARTIKEL
            </p>
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                {{ $article->title }}
            </h1>
            <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                {{ $article->author_name }}
                @if ($article->formattedPublishedDate())
                    &nbsp; {{ $article->formattedPublishedDate() }}
                @endif
            </p>
        </header>

        <div class="flex h-[260px] sm:h-[300px] w-full items-center justify-center overflow-hidden rounded-[12px] {{ $article->cover_tone === 'sage' ? 'bg-warm-soft' : $article->coverBgClass() }}">
            @if ($article->cover_image_url)
                <img
                    src="{{ $article->cover_image_url }}"
                    alt="{{ $article->title }}"
                    class="h-full w-full object-cover"
                >
            @else
                <span class="px-6 text-center text-[12px] font-semibold uppercase tracking-[0.06em] text-text-primary">
                    {{ $article->cover_label ?: 'GROW THROUGH STORIES' }}
                </span>
            @endif
        </div>

        <div class="flex flex-col gap-4 pt-2 text-[16px] font-normal leading-[26px] text-text-primary">
            @foreach (preg_split('/\R{2,}/', trim($article->content)) ?: [] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </article>
@endsection
