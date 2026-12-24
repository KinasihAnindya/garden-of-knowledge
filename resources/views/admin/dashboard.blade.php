@extends('layouts.admin')

@section('title', 'Dashboard Admin · Garden of Knowledge')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-8 px-6 py-8 pb-16 xl:px-0">
        <section class="flex flex-col gap-1">
            <p class="text-[12px] font-semibold uppercase leading-[16px] tracking-wide text-brand">
                PANEL ADMIN
            </p>
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                Dashboard
            </h1>
            <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                Ringkasan pengelolaan Garden of Knowledge.
            </p>
        </section>

        <section class="flex flex-col gap-4">
            <h2 class="text-[20px] font-semibold leading-[28px] text-brand">
                Menu pengelolaan
            </h2>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <a
                    href="{{ route('admin.articles.index') }}"
                    class="flex flex-col gap-3 rounded-[12px] border border-border-default bg-surface p-5 transition-colors hover:border-brand/40"
                >
                    <span class="inline-flex h-[48px] w-full items-center justify-center rounded-full border border-border-strong bg-surface px-6 text-[14px] font-semibold leading-[20px] text-brand">
                        Kelola Artikel
                    </span>
                    <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                        Tambah, ubah, dan hapus artikel. ({{ $articleCount }})
                    </p>
                </a>

                <a
                    href="{{ route('admin.books.index') }}"
                    class="flex flex-col gap-3 rounded-[12px] border border-border-default bg-surface p-5 transition-colors hover:border-brand/40"
                >
                    <span class="inline-flex h-[48px] w-full items-center justify-center rounded-full border border-border-strong bg-surface px-6 text-[14px] font-semibold leading-[20px] text-brand">
                        Kelola Buku
                    </span>
                    <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                        Perbarui katalog perpustakaan. ({{ $bookCount }})
                    </p>
                </a>

                <a
                    href="{{ route('admin.programs.index') }}"
                    class="flex flex-col gap-3 rounded-[12px] border border-border-default bg-surface p-5 transition-colors hover:border-brand/40"
                >
                    <span class="inline-flex h-[48px] w-full items-center justify-center rounded-full border border-border-strong bg-surface px-6 text-[14px] font-semibold leading-[20px] text-brand">
                        Kelola Jadwal/Program
                    </span>
                    <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                        Atur program dan jadwal kegiatan. ({{ $programCount }})
                    </p>
                </a>

                <a
                    href="{{ route('admin.gallery.index') }}"
                    class="flex flex-col gap-3 rounded-[12px] border border-border-default bg-surface p-5 transition-colors hover:border-brand/40"
                >
                    <span class="inline-flex h-[48px] w-full items-center justify-center rounded-full border border-border-strong bg-surface px-6 text-[14px] font-semibold leading-[20px] text-brand">
                        Kelola Galeri
                    </span>
                    <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                        Unggah dokumentasi kegiatan. ({{ $galleryCount }})
                    </p>
                </a>

                <a
                    href="{{ route('admin.contributors.index') }}"
                    class="flex flex-col gap-3 rounded-[12px] border border-border-default bg-surface p-5 transition-colors hover:border-brand/40"
                >
                    <span class="inline-flex h-[48px] w-full items-center justify-center rounded-full border border-border-strong bg-surface px-6 text-[14px] font-semibold leading-[20px] text-brand">
                        Kelola Pengelola
                    </span>
                    <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                        Atur data pendiri, tim media, dan pengajar. ({{ $contributorCount }})
                    </p>
                </a>

                <a
                    href="{{ route('admin.about.edit') }}"
                    class="flex flex-col gap-3 rounded-[12px] border border-border-default bg-surface p-5 transition-colors hover:border-brand/40"
                >
                    <span class="inline-flex h-[48px] w-full items-center justify-center rounded-full border border-border-strong bg-surface px-6 text-[14px] font-semibold leading-[20px] text-brand">
                        Kelola Tentang Kami
                    </span>
                    <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                        Ganti gambar banner halaman Tentang Kami. ({{ $hasAboutBanner ? 'Gambar aktif' : 'Teks bawaan' }})
                    </p>
                </a>
            </div>
        </section>
    </div>
@endsection
