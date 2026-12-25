@extends('layouts.admin')

@section('title', 'Kelola Tentang Kami · Panel Admin')

@section('content')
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
                Ganti bagian banner “Ruang kecil untuk mimpi yang besar.” di halaman Tentang Kami dengan gambar.
            </p>
        </div>

        <section class="flex flex-col gap-2">
            <p class="text-[14px] font-semibold text-text-primary">Pratinjau saat ini</p>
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
                        Ruang kecil untuk mimpi yang besar.
                    </p>
                    <p class="max-w-[600px] text-[13px] font-normal leading-[20px] text-text-primary">
                        Kami menghadirkan ruang belajar yang inklusif, menyenangkan, dan dekat dengan kehidupan sehari-hari.
                    </p>
                    <span class="mt-1 text-[12px] font-semibold text-text-secondary">
                        Belum ada gambar banner — menampilkan teks bawaan.
                    </span>
                </div>
            @endif
        </section>

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ route('admin.about.update') }}"
            class="flex flex-col gap-5 rounded-[12px] border border-border-default bg-surface p-6"
        >
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-1.5">
                <label for="banner_image" class="text-[14px] font-semibold text-text-primary">
                    Unggah gambar banner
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
                    Hapus gambar banner dan kembalikan ke teks bawaan
                </label>
            @endif

            <div class="flex items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="inline-flex h-[48px] cursor-pointer items-center justify-center rounded-full bg-brand px-7 text-[14px] font-semibold text-white hover:bg-brand-hover"
                >
                    Simpan Perubahan
                </button>
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong px-6 text-[14px] font-semibold text-brand hover:bg-brand-soft"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
