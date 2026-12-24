@extends('layouts.admin')

@section('title', 'Login Admin · Garden of Knowledge')

@section('content')
    <div class="flex min-h-[calc(100vh-73px)] w-full items-center justify-center px-6 py-12">
        <div class="flex w-full max-w-[480px] flex-col gap-6 rounded-[12px] border border-border-default bg-surface p-8">
            <div class="flex flex-col gap-1">
                <p class="text-[12px] font-semibold uppercase leading-[16px] tracking-wide text-brand">
                    ADMINISTRASI
                </p>
                <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                    {{ $errors->any() ? 'Masuk ke panel admin' : 'Selamat datang kembali' }}
                </h1>
                <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                    {{ $errors->any() ? 'Periksa kembali email dan kata sandi kamu.' : 'Masuk ke panel pengelolaan Garden of Knowledge.' }}
                </p>
            </div>

            <form method="POST" action="{{ route('admin.login.store') }}" class="flex flex-col gap-4">
                @csrf

                <div class="flex flex-col gap-1">
                    <label for="email" class="text-[14px] font-semibold leading-[20px] text-text-primary">
                        Email
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@example.com"
                        required
                        autocomplete="email"
                        class="h-[48px] w-full rounded-[8px] border bg-surface px-4 text-[16px] text-text-primary placeholder:text-text-secondary focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border-border-error focus:border-border-error focus:ring-error/20' : 'border-border-strong focus:border-brand focus:ring-brand/20' }}"
                    >
                    @error('email')
                        <p class="text-[12px] font-semibold leading-[16px] text-error">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1">
                    <label for="password" class="text-[14px] font-semibold leading-[20px] text-text-primary">
                        Kata sandi
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="••••••••••••"
                        required
                        autocomplete="current-password"
                        class="h-[48px] w-full rounded-[8px] border bg-surface px-4 text-[16px] text-text-primary placeholder:text-text-secondary focus:outline-none focus:ring-2 {{ $errors->has('password') || $errors->has('email') ? 'border-border-error focus:border-border-error focus:ring-error/20' : 'border-border-strong focus:border-brand focus:ring-brand/20' }}"
                    >
                    @error('password')
                        <p class="text-[12px] font-semibold leading-[16px] text-error">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="mt-1 inline-flex h-[48px] w-full cursor-pointer items-center justify-center rounded-full bg-brand px-6 text-[14px] font-semibold leading-[20px] text-white transition-colors hover:bg-brand-hover"
                >
                    {{ $errors->any() ? 'Coba lagi' : 'Masuk' }}
                </button>
            </form>

            <p class="text-[12px] font-semibold leading-[16px] text-text-secondary">
                Akses khusus administrator.
            </p>
        </div>
    </div>
@endsection
