@extends('layouts.admin')

@section('title', 'Kelola Jadwal & Program · Panel Admin')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-6 px-6 py-8 pb-16 xl:px-0">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <section class="flex flex-col gap-1">
                <p class="text-[12px] font-semibold uppercase leading-[16px] tracking-wide text-brand">
                    PANEL ADMIN
                </p>
                <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                    Kelola Jadwal &amp; Program
                </h1>
                <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                    Atur teks halaman katalog, foto cover, deskripsi, dan jadwal kegiatan program Garden of Knowledge.
                </p>
            </section>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('admin.gallery.index') }}"
                    class="inline-flex h-[48px] shrink-0 items-center justify-center rounded-full border border-border-strong bg-surface px-5 text-[14px] font-semibold leading-[20px] text-brand transition-colors hover:bg-brand-soft"
                >
                    Kelola Galeri
                </a>
                <a
                    href="{{ route('admin.programs.create') }}"
                    class="inline-flex h-[48px] shrink-0 items-center justify-center rounded-full bg-brand px-6 text-[14px] font-semibold leading-[20px] text-white transition-colors hover:bg-brand-hover"
                >
                    Tambah Jadwal/Program
                </a>
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('admin.programs.content.update') }}"
            class="flex flex-col gap-4 rounded-[12px] border border-border-default bg-surface p-6"
        >
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-1">
                <h2 class="text-[18px] font-semibold leading-[26px] text-brand">
                    Konten Header Halaman Program
                </h2>
                <p class="text-[13px] text-text-secondary">
                    Ubah judul dan deskripsi pengantar yang tampil di bagian atas halaman /program.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="flex flex-col gap-1.5 md:col-span-5">
                    <label for="programs_page_title" class="text-[14px] font-semibold text-text-primary">
                        Judul halaman
                    </label>
                    <input
                        id="programs_page_title"
                        name="programs_page_title"
                        type="text"
                        value="{{ old('programs_page_title', $pageTitle) }}"
                        required
                        class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none"
                    >
                    @error('programs_page_title')
                        <p class="text-[12px] font-semibold text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5 md:col-span-7">
                    <label for="programs_page_subtitle" class="text-[14px] font-semibold text-text-primary">
                        Deskripsi pengantar
                    </label>
                    <input
                        id="programs_page_subtitle"
                        name="programs_page_subtitle"
                        type="text"
                        value="{{ old('programs_page_subtitle', $pageSubtitle) }}"
                        class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none"
                    >
                    @error('programs_page_subtitle')
                        <p class="text-[12px] font-semibold text-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <button
                    type="submit"
                    class="inline-flex h-[44px] cursor-pointer items-center justify-center rounded-full bg-brand px-6 text-[14px] font-semibold text-white transition-colors hover:bg-brand-hover"
                >
                    Simpan Teks Halaman
                </button>
            </div>
        </form>

        <div class="flex flex-col gap-3">
            <div class="hidden grid-cols-12 rounded-[10px] bg-brand-soft px-6 py-3 text-[14px] font-semibold leading-[20px] text-brand md:grid">
                <div class="col-span-5">Program</div>
                <div class="col-span-2">Jadwal</div>
                <div class="col-span-2">Galeri</div>
                <div class="col-span-3">Aksi</div>
            </div>

            @forelse ($programs as $program)
                <div class="grid grid-cols-1 items-center gap-4 rounded-[12px] border border-border-default bg-surface px-6 py-4 md:grid-cols-12">
                    <div class="flex items-center gap-3 md:col-span-5 min-w-0">
                        <div class="flex h-[48px] w-[72px] shrink-0 items-center justify-center overflow-hidden rounded-[8px] {{ $program->cardBgClass() }}">
                            @if ($program->image_url)
                                <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-[11px] font-semibold text-text-secondary">Cover</span>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-brand">{{ $program->name }}</p>
                            @if ($program->summary)
                                <p class="truncate text-[13px] text-text-secondary">{{ $program->summary }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="md:col-span-2 text-[14px] text-text-secondary">
                        {{ $program->schedule_label ?: 'Jadwal menyesuaikan' }}
                    </div>
                    <div class="md:col-span-2 text-[14px] text-text-secondary">
                        {{ $program->gallery_items_count }} foto
                    </div>
                    <div class="flex items-center gap-2 md:col-span-3">
                        <a
                            href="{{ route('admin.programs.edit', $program) }}"
                            class="inline-flex h-[42px] items-center justify-center rounded-full border border-border-strong bg-surface px-5 text-[14px] font-semibold text-brand hover:bg-brand-soft"
                        >
                            Ubah
                        </a>
                        <form method="POST" action="{{ route('admin.programs.destroy', $program) }}" onsubmit="return confirm('Hapus program ini?')">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="inline-flex h-[42px] cursor-pointer items-center justify-center rounded-full border border-border-strong bg-surface px-5 text-[14px] font-semibold text-brand hover:bg-warm-soft hover:border-warm"
                            >
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-[12px] bg-brand-soft px-6 py-10 text-center text-[14px] text-text-secondary">
                    Belum ada program.
                </div>
            @endforelse
        </div>
    </div>
@endsection
