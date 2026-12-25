@extends('layouts.admin')

@section('title', ($contributor->exists ? 'Ubah' : 'Tambah').' Pengelola · Panel Admin')

@section('content')
    <div class="mx-auto flex w-full max-w-[760px] flex-col gap-6 px-6 py-8 pb-16">
        <div>
            <a href="{{ route('admin.contributors.index') }}" class="inline-flex items-center text-[14px] font-semibold text-brand hover:underline">
                ← Kembali ke Kelola Pengelola
            </a>
        </div>

        <h1 class="text-[28px] font-bold leading-[36px] text-brand">
            {{ $contributor->exists ? 'Ubah Data Pengelola' : 'Tambah Pengelola' }}
        </h1>

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ $contributor->exists ? route('admin.contributors.update', $contributor) : route('admin.contributors.store') }}"
            class="flex flex-col gap-5 rounded-[12px] border border-border-default bg-surface p-6"
        >
            @csrf
            @if ($contributor->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <label for="name" class="text-[14px] font-semibold text-text-primary">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $contributor->name) }}" required class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                    @error('name')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="role" class="text-[14px] font-semibold text-text-primary">Peran / Jabatan</label>
                    <input id="role" name="role" type="text" value="{{ old('role', $contributor->role) }}" placeholder="Contoh: Pendiri, Web Developer, Pengajar" class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                    @error('role')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="flex flex-col gap-1.5">
                    <label for="group" class="text-[14px] font-semibold text-text-primary">Kelompok</label>
                    <select id="group" name="group" required class="h-[48px] w-full rounded-[8px] border border-border-strong bg-surface pl-4 pr-11 text-[16px] font-normal text-text-primary focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                        @foreach ($groups as $group)
                            <option value="{{ $group }}" @selected(old('group', $contributor->group) === $group)>
                                {{ $group }}
                            </option>
                        @endforeach
                    </select>
                    @error('group')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="card_tone" class="text-[14px] font-semibold text-text-primary">Warna placeholder</label>
                    <select id="card_tone" name="card_tone" class="h-[48px] w-full rounded-[8px] border border-border-strong bg-surface pl-4 pr-11 text-[16px] font-normal text-text-primary focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                        <option value="sage" @selected(old('card_tone', $contributor->card_tone) === 'sage')>Hijau lembut</option>
                        <option value="yellow" @selected(old('card_tone', $contributor->card_tone) === 'yellow')>Kuning lembut</option>
                        <option value="peach" @selected(old('card_tone', $contributor->card_tone) === 'peach')>Peach lembut</option>
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="sort_order" class="text-[14px] font-semibold text-text-primary">Urutan tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $contributor->sort_order) }}" required class="h-[48px] rounded-[8px] border border-border-strong px-4 text-[16px] focus:border-brand focus:outline-none">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="bio" class="text-[14px] font-semibold text-text-primary">Deskripsi singkat (opsional)</label>
                <textarea id="bio" name="bio" rows="3" class="rounded-[8px] border border-border-strong p-4 text-[16px] focus:border-brand focus:outline-none">{{ old('bio', $contributor->bio) }}</textarea>
                @error('bio')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-3 rounded-[10px] border border-border-default bg-page p-4">
                <p class="text-[14px] font-semibold text-text-primary">Foto Pengelola</p>

                @if ($contributor->photo_url)
                    <div class="overflow-hidden rounded-[8px] border border-border-default bg-surface w-[160px] h-[160px]">
                        <img src="{{ $contributor->photo_url }}" alt="Pratinjau foto {{ $contributor->name }}" class="h-full w-full object-cover">
                    </div>
                @endif

                <div class="flex flex-col gap-1.5">
                    <label for="photo" class="text-[13px] font-semibold text-text-primary">Unggah file foto</label>
                    <input id="photo" name="photo" type="file" accept="image/*" data-image-cropper data-crop-aspect="16:9" data-crop-max-width="800" data-crop-existing="{{ $contributor->photo_url }}" class="w-full cursor-pointer rounded-[8px] border border-border-strong bg-surface px-3 py-2 text-[14px] text-text-secondary file:mr-4 file:cursor-pointer file:rounded-full file:border-0 file:bg-brand-soft file:px-4 file:py-2 file:text-[13px] file:font-semibold file:text-brand hover:file:bg-brand hover:file:text-white">
                    <p class="text-[12px] text-text-secondary">Format JPG, PNG, atau WebP (maks. 4 MB).</p>
                    @error('photo')<p class="text-[12px] font-semibold text-error">{{ $message }}</p>@enderror
                </div>

                @if ($contributor->photo_url)
                    <label class="inline-flex items-center gap-2.5 text-[13px] font-semibold text-text-primary">
                        <input type="checkbox" name="remove_photo" value="1" @checked(old('remove_photo')) class="h-4 w-4 accent-brand">
                        Hapus foto pengelola
                    </label>
                @endif
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex h-[48px] cursor-pointer items-center justify-center rounded-full bg-brand px-7 text-[14px] font-semibold text-white hover:bg-brand-hover">
                    Simpan Pengelola
                </button>
                <a href="{{ route('admin.contributors.index') }}" class="inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong px-6 text-[14px] font-semibold text-brand hover:bg-brand-soft">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
