@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
    <div>
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Daftar Akun Pelapor</h2>
        <p class="mt-1.5 text-sm text-slate-500 dark:text-zinc-400">Buat akun baru untuk melaporkan kerusakan fasilitas kampus.</p>
    </div>

    <form method="POST" action="{{ route('register.submit') }}" class="mt-6 space-y-3.5">
        @csrf

        <div>
            <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required placeholder="Sulthan Ali Ghozi" class="mt-1 w-full rounded-2xl border border-slate-200/80 dark:border-[#34343c] bg-slate-100/80 dark:bg-[#232327] px-4 py-2.5 text-sm text-slate-800 dark:text-zinc-100 focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition">
            @error('name') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="nama@laporfasilitas.test" class="mt-1 w-full rounded-2xl border border-slate-200/80 dark:border-[#34343c] bg-slate-100/80 dark:bg-[#232327] px-4 py-2.5 text-sm text-slate-800 dark:text-zinc-100 focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition">
            @error('email') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">No. HP / WhatsApp</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="0812..." class="mt-1 w-full rounded-2xl border border-slate-200/80 dark:border-[#34343c] bg-slate-100/80 dark:bg-[#232327] px-4 py-2.5 text-sm text-slate-800 dark:text-zinc-100 focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition">
                @error('phone') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="unit_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Prodi / Unit</label>
                <input id="unit_name" name="unit_name" type="text" value="{{ old('unit_name') }}" placeholder="D3 RPLA" class="mt-1 w-full rounded-2xl border border-slate-200/80 dark:border-[#34343c] bg-slate-100/80 dark:bg-[#232327] px-4 py-2.5 text-sm text-slate-800 dark:text-zinc-100 focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition">
                @error('unit_name') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Kata Sandi</label>
                <input id="password" name="password" type="password" required class="mt-1 w-full rounded-2xl border border-slate-200/80 dark:border-[#34343c] bg-slate-100/80 dark:bg-[#232327] px-4 py-2.5 text-sm text-slate-800 dark:text-zinc-100 focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition">
                @error('password') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Ulangi Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1 w-full rounded-2xl border border-slate-200/80 dark:border-[#34343c] bg-slate-100/80 dark:bg-[#232327] px-4 py-2.5 text-sm text-slate-800 dark:text-zinc-100 focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition">
            </div>
        </div>

        <button
            type="submit"
            class="w-full rounded-full bg-[#b6252a] hover:bg-[#9e1c21] text-white font-semibold py-3 text-sm shadow-lg shadow-[#b6252a]/25 transition cursor-pointer"
        >
            Daftar Akun
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500 dark:text-zinc-400">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-[#b6252a] hover:underline">Masuk di sini</a>
    </p>
@endsection
