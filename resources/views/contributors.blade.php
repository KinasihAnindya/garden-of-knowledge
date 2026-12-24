@extends('layouts.public')

@section('title', 'Kontributor · Garden of Knowledge')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-10 px-6 py-8 pb-16 xl:px-0">
        <section class="flex flex-col gap-2">
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                Kontributor
            </h1>
            <p class="text-[16px] font-normal leading-[24px] text-text-secondary">
                Setiap kontribusi membantu ruang belajar ini terus bertumbuh.
            </p>
        </section>

        {{-- Three Founders --}}
        <section class="flex flex-col gap-5">
            <h2 class="text-center text-[20px] font-semibold leading-[28px] text-brand">
                Three Founders
            </h2>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($founders as $member)
                    <div class="flex flex-col gap-3 rounded-[12px] border border-border-default bg-surface p-4 text-center">
                        <div class="flex h-[180px] w-full items-center justify-center overflow-hidden rounded-[10px] {{ $member->cardBgClass() }}">
                            @if ($member->photo_url)
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-[12px] font-semibold text-text-secondary">Foto</span>
                            @endif
                        </div>
                        <div class="flex flex-col gap-1 pb-1">
                            <h3 class="text-[20px] font-semibold leading-[28px] text-brand">{{ $member->name }}</h3>
                            <p class="text-[14px] font-semibold leading-[20px] text-text-secondary">{{ $member->role ?: 'Peran belum diisi' }}</p>
                            <p class="pt-1 text-left text-[14px] font-normal leading-[22px] text-text-primary">
                                {{ $member->bio ?: 'Deskripsi singkat belum diisi.' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Media and Technology --}}
        <section class="flex flex-col gap-5">
            <h2 class="text-center text-[20px] font-semibold leading-[28px] text-brand">
                Media and Technology
            </h2>
            <div class="mx-auto grid w-full max-w-[760px] grid-cols-1 gap-6 md:grid-cols-2">
                @foreach ($mediaTeam as $member)
                    <div class="flex flex-col gap-3 rounded-[12px] border border-border-default bg-surface p-4 text-center">
                        <div class="flex h-[180px] w-full items-center justify-center overflow-hidden rounded-[10px] {{ $member->cardBgClass() }}">
                            @if ($member->photo_url)
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-[12px] font-semibold text-text-secondary">Foto</span>
                            @endif
                        </div>
                        <div class="flex flex-col gap-1 pb-1">
                            <h3 class="text-[20px] font-semibold leading-[28px] text-brand">{{ $member->name }}</h3>
                            <p class="text-[14px] font-semibold leading-[20px] text-text-secondary">{{ $member->role ?: 'Peran belum diisi' }}</p>
                            <p class="pt-1 text-left text-[14px] font-normal leading-[22px] text-text-primary">
                                {{ $member->bio ?: 'Deskripsi singkat belum diisi.' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Teachers (English Club) --}}
        <section class="flex flex-col gap-5">
            <h2 class="text-center text-[20px] font-semibold leading-[28px] text-brand">
                Teachers (English Club)
            </h2>
            <div class="mx-auto grid w-full max-w-[760px] grid-cols-1 gap-6 md:grid-cols-2">
                @foreach ($teachers as $member)
                    <div class="flex flex-col gap-3 rounded-[12px] border border-border-default bg-surface p-4 text-center">
                        <div class="flex h-[180px] w-full items-center justify-center overflow-hidden rounded-[10px] {{ $member->cardBgClass() }}">
                            @if ($member->photo_url)
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-[12px] font-semibold text-text-secondary">Foto</span>
                            @endif
                        </div>
                        <div class="flex flex-col gap-1 pb-1">
                            <h3 class="text-[20px] font-semibold leading-[28px] text-brand">{{ $member->name }}</h3>
                            <p class="text-[14px] font-semibold leading-[20px] text-text-secondary">{{ $member->role ?: 'Peran belum diisi' }}</p>
                            <p class="pt-1 text-left text-[14px] font-normal leading-[22px] text-text-primary">
                                {{ $member->bio ?: 'Deskripsi singkat belum diisi.' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Callout --}}
        <section class="flex flex-col items-center justify-center gap-3 rounded-[12px] bg-brand-soft px-6 py-10 text-center">
            <p class="text-[20px] font-semibold leading-[28px] text-brand">
                Ingin berkontribusi dalam kegiatan operasional Garden of Knowledge?
            </p>
            <a
                href="https://wa.me/6281212467029"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex h-[48px] items-center justify-center rounded-full bg-brand px-7 text-[14px] font-semibold leading-[20px] text-white transition-colors hover:bg-brand-hover"
            >
                Hubungi via WhatsApp
            </a>
        </section>
    </div>
@endsection
