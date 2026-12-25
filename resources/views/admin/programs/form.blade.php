@extends('layouts.admin')

@section('title', ($program->exists ? 'Ubah' : 'Tambah').' Program · Panel Admin')

@section('content')
    <div class="mx-auto flex w-full max-w-[760px] flex-col gap-6 px-6 py-8 pb-16">
        <div>
            <a href="{{ route('admin.programs.index') }}" class="inline-flex items-center text-[14px] font-semibold text-brand hover:underline">
                ← Kembali ke Kelola Jadwal &amp; Program
            </a>
        </div>

        <h1 class="text-[28px] font-bold leading-[36px] text-brand">
            {{ $program->exists ? 'Ubah Program' : 'Tambah Program' }}
        </h1>

        @if ($program->exists)
            <div class="flex flex-col items-start justify-between gap-3 rounded-[12px] bg-brand-soft px-5 py-4 sm:flex-row sm:items-center">
                <p class="text-[14px] text-text-primary">
                    Program ini memiliki <span class="font-semibold text-brand">{{ $galleryCount }}</span> item dokumentasi di galeri sliding.
                </p>
                <a
                    href="{{ route('admin.gallery.index') }}"
                    class="inline-flex h-[40px] shrink-0 items-center justify-center rounded-full border border-border-strong bg-surface px-4 text-[13px] font-semibold text-brand hover:bg-white"
                >
                    Kelola Galeri
                </a>
            </div>
        @endif

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}"
            class="flex flex-col gap-5 rounded-[12px] border border-border-default bg-surface p-6"
        >
            @csrf
            @if ($program->exists)
                @method('PUT')
            @endif

            <div class="flex flex-col gap-1.5">
                <label for="name" class="text-[14px] font-semibold text-text-primary">Nama Program</label>
                <input id="name" name="name" type="text" value="{{ old('name', $program->name) }}" required class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                @error('name')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <label for="age_range" class="text-[14px] font-semibold text-text-primary">Rentang usia</label>
                    <input id="age_range" name="age_range" type="text" value="{{ old('age_range', $program->age_range) }}" placeholder="6–8 tahun" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="card_tone" class="text-[14px] font-semibold text-text-primary">Warna kartu</label>
                    <select id="card_tone" name="card_tone" class="h-[48px] w-full rounded-[8px] border border-border-strong bg-surface pl-4 pr-11 text-[16px] font-normal text-text-primary focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                        <option value="sage" @selected(old('card_tone', $program->card_tone) === 'sage')>Hijau lembut</option>
                        <option value="yellow" @selected(old('card_tone', $program->card_tone) === 'yellow')>Kuning lembut</option>
                        <option value="peach" @selected(old('card_tone', $program->card_tone) === 'peach')>Peach lembut</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <label for="schedule_label" class="text-[14px] font-semibold text-text-primary">Jadwal</label>
                    <input id="schedule_label" name="schedule_label" type="text" value="{{ old('schedule_label', $program->schedule_label) }}" placeholder="Sabtu · 09.00–10.00" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="quota_label" class="text-[14px] font-semibold text-text-primary">Kuota kelas</label>
                    <input id="quota_label" name="quota_label" type="text" value="{{ old('quota_label', $program->quota_label) }}" placeholder="20 Siswa" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="summary" class="text-[14px] font-semibold text-text-primary">Ringkasan singkat (tampil utama di kartu katalog)</label>
                <input id="summary" name="summary" type="text" value="{{ old('summary', $program->summary) }}" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                @error('summary')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="description" class="text-[14px] font-semibold text-text-primary">Deskripsi kegiatan</label>
                <textarea id="description" name="description" rows="3" class="rounded-[8px] border border-border-strong p-4 text-[16px] focus:border-brand focus:outline-none">{{ old('description', $program->description) }}</textarea>
                @error('description')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="learning_methods" class="text-[14px] font-semibold text-text-primary">Metode belajar</label>
                <input id="learning_methods" name="learning_methods" type="text" value="{{ old('learning_methods', $program->learning_methods) }}" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                @error('learning_methods')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-3 rounded-[10px] border border-border-default bg-page p-4">
                <p class="text-[14px] font-semibold text-text-primary">Foto Cover Program</p>

                @if ($program->image_url)
                    <div class="overflow-hidden rounded-[8px] border border-border-default bg-surface">
                        <img src="{{ $program->image_url }}" alt="Pratinjau foto {{ $program->name }}" class="max-h-[220px] w-full object-cover">
                    </div>
                @endif

                <div class="flex flex-col gap-1.5">
                    <label for="image" class="text-[13px] font-semibold text-text-primary">Unggah foto cover program</label>
                    <input id="image" name="image" type="file" accept="image/*" data-image-cropper data-crop-aspect="16:9" data-crop-max-width="1200" data-crop-existing="{{ $program->image_url }}" class="w-full cursor-pointer rounded-[8px] border border-border-strong bg-surface px-3 py-2 text-[14px] text-text-secondary file:mr-4 file:cursor-pointer file:rounded-full file:border-0 file:bg-brand-soft file:px-4 file:py-2 file:text-[13px] file:font-semibold file:text-brand hover:file:bg-brand hover:file:text-white">
                    <p class="text-[12px] text-text-secondary">Format JPG, PNG, atau WebP (maks. 4 MB).</p>
                    @error('image')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>

                @if ($program->image_url)
                    <label class="inline-flex items-center gap-2.5 text-[13px] font-semibold text-text-primary">
                        <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image')) class="h-4 w-4 accent-brand">
                        Hapus foto cover program
                    </label>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <label for="registration_url" class="text-[14px] font-semibold text-text-primary">URL Formulir Eksternal (opsional)</label>
                    <input id="registration_url" name="registration_url" type="url" value="{{ old('registration_url', $program->registration_url) }}" placeholder="https://forms.gle/..." class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                    @error('registration_url')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="sort_order" class="text-[14px] font-semibold text-text-primary">Urutan tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $program->sort_order) }}" required class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                    @error('sort_order')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label class="inline-flex items-center gap-2.5 text-[14px] font-semibold text-text-primary">
                    <input type="checkbox" name="quota_confirmed" value="1" @checked(old('quota_confirmed', $program->quota_confirmed)) class="h-5 w-5 accent-brand">
                    Kuota sudah dikonfirmasi
                </label>
                <label class="inline-flex items-center gap-2.5 text-[14px] font-semibold text-text-primary">
                    <input type="checkbox" name="is_featured_schedule" value="1" @checked(old('is_featured_schedule', $program->is_featured_schedule)) class="h-5 w-5 accent-brand">
                    Tampilkan di jadwal kelas halaman Beranda
                </label>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex h-[48px] cursor-pointer items-center justify-center rounded-full bg-brand px-7 text-[14px] font-semibold text-white hover:bg-brand-hover">
                    Simpan Program
                </button>
                <a href="{{ route('admin.programs.index') }}" class="inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong px-6 text-[14px] font-semibold text-brand hover:bg-brand-soft">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
