@extends('layouts.public')

@section('title', $program->name.' · Garden of Knowledge')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-8 px-6 py-8 pb-12 xl:px-0">
        <div>
            <a
                href="{{ route('programs.index') }}"
                class="inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong bg-surface px-6 text-[14px] font-semibold leading-[20px] text-brand transition-colors hover:bg-brand-soft"
            >
                ‹ Kembali ke Program
            </a>
        </div>

        <section class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="flex min-h-[256px] flex-col justify-center gap-3 rounded-[12px] p-8 lg:col-span-7 {{ $program->cardBgClass() }}">
                <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                    {{ $program->name }}
                </h1>
                <p class="text-[14px] font-normal leading-[22px] text-text-primary">
                    {{ $program->description ?: $program->summary }}
                </p>

                <div class="pt-1">
                    @if ($program->registration_url)
                        <a
                            href="{{ $program->registration_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex h-[48px] items-center justify-center rounded-full bg-brand px-6 text-[14px] font-semibold leading-[20px] text-white transition-colors hover:bg-brand-hover"
                        >
                            Daftar English Club · Form Eksternal
                        </a>
                    @else
                        <span
                            class="inline-flex h-[48px] items-center justify-center rounded-full bg-brand px-6 text-[14px] font-semibold leading-[20px] text-white"
                            title="Tautan formulir eksternal akan diperbarui oleh admin"
                        >
                            Daftar English Club · Form Eksternal
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex flex-col gap-4 lg:col-span-5">
                <div class="flex flex-col gap-2 rounded-[12px] border border-border-default bg-surface p-4">
                    <h2 class="text-[20px] font-semibold leading-[28px] text-brand">Informasi kelas</h2>
                    <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                        Usia {{ $program->age_range ?: '-' }} · Jadwal mengikuti periode pendaftaran.
                    </p>
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        @if ($program->quota_confirmed)
                            <span class="text-[12px] font-semibold leading-[16px] text-text-secondary">
                                Kuota kelas: {{ $program->quota_label }}
                            </span>
                        @else
                            <span class="text-[12px] font-semibold leading-[16px] text-text-secondary">
                                Kuota kelas
                            </span>
                            <span class="inline-flex h-[24px] items-center rounded-full bg-warm-soft px-3 text-[12px] font-semibold uppercase leading-[16px] text-warm">
                                PERLU KONFIRMASI
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col gap-2 rounded-[12px] border border-border-default bg-surface p-4">
                    <h2 class="text-[20px] font-semibold leading-[28px] text-brand">Metode belajar</h2>
                    <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                        {{ $program->learning_methods ?: 'Games, songs, storytelling, dan aktivitas kreatif.' }}
                    </p>
                </div>
            </div>
        </section>

        <section class="flex flex-col gap-3">
            <h2 class="text-[20px] font-semibold leading-[28px] text-brand">Galeri kegiatan</h2>

            @if ($galleryGroups->isEmpty())
                <div class="flex flex-col items-center justify-center gap-2 rounded-[12px] bg-brand-soft px-6 py-12 text-center">
                    <p class="text-[20px] font-semibold leading-[28px] text-brand">
                        Belum ada foto untuk ditampilkan
                    </p>
                    <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                        Dokumentasi akan ditampilkan saat tersedia.
                    </p>
                    <a
                        href="{{ route('programs.index') }}"
                        class="mt-2 inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong bg-surface px-6 text-[14px] font-semibold leading-[20px] text-brand hover:bg-white"
                    >
                        Lihat Jadwal Kegiatan
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($galleryGroups as $groupTitle => $items)
                        <div class="flex flex-col gap-2 rounded-[12px] border border-border-default bg-surface p-4">
                            <h3 class="text-[14px] font-semibold leading-[20px] text-brand">
                                {{ $groupTitle }}
                            </h3>
                            <p class="text-[12px] font-semibold leading-[16px] text-text-secondary">
                                {{ $items->first()?->activity_date ?: 'Tanggal kegiatan menyusul' }}
                            </p>
                            <div class="mt-1 grid grid-cols-2 gap-2">
                                @foreach ($items as $item)
                                    <div class="flex h-[128px] items-center justify-center overflow-hidden rounded-[8px] {{ $item->cardBgClass() }}">
                                        @if ($item->image_url)
                                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                                        @else
                                            <span class="px-3 text-center text-[12px] font-semibold leading-[16px] text-text-secondary">
                                                Foto kegiatan
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
