@extends('layouts.public')

@section('title', 'Tentang Kami · Garden of Knowledge')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-8 px-6 py-8 xl:px-0">
        <section class="flex flex-col gap-2">
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                Tentang Garden of Knowledge
            </h1>
            <p class="text-[16px] font-normal leading-[24px] text-text-secondary">
                Komunitas literasi berbasis taman baca yang tumbuh bersama masyarakat.
            </p>
        </section>

        @if ($aboutBannerUrl)
            <section class="overflow-hidden rounded-[12px] bg-brand-soft">
                <img
                    src="{{ $aboutBannerUrl }}"
                    alt="Ruang kecil untuk mimpi yang besar. Garden of Knowledge."
                    class="block max-h-[420px] w-full object-cover object-center"
                >
            </section>
        @else
            <section class="flex min-h-[208px] flex-col items-center justify-center gap-3 rounded-[12px] bg-brand-soft px-8 py-12 text-center">
                <h2 class="text-[20px] font-semibold leading-[28px] text-brand">
                    Ruang kecil untuk mimpi yang besar.
                </h2>
                <p class="max-w-[760px] text-[14px] font-normal leading-[22px] text-text-primary">
                    Kami menghadirkan ruang belajar yang inklusif, menyenangkan, dan dekat dengan kehidupan sehari-hari.
                </p>
            </section>
        @endif

        <section class="flex flex-col gap-3">
            <h2 class="text-[20px] font-semibold leading-[28px] text-brand">
                Arah kami
            </h2>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="flex flex-col gap-2 rounded-[12px] border border-border-default bg-surface p-4">
                    <h3 class="text-[20px] font-semibold leading-[28px] text-brand">Visi</h3>
                    <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                        Menumbuhkan budaya literasi dan pembelajaran sepanjang hayat.
                    </p>
                </div>
                <div class="flex flex-col gap-2 rounded-[12px] border border-border-default bg-surface p-4">
                    <h3 class="text-[20px] font-semibold leading-[28px] text-brand">Misi</h3>
                    <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                        Membuka akses belajar, membangun komunitas, dan merawat rasa ingin tahu.
                    </p>
                </div>
            </div>
        </section>

        <section class="flex flex-col gap-3 pb-4">
            <h2 class="text-[20px] font-semibold leading-[28px] text-brand">
                The Founders
            </h2>
            <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                Tiga pendiri dengan semangat kolaborasi dan pendidikan.
            </p>

            <div class="mt-1 grid grid-cols-1 gap-6 md:grid-cols-3">
                @forelse ($founders as $index => $founder)
                    <div class="flex items-center gap-3 rounded-[12px] border border-border-default bg-surface p-3">
                        <div class="h-[52px] w-[52px] shrink-0 overflow-hidden rounded-[10px] bg-brand-soft flex items-center justify-center">
                            @if ($founder->photo_url)
                                <img src="{{ $founder->photo_url }}" alt="{{ $founder->name }}" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="flex flex-col gap-1 min-w-0">
                            <p class="text-[14px] font-semibold leading-[20px] text-brand truncate">
                                {{ $founder->name }}
                            </p>
                            <p class="text-[12px] font-semibold leading-[16px] text-text-secondary line-clamp-2">
                                {{ $founder->bio ?: ($founder->role ?: 'Profil dan latar belakang menyusul') }}
                            </p>
                        </div>
                    </div>
                @empty
                    @foreach ([1, 2, 3] as $number)
                        <div class="flex items-center gap-3 rounded-[12px] border border-border-default bg-surface p-3">
                            <div class="h-[52px] w-[52px] shrink-0 rounded-[10px] bg-brand-soft"></div>
                            <div class="flex flex-col gap-1">
                                <p class="text-[14px] font-semibold leading-[20px] text-brand">Pendiri {{ $number }}</p>
                                <p class="text-[12px] font-semibold leading-[16px] text-text-secondary">
                                    Profil dan latar belakang menyusul
                                </p>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </section>

        <section class="flex flex-col items-start justify-between gap-4 rounded-[12px] bg-brand-soft px-6 py-6 sm:flex-row sm:items-center sm:px-8">
            <div class="flex flex-col gap-1">
                <h2 class="text-[20px] font-semibold leading-[28px] text-brand">
                    Informasi Kunjungan
                </h2>
                <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                    Lihat lokasi, jam kunjungan, peta, dan ketentuan peminjaman buku.
                </p>
            </div>
            <a
                href="{{ route('visit.info') }}"
                class="inline-flex h-[48px] shrink-0 items-center justify-center rounded-full bg-brand px-6 text-[14px] font-semibold leading-[20px] text-white transition-colors hover:bg-brand-hover"
            >
                Informasi Kunjungan
            </a>
        </section>
    </div>
@endsection
