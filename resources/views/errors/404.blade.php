@extends('layouts.public')

@section('title', '404 Halaman Tidak Ditemukan · Garden of Knowledge')

@section('content')
    <section class="mx-auto flex w-full max-w-[1152px] items-center justify-center px-6 py-20 xl:px-0">
        <div class="flex w-full max-w-[680px] flex-col items-center gap-4 rounded-[12px] bg-brand-soft px-8 py-14 text-center">
            <p class="text-[32px] font-bold leading-[40px] text-brand">404</p>
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-[40px] text-brand">
                Halaman tidak ditemukan
            </h1>
            <p class="text-[16px] font-normal leading-[24px] text-text-secondary">
                Tautan yang kamu buka mungkin sudah dipindahkan atau tidak tersedia.
            </p>
            <a
                href="{{ route('home') }}"
                class="mt-2 inline-flex h-[48px] items-center justify-center rounded-full bg-brand px-7 text-[14px] font-semibold leading-[20px] text-white transition-colors hover:bg-brand-hover"
            >
                Kembali ke Beranda
            </a>
        </div>
    </section>
@endsection
