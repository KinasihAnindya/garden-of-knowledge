@extends('layouts.admin')

@section('title', 'Kelola Galeri · Panel Admin')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-6 px-6 py-8 pb-16 xl:px-0">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <section class="flex flex-col gap-1">
                <p class="text-[12px] font-semibold uppercase leading-[16px] tracking-wide text-brand">
                    PANEL ADMIN
                </p>
                <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                    Kelola Galeri
                </h1>
                <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                    Dokumentasi kegiatan
                </p>
            </section>

            <a
                href="{{ route('admin.gallery.create') }}"
                class="inline-flex h-[48px] shrink-0 items-center justify-center rounded-full bg-brand px-6 text-[14px] font-semibold leading-[20px] text-white transition-colors hover:bg-brand-hover"
            >
                Unggah Foto
            </a>
        </div>

        <div class="rounded-[12px] bg-accent-soft px-5 py-3.5 text-[14px] font-semibold text-text-primary">
            Pastikan foto anak telah memiliki izin penggunaan.
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($items as $item)
                <article class="flex flex-col gap-4 rounded-[12px] border border-border-default bg-surface p-4">
                    <div class="flex h-[156px] w-full items-center justify-center overflow-hidden rounded-[10px] {{ $item->cardBgClass() }}">
                        @if ($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                        @else
                            <span class="px-3 text-center text-[12px] font-semibold text-text-primary">
                                Dokumentasi foto
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-col gap-1">
                        <h2 class="text-[16px] font-semibold leading-[22px] text-brand">
                            {{ $item->title }}
                        </h2>
                        @if (! $item->has_photo_consent)
                            <span class="text-[12px] font-semibold text-warm">Belum ada izin foto</span>
                        @endif
                    </div>

                    <div class="mt-auto flex items-center gap-2">
                        <a
                            href="{{ route('admin.gallery.edit', $item) }}"
                            class="inline-flex h-[40px] flex-1 items-center justify-center rounded-full border border-border-strong bg-surface px-4 text-[14px] font-semibold text-brand hover:bg-brand-soft"
                        >
                            Ubah
                        </a>
                        <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" onsubmit="return confirm('Hapus foto dokumentasi ini?')" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="inline-flex h-[40px] w-full cursor-pointer items-center justify-center rounded-full border border-border-strong bg-surface px-4 text-[14px] font-semibold text-brand hover:bg-warm-soft hover:border-warm"
                            >
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-[12px] bg-brand-soft px-6 py-12 text-center text-[14px] text-text-secondary">
                    Belum ada foto dokumentasi.
                </div>
            @endforelse
        </div>
    </div>
@endsection
