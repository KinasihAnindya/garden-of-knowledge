@extends('layouts.admin')

@section('title', 'Kelola Buku · Panel Admin')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-6 px-6 py-8 pb-16 xl:px-0">
        <section class="flex flex-col gap-1">
            <p class="text-[12px] font-semibold uppercase leading-[16px] tracking-wide text-brand">
                PANEL ADMIN
            </p>
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                Kelola Buku
            </h1>
            <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                Katalog buku
            </p>
        </section>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <form method="GET" action="{{ route('admin.books.index') }}" class="flex w-full max-w-[340px] flex-col gap-1.5">
                <label for="admin-book-search" class="text-[14px] font-semibold leading-[20px] text-text-primary">
                    Pencarian
                </label>
                <input
                    id="admin-book-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul buku..."
                    class="h-[48px] w-full rounded-[8px] border border-border-strong bg-surface px-4 text-[16px] text-text-primary placeholder:text-text-secondary focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                >
            </form>

            <a
                href="{{ route('admin.books.create') }}"
                class="inline-flex h-[48px] shrink-0 items-center justify-center rounded-full bg-brand px-6 text-[14px] font-semibold leading-[20px] text-white transition-colors hover:bg-brand-hover"
            >
                Tambah Buku
            </a>
        </div>

        <div class="flex flex-col gap-3">
            <div class="hidden grid-cols-12 rounded-[10px] bg-brand-soft px-6 py-3 text-[14px] font-semibold leading-[20px] text-brand md:grid">
                <div class="col-span-5">Judul</div>
                <div class="col-span-4">Informasi koleksi</div>
                <div class="col-span-3">Aksi</div>
            </div>

            @forelse ($books as $book)
                <div class="grid grid-cols-1 items-center gap-4 rounded-[12px] border border-border-default bg-surface px-6 py-4 md:grid-cols-12">
                    <div class="md:col-span-5 font-semibold text-brand">
                        {{ $book->title }}
                    </div>
                    <div class="md:col-span-4 text-[14px] text-text-secondary">
                        {{ $book->author ?: 'Penulis belum dicantumkan' }} · {{ $book->category ?: 'Umum' }}
                    </div>
                    <div class="flex items-center gap-2 md:col-span-3">
                        <a
                            href="{{ route('admin.books.edit', $book) }}"
                            class="inline-flex h-[42px] items-center justify-center rounded-full border border-border-strong bg-surface px-5 text-[14px] font-semibold text-brand hover:bg-brand-soft"
                        >
                            Ubah
                        </a>
                        <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini?')">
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
                    Belum ada buku.
                </div>
            @endforelse
        </div>
    </div>
@endsection
