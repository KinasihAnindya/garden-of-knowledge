@extends('layouts.admin')

@section('title', 'Kelola Tentang Kami · Panel Admin')

@section('content')
    @use('App\Models\SiteSetting')
    <div class="mx-auto flex w-full max-w-[760px] flex-col gap-6 px-6 py-8 pb-16">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-[14px] font-semibold text-brand hover:underline">
                ← Kembali ke Dashboard
            </a>
        </div>

        <div class="flex flex-col gap-1">
            <h1 class="text-[28px] font-bold leading-[36px] text-brand">
                Kelola Tentang Kami
            </h1>
            <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                Ubah teks, visi &amp; misi, serta gambar banner pada halaman Tentang Kami.
            </p>
        </div>

        <section class="flex flex-col gap-2">
            <p class="text-[14px] font-semibold text-text-primary">Pratinjau banner saat ini</p>
            @if ($bannerImageUrl)
                <div class="overflow-hidden rounded-[12px] border border-border-default bg-brand-soft">
                    <img
                        src="{{ $bannerImageUrl }}"
                        alt="Pratinjau banner Tentang Kami"
                        class="block max-h-[360px] w-full object-cover object-center"
                    >
                </div>
            @else
                <div class="flex min-h-[160px] flex-col items-center justify-center gap-2 rounded-[12px] border border-border-default bg-brand-soft px-6 py-8 text-center">
                    <p class="text-[18px] font-semibold leading-[26px] text-brand">
                        {{ $aboutContent[SiteSetting::ABOUT_BANNER_HEADING] }}
                    </p>
                    <p class="max-w-[600px] text-[13px] font-normal leading-[20px] text-text-primary">
                        {{ $aboutContent[SiteSetting::ABOUT_BANNER_SUBTITLE] }}
                    </p>
                    <span class="mt-1 text-[12px] font-semibold text-text-secondary">
                        Belum ada gambar banner — menampilkan teks di atas.
                    </span>
                </div>
            @endif
        </section>

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ route('admin.about.update') }}"
            class="flex flex-col gap-6 rounded-[12px] border border-border-default bg-surface p-6"
        >
            @csrf
            @method('PUT')

            {{-- Header Halaman --}}
            <div class="flex flex-col gap-4 border-b border-border-default pb-5">
                <h2 class="text-[16px] font-semibold text-brand">Header Halaman</h2>

                <div class="flex flex-col gap-1.5">
                    <label for="about_page_title" class="text-[14px] font-semibold text-text-primary">Judul Halaman</label>
                    <input id="about_page_title" name="about_page_title" type="text" value="{{ old('about_page_title', $aboutContent[SiteSetting::ABOUT_PAGE_TITLE]) }}" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                    @error('about_page_title')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="about_page_subtitle" class="text-[14px] font-semibold text-text-primary">Subjudul Halaman</label>
                    <textarea id="about_page_subtitle" name="about_page_subtitle" rows="2" class="rounded-[8px] border border-border-strong p-4 text-[16px] focus:border-brand focus:outline-none">{{ old('about_page_subtitle', $aboutContent[SiteSetting::ABOUT_PAGE_SUBTITLE]) }}</textarea>
                    @error('about_page_subtitle')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Banner --}}
            <div class="flex flex-col gap-4 border-b border-border-default pb-5">
                <h2 class="text-[16px] font-semibold text-brand">Banner Utama</h2>

                <div class="flex flex-col gap-1.5">
                    <label for="about_banner_heading" class="text-[14px] font-semibold text-text-primary">Judul Banner (saat tanpa gambar)</label>
                    <input id="about_banner_heading" name="about_banner_heading" type="text" value="{{ old('about_banner_heading', $aboutContent[SiteSetting::ABOUT_BANNER_HEADING]) }}" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                    @error('about_banner_heading')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="about_banner_subtitle" class="text-[14px] font-semibold text-text-primary">Deskripsi Banner (saat tanpa gambar)</label>
                    <textarea id="about_banner_subtitle" name="about_banner_subtitle" rows="2" class="rounded-[8px] border border-border-strong p-4 text-[16px] focus:border-brand focus:outline-none">{{ old('about_banner_subtitle', $aboutContent[SiteSetting::ABOUT_BANNER_SUBTITLE]) }}</textarea>
                    @error('about_banner_subtitle')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="banner_image" class="text-[14px] font-semibold text-text-primary">
                        Unggah gambar banner (opsional)
                    </label>
                    <input
                        id="banner_image"
                        name="banner_image"
                        type="file"
                        accept="image/*"
                        data-image-cropper
                        data-crop-aspect="21:9"
                        data-crop-max-width="1400"
                        data-crop-existing="{{ $bannerImageUrl }}"
                        class="w-full cursor-pointer rounded-[8px] border border-border-strong bg-surface px-3 py-2 text-[14px] text-text-secondary file:mr-4 file:cursor-pointer file:rounded-full file:border-0 file:bg-brand-soft file:px-4 file:py-2 file:text-[13px] file:font-semibold file:text-brand hover:file:bg-brand hover:file:text-white"
                    >
                    <p class="text-[12px] text-text-secondary">
                        Format gambar JPG, PNG, atau WebP (maks. 4 MB). Rekomendasi rasio lanskap lebar.
                    </p>
                    @error('banner_image')
                        <p class="text-[12px] font-semibold text-error">{{ $message }}</p>
                    @enderror
                </div>

                @if ($bannerImageUrl)
                    <label class="inline-flex items-center gap-2.5 text-[14px] font-semibold text-text-primary">
                        <input
                            type="checkbox"
                            name="remove_banner_image"
                            value="1"
                            @checked(old('remove_banner_image'))
                            class="h-5 w-5 accent-brand"
                        >
                        Hapus gambar banner dan kembalikan ke teks di atas
                    </label>
                @endif
            </div>

            {{-- Arah Kami (Visi & Misi) --}}
            <div class="flex flex-col gap-4 border-b border-border-default pb-5">
                <h2 class="text-[16px] font-semibold text-brand">Arah Kami (Visi &amp; Misi)</h2>

                <div class="flex flex-col gap-1.5">
                    <label for="about_direction_title" class="text-[14px] font-semibold text-text-primary">Judul Bagian</label>
                    <input id="about_direction_title" name="about_direction_title" type="text" value="{{ old('about_direction_title', $aboutContent[SiteSetting::ABOUT_DIRECTION_TITLE]) }}" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                    @error('about_direction_title')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex flex-col gap-3 rounded-[10px] border border-border-default bg-page p-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="about_vision_title" class="text-[13px] font-semibold text-text-primary">Judul Kartu 1</label>
                            <input id="about_vision_title" name="about_vision_title" type="text" value="{{ old('about_vision_title', $aboutContent[SiteSetting::ABOUT_VISION_TITLE]) }}" class="h-[44px] rounded-[8px] border border-border-strong bg-surface px-3 text-[15px] focus:border-brand focus:outline-none">
                            @error('about_vision_title')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label for="about_vision_body" class="text-[13px] font-semibold text-text-primary">Isi Visi</label>
                            <textarea id="about_vision_body" name="about_vision_body" rows="3" class="rounded-[8px] border border-border-strong bg-surface p-3 text-[15px] focus:border-brand focus:outline-none">{{ old('about_vision_body', $aboutContent[SiteSetting::ABOUT_VISION_BODY]) }}</textarea>
                            @error('about_vision_body')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 rounded-[10px] border border-border-default bg-page p-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="about_mission_title" class="text-[13px] font-semibold text-text-primary">Judul Kartu 2</label>
                            <input id="about_mission_title" name="about_mission_title" type="text" value="{{ old('about_mission_title', $aboutContent[SiteSetting::ABOUT_MISSION_TITLE]) }}" class="h-[44px] rounded-[8px] border border-border-strong bg-surface px-3 text-[15px] focus:border-brand focus:outline-none">
                            @error('about_mission_title')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label for="about_mission_body" class="text-[13px] font-semibold text-text-primary">Isi Misi</label>
                            <textarea id="about_mission_body" name="about_mission_body" rows="3" class="rounded-[8px] border border-border-strong bg-surface p-3 text-[15px] focus:border-brand focus:outline-none">{{ old('about_mission_body', $aboutContent[SiteSetting::ABOUT_MISSION_BODY]) }}</textarea>
                            @error('about_mission_body')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pendiri & Ajakan Kunjungan --}}
            <div class="flex flex-col gap-4">
                <h2 class="text-[16px] font-semibold text-brand">Bagian Pendiri &amp; Ajakan Kunjungan</h2>
                <p class="text-[12px] text-text-secondary">
                    Kartu profil pendiri diambil otomatis dari menu <a href="{{ route('admin.contributors.index') }}" class="font-semibold text-brand hover:underline">Kelola Pengelola</a> (kelompok Three Founders).
                </p>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="about_founders_title" class="text-[14px] font-semibold text-text-primary">Judul Bagian Pendiri</label>
                        <input id="about_founders_title" name="about_founders_title" type="text" value="{{ old('about_founders_title', $aboutContent[SiteSetting::ABOUT_FOUNDERS_TITLE]) }}" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                        @error('about_founders_title')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="about_founders_subtitle" class="text-[14px] font-semibold text-text-primary">Subjudul Bagian Pendiri</label>
                        <input id="about_founders_subtitle" name="about_founders_subtitle" type="text" value="{{ old('about_founders_subtitle', $aboutContent[SiteSetting::ABOUT_FOUNDERS_SUBTITLE]) }}" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                        @error('about_founders_subtitle')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="about_visit_title" class="text-[14px] font-semibold text-text-primary">Judul Ajakan Kunjungan</label>
                        <input id="about_visit_title" name="about_visit_title" type="text" value="{{ old('about_visit_title', $aboutContent[SiteSetting::ABOUT_VISIT_TITLE]) }}" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                        @error('about_visit_title')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="about_visit_subtitle" class="text-[14px] font-semibold text-text-primary">Deskripsi Ajakan Kunjungan</label>
                        <input id="about_visit_subtitle" name="about_visit_subtitle" type="text" value="{{ old('about_visit_subtitle', $aboutContent[SiteSetting::ABOUT_VISIT_SUBTITLE]) }}" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                        @error('about_visit_subtitle')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="inline-flex h-[48px] cursor-pointer items-center justify-center rounded-full bg-brand px-7 text-[14px] font-semibold text-white hover:bg-brand-hover"
                >
                    Simpan Perubahan
                </button>
                <a
                    href="{{ route('about') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong px-6 text-[14px] font-semibold text-brand hover:bg-brand-soft"
                >
                    Lihat Halaman
                </a>
            </div>
        </form>
    </div>
@endsection
