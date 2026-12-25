@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
    <h2 class="text-xl font-bold text-slate-900">Daftar Akun Pelapor</h2>
    <p class="mt-1 text-sm text-slate-500">Buat akun baru untuk melaporkan kerusakan fasilitas kampus.</p>

    <form method="POST" action="{{ route('register.submit') }}" class="mt-5 space-y-3.5">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20">
            @error('name') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20">
            @error('email') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700">No. HP / WhatsApp</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="0812..." class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20">
            </div>
            <div>
                <label for="unit_name" class="block text-sm font-medium text-slate-700">Prodi / Unit</label>
                <input id="unit_name" name="unit_name" type="text" value="{{ old('unit_name') }}" placeholder="D3 RPLA" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Kata Sandi</label>
                <input id="password" name="password" type="password" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20">
                @error('password') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Ulangi Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20">
            </div>
        </div>

        <button
            type="submit"
            class="w-full rounded-xl bg-[#b6252a] hover:bg-[#9e1c21] text-white font-semibold py-2.5 text-sm transition cursor-pointer"
        >
            Daftar Akun
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-slate-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-[#b6252a] hover:underline">Masuk di sini</a>
    </p>
@endsection
