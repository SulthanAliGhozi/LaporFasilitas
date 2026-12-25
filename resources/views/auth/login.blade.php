@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Masuk ke Akun</h2>
    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Gunakan akun pelapor untuk mengirim dan melacak tiket.</p>

    @if (session('status'))
        <div class="mt-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                placeholder="nama@student.telkomuniversity.ac.id"
                class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 px-3.5 py-2.5 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20"
            >
            @error('email')
                <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Kata Sandi</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                placeholder="Minimal 8 karakter"
                class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 px-3.5 py-2.5 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20"
            >
            @error('password')
                <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full rounded-xl bg-[#b6252a] hover:bg-[#9e1c21] text-white font-semibold py-2.5 text-sm transition cursor-pointer"
        >
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-[#b6252a] hover:underline">Daftar di sini</a>
    </p>
@endsection
