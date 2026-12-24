@extends('layouts.public')

@section('title', 'Katalog Buku · Garden of Knowledge')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-8 px-6 py-8 pb-16 xl:px-0">
        <section class="flex flex-col items-center gap-2 text-center">
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                Katalog Buku
            </h1>
            <p class="text-[16px] font-normal leading-[24px] text-text-secondary">
                Temukan bacaan yang cocok untuk rasa ingin tahumu.
            </p>
        </section>

        <form method="GET" action="{{ route('books.index') }}" class="mx-auto grid w-full max-w-[900px] grid-cols-1 gap-4 md:grid-cols-12">
            <div class="flex flex-col gap-1.5 md:col-span-8">
                <label for="book-search" class="text-[14px] font-semibold leading-[20px] text-text-primary">
                    Cari judul atau penulis
                </label>
                <input
                    id="book-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Masukkan kata kunci"
                    class="h-[48px] w-full rounded-[8px] border border-border-strong bg-surface px-4 text-[16px] font-normal text-text-primary placeholder:text-text-secondary focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                >
            </div>

            <div class="flex flex-col gap-1.5 md:col-span-4">
                <label for="book-category" class="text-[14px] font-semibold leading-[20px] text-text-primary">
                    Kategori buku
                </label>
                <select
                    id="book-category"
                    name="kategori"
                    onchange="this.form.submit()"
                    class="h-[48px] w-full rounded-[8px] border border-border-strong bg-surface pl-4 pr-11 text-[16px] font-normal text-text-primary focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                >
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected($selectedCategory === $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        <section class="flex flex-col gap-3">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-[20px] font-semibold leading-[28px] text-brand">
                    Koleksi pilihan
                </h2>
                <a
                    href="{{ route('visit.info') }}"
                    class="text-[14px] font-semibold leading-[20px] text-warm hover:underline"
                >
                    Informasi Kunjungan →
                </a>
            </div>

            @if ($books->isEmpty())
                <div class="flex flex-col items-center justify-center gap-3 rounded-[12px] bg-brand-soft px-6 py-14 text-center">
                    <p class="text-[20px] font-semibold leading-[28px] text-brand">
                        Belum ada buku yang cocok
                    </p>
                    <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                        Coba kata kunci atau kategori lain.
                    </p>
                    <div class="mt-1 flex flex-wrap items-center justify-center gap-3">
                        <a
                            href="{{ route('visit.info') }}"
                            class="inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong bg-surface px-6 text-[14px] font-semibold leading-[20px] text-brand hover:bg-white"
                        >
                            Informasi Kunjungan
                        </a>
                        @if ($search !== '' || $selectedCategory !== '')
                            <a
                                href="{{ route('books.index') }}"
                                class="inline-flex h-[48px] items-center justify-center rounded-full bg-brand px-6 text-[14px] font-semibold leading-[20px] text-white hover:bg-brand-hover"
                            >
                                Reset Pencarian
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="overflow-x-auto rounded-[12px] border border-border-default">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="bg-brand-soft text-[14px] font-semibold leading-[20px] text-brand">
                                <th class="px-5 py-3.5 w-[55%]">Judul</th>
                                <th class="px-5 py-3.5 w-[25%]">Penulis</th>
                                <th class="px-5 py-3.5 w-[20%]">Kategori</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-default bg-surface text-[14px] leading-[22px]">
                            @foreach ($books as $book)
                                <tr>
                                    <td class="px-5 py-4 font-semibold text-text-primary">
                                        {{ $book->title }}
                                    </td>
                                    <td class="px-5 py-4 text-text-secondary">
                                        {{ $book->author ?: 'Penulis belum dicantumkan' }}
                                    </td>
                                    <td class="px-5 py-4 text-text-secondary">
                                        {{ $book->category ?: '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
