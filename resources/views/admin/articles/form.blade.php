@extends('layouts.admin')

@section('title', ($article->exists ? 'Ubah' : 'Tambah').' Artikel · Panel Admin')

@section('content')
    <div class="mx-auto flex w-full max-w-[820px] flex-col gap-6 px-6 py-8 pb-16">
        <div>
            <a
                href="{{ route('admin.articles.index') }}"
                class="inline-flex items-center text-[14px] font-semibold text-brand hover:underline"
            >
                ← Kembali ke Kelola Artikel
            </a>
        </div>

        <h1 class="text-[28px] font-bold leading-[36px] text-brand">
            {{ $article->exists ? 'Ubah Artikel' : 'Tambah Artikel' }}
        </h1>

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
            class="flex flex-col gap-5 rounded-[12px] border border-border-default bg-surface p-6"
        >
            @csrf
            @if ($article->exists)
                @method('PUT')
            @endif

            <div class="flex flex-col gap-1.5">
                <label for="title" class="text-[14px] font-semibold text-text-primary">Judul Artikel</label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title', $article->title) }}"
                    required
                    class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none"
                >
                @error('title')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="flex flex-col gap-1.5">
                    <label for="topic" class="text-[14px] font-semibold text-text-primary">Topik</label>
                    <input
                        id="topic"
                        name="topic"
                        type="text"
                        value="{{ old('topic', $article->topic) }}"
                        required
                        class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none"
                    >
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="reading_time_minutes" class="text-[14px] font-semibold text-text-primary">Waktu baca (menit)</label>
                    <input
                        id="reading_time_minutes"
                        name="reading_time_minutes"
                        type="number"
                        min="1"
                        max="60"
                        value="{{ old('reading_time_minutes', $article->reading_time_minutes) }}"
                        required
                        class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none"
                    >
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="cover_tone" class="text-[14px] font-semibold text-text-primary">Warna sampul</label>
                    <select
                        id="cover_tone"
                        name="cover_tone"
                        class="h-[48px] w-full rounded-[8px] border border-border-strong bg-surface pl-4 pr-11 text-[16px] font-normal text-text-primary focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                    >
                        <option value="sage" @selected(old('cover_tone', $article->cover_tone) === 'sage')>Hijau lembut</option>
                        <option value="yellow" @selected(old('cover_tone', $article->cover_tone) === 'yellow')>Kuning lembut</option>
                        <option value="peach" @selected(old('cover_tone', $article->cover_tone) === 'peach')>Peach lembut</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <label for="author_name" class="text-[14px] font-semibold text-text-primary">Penulis</label>
                    <input
                        id="author_name"
                        name="author_name"
                        type="text"
                        value="{{ old('author_name', $article->author_name) }}"
                        required
                        class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none"
                    >
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="cover_label" class="text-[14px] font-semibold text-text-primary">Label sampul</label>
                    <input
                        id="cover_label"
                        name="cover_label"
                        type="text"
                        value="{{ old('cover_label', $article->cover_label) }}"
                        class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none"
                    >
                </div>
            </div>

            <div class="flex flex-col gap-3 rounded-[10px] border border-border-default bg-page p-4">
                <p class="text-[14px] font-semibold text-text-primary">Gambar Sampul (opsional)</p>

                @if ($article->cover_image_url)
                    <div class="overflow-hidden rounded-[8px] border border-border-default bg-surface">
                        <img src="{{ $article->cover_image_url }}" alt="Pratinjau sampul {{ $article->title }}" class="max-h-[220px] w-full object-cover">
                    </div>
                @endif

                <div class="flex flex-col gap-1.5">
                    <label for="cover_image" class="text-[13px] font-semibold text-text-primary">Unggah gambar sampul</label>
                    <input
                        id="cover_image"
                        name="cover_image"
                        type="file"
                        accept="image/*"
                        data-image-cropper
                        data-crop-aspect="16:9"
                        data-crop-max-width="1200"
                        data-crop-existing="{{ $article->cover_image_url }}"
                        class="w-full cursor-pointer rounded-[8px] border border-border-strong bg-surface px-3 py-2 text-[14px] text-text-secondary file:mr-4 file:cursor-pointer file:rounded-full file:border-0 file:bg-brand-soft file:px-4 file:py-2 file:text-[13px] file:font-semibold file:text-brand hover:file:bg-brand hover:file:text-white"
                    >
                    <p class="text-[12px] text-text-secondary">Format JPG, PNG, atau WebP (maks. 4 MB).</p>
                    @error('cover_image')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>

                @if ($article->cover_image_url)
                    <label class="inline-flex items-center gap-2.5 text-[13px] font-semibold text-text-primary">
                        <input type="checkbox" name="remove_cover_image" value="1" @checked(old('remove_cover_image')) class="h-4 w-4 accent-brand">
                        Hapus gambar sampul
                    </label>
                @endif
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="content" class="text-[14px] font-semibold text-text-primary">Isi Artikel</label>
                <textarea
                    id="content"
                    name="content"
                    rows="10"
                    required
                    data-rich-editor
                    class="rounded-[8px] border border-border-strong p-4 text-[16px] focus:border-brand focus:outline-none"
                >{{ old('content', $article->content) }}</textarea>
                <p class="text-[12px] text-text-secondary">
                    Gunakan tombol <strong>H1 / H2 / H3</strong> untuk subjudul, <strong>B</strong> untuk tebal, atau pisahkan paragraf dengan Enter.
                </p>
                @error('content')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
            </div>

            <label class="inline-flex items-center gap-2.5 text-[14px] font-semibold text-text-primary">
                <input
                    type="checkbox"
                    name="is_published"
                    value="1"
                    @checked(old('is_published', $article->is_published))
                    class="h-5 w-5 rounded border-border-strong text-brand accent-brand"
                >
                Terbitkan artikel
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="inline-flex h-[48px] cursor-pointer items-center justify-center rounded-full bg-brand px-7 text-[14px] font-semibold text-white hover:bg-brand-hover"
                >
                    Simpan Artikel
                </button>
                <a
                    href="{{ route('admin.articles.index') }}"
                    class="inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong px-6 text-[14px] font-semibold text-brand hover:bg-brand-soft"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
