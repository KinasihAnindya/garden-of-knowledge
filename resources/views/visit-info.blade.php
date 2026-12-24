@extends('layouts.public')

@section('title', 'Informasi Kunjungan · Garden of Knowledge')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-8 px-6 py-8 pb-16 xl:px-0">
        <section class="flex flex-col gap-2">
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                Informasi Kunjungan
            </h1>
            <p class="text-[16px] font-normal leading-[24px] text-text-secondary">
                Semua yang perlu kamu ketahui sebelum datang.
            </p>
        </section>

        <section class="flex flex-col gap-3">
            <h2 class="text-[20px] font-semibold leading-[28px] text-brand">
                Rencanakan kunjungan
            </h2>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="flex flex-col gap-4 lg:col-span-5">
                    <div class="flex flex-col gap-2 rounded-[12px] border border-border-default bg-surface p-4">
                        <h3 class="text-[20px] font-semibold leading-[28px] text-brand">Lokasi</h3>
                        <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                            Perum Rengganis 2, Blok N-18, Kabupaten Jember.
                        </p>
                    </div>

                    <div class="flex flex-col gap-2 rounded-[12px] border border-border-default bg-surface p-4">
                        <h3 class="text-[20px] font-semibold leading-[28px] text-brand">Jam kunjungan</h3>
                        <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                            Kunjungan perpustakaan tersedia 24 Jam. Periksa jadwal kelas English Club untuk jadwal lebih lanjutnya.
                        </p>
                    </div>

                    <div class="flex flex-col gap-2 rounded-[12px] border border-border-default bg-surface p-4">
                        <h3 class="text-[20px] font-semibold leading-[28px] text-brand">Peminjaman buku</h3>
                        <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                            Lihat ketersediaan buku pada perpustakaan dan lakukan peminjaman jika diinginkan. Jangan lupa untuk mengembalikannya!
                        </p>
                    </div>

                    <div class="pt-1">
                        <a
                            href="https://maps.app.goo.gl/fBN51GNNteSTqvGz7"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong bg-surface px-7 text-[14px] font-semibold leading-[20px] text-brand transition-colors hover:bg-brand-soft"
                        >
                            Buka Google Maps
                        </a>
                    </div>
                </div>

                <div class="min-h-[380px] overflow-hidden rounded-[12px] border border-border-default bg-brand-soft lg:col-span-7 lg:min-h-full">
                    <iframe
                        src="https://maps.google.com/maps?q=-8.1582913,113.7401831&hl=id&z=16&output=embed"
                        title="Peta lokasi Garden of Knowledge"
                        class="h-full min-h-[380px] w-full border-0"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                </div>
            </div>
        </section>
    </div>
@endsection
