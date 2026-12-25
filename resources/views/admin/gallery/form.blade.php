@extends('layouts.admin')

@section('title', ($item->exists ? 'Ubah' : 'Unggah').' Foto · Panel Admin')

@section('content')
    <div class="mx-auto flex w-full max-w-[720px] flex-col gap-6 px-6 py-8 pb-16">
        <div>
            <a href="{{ route('admin.gallery.index') }}" class="inline-flex items-center text-[14px] font-semibold text-brand hover:underline">
                ← Kembali ke Kelola Galeri
            </a>
        </div>

        <h1 class="text-[28px] font-bold leading-[36px] text-brand">
            {{ $item->exists ? 'Ubah Dokumentasi Foto' : 'Unggah Foto' }}
        </h1>

        <div class="rounded-[12px] bg-accent-soft px-5 py-3.5 text-[14px] font-semibold text-text-primary">
            Pastikan foto anak telah memiliki izin penggunaan.
        </div>

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ $item->exists ? route('admin.gallery.update', $item) : route('admin.gallery.store') }}"
            class="flex flex-col gap-5 rounded-[12px] border border-border-default bg-surface p-6"
        >
            @csrf
            @if ($item->exists)
                @method('PUT')
            @endif

            <div class="flex flex-col gap-1.5">
                <label for="title" class="text-[14px] font-semibold text-text-primary">Judul Foto</label>
                <input id="title" name="title" type="text" value="{{ old('title', $item->title) }}" required class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                @error('title')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <label for="program_id" class="text-[14px] font-semibold text-text-primary">Program</label>
                    <select id="program_id" name="program_id" class="h-[48px] w-full rounded-[8px] border border-border-strong bg-surface pl-4 pr-11 text-[16px] font-normal text-text-primary focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                        <option value="">Umum</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}" @selected((string) old('program_id', $item->program_id) === (string) $program->id)>
                                {{ $program->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="group_title" class="text-[14px] font-semibold text-text-primary">Kelompok dokumentasi</label>
                    <input id="group_title" name="group_title" type="text" value="{{ old('group_title', $item->group_title) }}" required class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="flex flex-col gap-1.5">
                    <label for="activity_date" class="text-[14px] font-semibold text-text-primary">Tanggal kegiatan</label>
                    <input id="activity_date" name="activity_date" type="text" value="{{ old('activity_date', $item->activity_date) }}" placeholder="Contoh: 12 Des 2026" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="card_tone" class="text-[14px] font-semibold text-text-primary">Warna placeholder</label>
                    <select id="card_tone" name="card_tone" class="h-[48px] w-full rounded-[8px] border border-border-strong bg-surface pl-4 pr-11 text-[16px] font-normal text-text-primary focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                        <option value="sage" @selected(old('card_tone', $item->card_tone) === 'sage')>Hijau lembut</option>
                        <option value="yellow" @selected(old('card_tone', $item->card_tone) === 'yellow')>Kuning lembut</option>
                        <option value="peach" @selected(old('card_tone', $item->card_tone) === 'peach')>Peach lembut</option>
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="sort_order" class="text-[14px] font-semibold text-text-primary">Urutan</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $item->sort_order) }}" required class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                </div>
            </div>

            <div class="flex flex-col gap-3 rounded-[10px] border border-border-default bg-page p-4">
                <p class="text-[14px] font-semibold text-text-primary">Foto Dokumentasi</p>

                @if ($item->image_url)
                    <div class="overflow-hidden rounded-[8px] border border-border-default bg-surface">
                        <img src="{{ $item->image_url }}" alt="Pratinjau foto {{ $item->title }}" class="max-h-[240px] w-full object-cover">
                    </div>
                @endif

                <div class="flex flex-col gap-1.5">
                    <label for="image" class="text-[13px] font-semibold text-text-primary">Unggah file foto</label>
                    <input id="image" name="image" type="file" accept="image/*" data-image-cropper data-crop-aspect="16:9" data-crop-max-width="1200" data-crop-existing="{{ $item->image_url }}" class="w-full cursor-pointer rounded-[8px] border border-border-strong bg-surface px-3 py-2 text-[14px] text-text-secondary file:mr-4 file:cursor-pointer file:rounded-full file:border-0 file:bg-brand-soft file:px-4 file:py-2 file:text-[13px] file:font-semibold file:text-brand hover:file:bg-brand hover:file:text-white">
                    <p class="text-[12px] text-text-secondary">Format JPG, PNG, atau WebP (maks. 4 MB).</p>
                    @error('image')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>

                @if ($item->image_url)
                    <label class="inline-flex items-center gap-2.5 text-[13px] font-semibold text-text-primary">
                        <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image')) class="h-4 w-4 accent-brand">
                        Hapus foto dokumentasi
                    </label>
                @endif
            </div>

            <label class="inline-flex items-center gap-2.5 text-[14px] font-semibold text-text-primary">
                <input type="checkbox" name="has_photo_consent" value="1" @checked(old('has_photo_consent', $item->has_photo_consent)) class="h-5 w-5 accent-brand">
                Foto telah memiliki izin penggunaan dari orang tua/wali
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex h-[48px] cursor-pointer items-center justify-center rounded-full bg-brand px-7 text-[14px] font-semibold text-white hover:bg-brand-hover">
                    Simpan Foto
                </button>
                <a href="{{ route('admin.gallery.index') }}" class="inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong px-6 text-[14px] font-semibold text-brand hover:bg-brand-soft">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
