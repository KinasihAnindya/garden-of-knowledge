@extends('layouts.admin')

@section('title', ($book->exists ? 'Ubah' : 'Tambah').' Buku · Panel Admin')

@section('content')
    <div class="mx-auto flex w-full max-w-[720px] flex-col gap-6 px-6 py-8 pb-16">
        <div>
            <a href="{{ route('admin.books.index') }}" class="inline-flex items-center text-[14px] font-semibold text-brand hover:underline">
                ← Kembali ke Kelola Buku
            </a>
        </div>

        <h1 class="text-[28px] font-bold leading-[36px] text-brand">
            {{ $book->exists ? 'Ubah Buku' : 'Tambah Buku' }}
        </h1>

        <form
            method="POST"
            action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}"
            class="flex flex-col gap-5 rounded-[12px] border border-border-default bg-surface p-6"
        >
            @csrf
            @if ($book->exists)
                @method('PUT')
            @endif

            <div class="flex flex-col gap-1.5">
                <label for="title" class="text-[14px] font-semibold text-text-primary">Judul Buku</label>
                <input id="title" name="title" type="text" value="{{ old('title', $book->title) }}" required class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                @error('title')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <label for="author" class="text-[14px] font-semibold text-text-primary">Penulis</label>
                    <input id="author" name="author" type="text" value="{{ old('author', $book->author) }}" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="category" class="text-[14px] font-semibold text-text-primary">Kategori</label>
                    <input id="category" name="category" type="text" value="{{ old('category', $book->category) }}" placeholder="Contoh: Cerita Anak, Bahasa" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex h-[48px] cursor-pointer items-center justify-center rounded-full bg-brand px-7 text-[14px] font-semibold text-white hover:bg-brand-hover">
                    Simpan Buku
                </button>
                <a href="{{ route('admin.books.index') }}" class="inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong px-6 text-[14px] font-semibold text-brand hover:bg-brand-soft">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
