@extends('layouts.admin')

@section('title', 'Kelola Pengelola · Panel Admin')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-6 px-6 py-8 pb-16 xl:px-0">
        <section class="flex flex-col gap-1">
            <p class="text-[12px] font-semibold uppercase leading-[16px] tracking-wide text-brand">
                PANEL ADMIN
            </p>
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                Kelola Pengelola
            </h1>
            <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                Daftar pendiri, tim media &amp; teknologi, dan pengajar yang tampil di Tentang Kami dan Kontributor.
            </p>
        </section>

        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <form method="GET" action="{{ route('admin.contributors.index') }}" class="flex w-full max-w-[620px] flex-col gap-3 sm:flex-row sm:items-end">
                <div class="flex flex-1 flex-col gap-1.5">
                    <label for="admin-contributor-search" class="text-[14px] font-semibold leading-[20px] text-text-primary">
                        Pencarian
                    </label>
                    <input
                        id="admin-contributor-search"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari nama atau peran..."
                        class="h-[48px] w-full rounded-[8px] border border-border-strong bg-surface px-4 text-[16px] text-text-primary placeholder:text-text-secondary focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                    >
                </div>

                <div class="flex w-full flex-col gap-1.5 sm:w-[240px]">
                    <label for="admin-contributor-group" class="text-[14px] font-semibold leading-[20px] text-text-primary">
                        Kelompok
                    </label>
                    <select
                        id="admin-contributor-group"
                        name="grup"
                        onchange="this.form.submit()"
                        class="h-[48px] w-full rounded-[8px] border border-border-strong bg-surface pl-4 pr-11 text-[16px] font-normal text-text-primary focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                    >
                        <option value="">Semua kelompok</option>
                        @foreach ($groups as $group)
                            <option value="{{ $group }}" @selected($selectedGroup === $group)>
                                {{ $group }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>

            <a
                href="{{ route('admin.contributors.create') }}"
                class="inline-flex h-[48px] shrink-0 items-center justify-center rounded-full bg-brand px-6 text-[14px] font-semibold leading-[20px] text-white transition-colors hover:bg-brand-hover"
            >
                Tambah Pengelola
            </a>
        </div>

        <div class="flex flex-col gap-3">
            <div class="hidden grid-cols-12 rounded-[10px] bg-brand-soft px-6 py-3 text-[14px] font-semibold leading-[20px] text-brand md:grid">
                <div class="col-span-4">Nama &amp; Foto</div>
                <div class="col-span-3">Kelompok</div>
                <div class="col-span-2">Peran</div>
                <div class="col-span-3">Aksi</div>
            </div>

            @forelse ($contributors as $contributor)
                <div class="grid grid-cols-1 items-center gap-4 rounded-[12px] border border-border-default bg-surface px-6 py-4 md:grid-cols-12">
                    <div class="flex items-center gap-3 md:col-span-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-[10px] {{ $contributor->cardBgClass() }}">
                            @if ($contributor->photo_url)
                                <img src="{{ $contributor->photo_url }}" alt="{{ $contributor->name }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-[11px] font-semibold text-text-secondary">Foto</span>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-brand">{{ $contributor->name }}</p>
                            <p class="truncate text-[12px] text-text-secondary">{{ $contributor->bio ?: 'Deskripsi singkat belum diisi.' }}</p>
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        <span class="inline-flex items-center rounded-full bg-brand-soft px-3 py-1 text-[12px] font-semibold text-brand">
                            {{ $contributor->group }}
                        </span>
                    </div>

                    <div class="md:col-span-2 text-[14px] text-text-secondary">
                        {{ $contributor->role ?: 'Peran belum diisi' }}
                    </div>

                    <div class="flex items-center gap-2 md:col-span-3">
                        <a
                            href="{{ route('admin.contributors.edit', $contributor) }}"
                            class="inline-flex h-[42px] items-center justify-center rounded-full border border-border-strong bg-surface px-5 text-[14px] font-semibold text-brand hover:bg-brand-soft"
                        >
                            Ubah
                        </a>
                        <form method="POST" action="{{ route('admin.contributors.destroy', $contributor) }}" onsubmit="return confirm('Hapus data pengelola ini?')">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="inline-flex h-[42px] cursor-pointer items-center justify-center rounded-full border border-border-strong bg-surface px-5 text-[14px] font-semibold text-brand hover:bg-warm-soft hover:border-warm"
                            >
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-[12px] bg-brand-soft px-6 py-10 text-center text-[14px] text-text-secondary">
                    Belum ada data pengelola.
                </div>
            @endforelse
        </div>
    </div>
@endsection
