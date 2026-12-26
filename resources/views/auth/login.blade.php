@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div>
        <img src="{{ asset('images/logo-light.png') }}" alt="LaporFasilitas FIT" class="h-12 w-auto object-contain mb-5 dark:hidden">
        <img src="{{ asset('images/logo-dark.png') }}" alt="LaporFasilitas FIT" class="h-12 w-auto object-contain mb-5 hidden dark:block">
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Selamat Datang</h2>
        <p class="mt-1.5 text-sm text-slate-500 dark:text-zinc-400">Silakan masuk menggunakan akun pelapor kamu.</p>
    </div>

    @if (session('status'))
        <div class="mt-4 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" class="mt-7 space-y-4">
        @csrf

        <div>
            <label for="email" class="sr-only">Email</label>
            <div class="relative">
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="nama@laporfasilitas.test"
                    class="w-full rounded-2xl border border-slate-200/80 dark:border-[#34343c] bg-slate-100/80 dark:bg-[#232327] text-slate-800 dark:text-zinc-100 pl-4 pr-11 py-3.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition"
                >
                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-medium">@</span>
            </div>
            @error('email')
                <p class="mt-1.5 text-xs text-[#ed1e28]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="sr-only">Kata Sandi</label>
            <div class="relative">
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    placeholder="Kata sandi"
                    class="w-full rounded-2xl border border-slate-200/80 dark:border-[#34343c] bg-slate-100/80 dark:bg-[#232327] text-slate-800 dark:text-zinc-100 pl-4 pr-11 py-3.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition"
                >
                <button
                    type="button"
                    onclick="const i = document.getElementById('password'); i.type = i.type === 'password' ? 'text' : 'password';"
                    class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-1 cursor-pointer"
                    aria-label="Tampilkan kata sandi"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-[#ed1e28]">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full rounded-full bg-[#b6252a] hover:bg-[#9e1c21] text-white font-semibold py-3.5 text-sm shadow-lg shadow-[#b6252a]/25 transition cursor-pointer"
        >
            Masuk
        </button>
    </form>

    <div class="mt-7 space-y-2 text-center text-sm text-slate-500 dark:text-zinc-400">
        <p>
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-[#b6252a] hover:underline">Daftar di sini</a>
        </p>
        <p class="text-xs flex items-center justify-center gap-3">
            <a href="{{ url('/teknisi/login') }}" class="font-semibold text-slate-700 dark:text-zinc-200 hover:text-[#b6252a]">Panel Teknisi</a>
            <span class="text-slate-300 dark:text-zinc-600">·</span>
            <a href="{{ url('/admin/login') }}" class="font-semibold text-slate-700 dark:text-zinc-200 hover:text-[#b6252a]">Panel Admin</a>
        </p>
    </div>
@endsection
