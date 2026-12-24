@extends('layouts.admin')

@section('title', 'Data Pendaftar · Panel Admin')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-6 px-6 py-8 pb-16 xl:px-0">
        <section class="flex flex-col gap-1">
            <p class="text-[12px] font-semibold uppercase leading-[16px] tracking-wide text-brand">
                PANEL ADMIN
            </p>
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                Data Pendaftar
            </h1>
            <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                Data pendaftaran English Club
            </p>
        </section>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <span class="inline-flex h-[28px] items-center rounded-full bg-warm-soft px-3.5 text-[12px] font-semibold uppercase tracking-wide text-warm">
                PERLU KONFIRMASI
            </span>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('admin.registrations.export.csv') }}"
                    class="inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong bg-surface px-6 text-[14px] font-semibold leading-[20px] text-brand hover:bg-brand-soft"
                >
                    Ekspor CSV
                </a>
                <a
                    href="{{ route('admin.registrations.export.excel') }}"
                    class="inline-flex h-[48px] items-center justify-center rounded-full border border-border-strong bg-surface px-6 text-[14px] font-semibold leading-[20px] text-brand hover:bg-brand-soft"
                >
                    Ekspor Excel
                </a>
            </div>
        </div>

        <div class="overflow-x-auto rounded-[12px] border border-border-default">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="bg-brand-soft text-[14px] font-semibold leading-[20px] text-brand">
                        <th class="px-5 py-3.5">Pendaftar</th>
                        <th class="px-5 py-3.5">Kelas</th>
                        <th class="px-5 py-3.5">Persetujuan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-default bg-surface text-[14px] leading-[22px]">
                    @forelse ($registrations as $registration)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-text-primary">{{ $registration->child_name }}</p>
                                <p class="text-[12px] text-text-secondary">Orang tua: {{ $registration->parent_name }}</p>
                            </td>
                            <td class="px-5 py-4 font-semibold text-text-primary whitespace-nowrap">
                                {{ $registration->age_group }}
                            </td>
                            <td class="px-5 py-4 text-[12px] leading-[18px] text-text-secondary whitespace-nowrap">
                                <p>Data: {{ $registration->data_consent ? 'Ya' : 'Tidak' }}</p>
                                <p>Foto: {{ $registration->photo_consent ? 'Ya' : 'Tidak' }}</p>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex h-[26px] items-center rounded-full px-3 text-[12px] font-semibold {{ $registration->status->badgeClasses() }}">
                                    {{ $registration->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.registrations.status', $registration) }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select
                                        name="status"
                                        onchange="this.form.submit()"
                                        aria-label="Ubah status {{ $registration->child_name }}"
                                        class="h-[38px] rounded-full border border-border-default bg-surface pl-4 pr-10 text-[13px] font-semibold text-brand focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                                    >
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status->value }}" @selected($registration->status === $status)>
                                                {{ $status->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-text-secondary">
                                Belum ada data pendaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
